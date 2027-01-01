<?php

namespace App\Http\Controllers;

use App\Models\ExamAnswer;
use App\Models\ExamSession;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\ExamQuestionDraw;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function start(Request $request, Package $package): RedirectResponse
    {
        // Paket bank soal internal tidak bisa dimulai langsung; soalnya
        // hanya ikut terundi ke paket aktif lewat ExamQuestionDraw.
        abort_unless($package->is_active, 404);

        $mode = 'timed';

        $existing = ExamSession::where('user_id', Auth::id())
            ->where('package_id', $package->id)
            ->where('status', 'in_progress')
            ->latest('started_at')
            ->first();

        if ($existing) {
            if ($existing->isExpired()) {
                $this->finalizeSession($existing);
            } else {
                return redirect()->route('exam.show', $existing);
            }
        }

        $session = DB::transaction(function () use ($package, $mode) {
            $now = now();
            $session = ExamSession::create([
                'user_id' => Auth::id(),
                'package_id' => $package->id,
                'mode' => $mode,
                'status' => 'in_progress',
                'started_at' => $now,
                'expires_at' => $mode === 'timed' ? $now->copy()->addMinutes($package->duration_minutes) : null,
            ]);

            // Undi soal acak dari seluruh bank (anti-berulang), bukan soal
            // tetap paket ini. Urutan tampil disimpan di position.
            $questionIds = ExamQuestionDraw::drawForPackage($package, (int) Auth::id());
            $hasPosition = Schema::hasColumn('exam_answers', 'position');
            $answerRows = $questionIds->map(function ($questionId, $index) use ($session, $now, $hasPosition) {
                $row = [
                    'exam_session_id' => $session->id,
                    'question_id' => $questionId,
                    'selected_option' => null,
                    'is_doubtful' => false,
                    'score' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if ($hasPosition) {
                    $row['position'] = $index + 1;
                }

                return $row;
            })->all();

            if ($answerRows !== []) {
                ExamAnswer::insert($answerRows);
            }

            return $session;
        });

        return redirect()->route('exam.show', $session);
    }

    public function show(ExamSession $session): View|RedirectResponse
    {
        abort_unless($session->user_id === Auth::id(), 403);

        if ($session->status === 'completed') {
            return redirect()->route('exam.result', $session);
        }

        if ($session->isExpired()) {
            $this->finalizeSession($session);

            return redirect()->route('exam.result', $session)
                ->with('info', 'Waktu ujian telah habis. Jawaban Anda otomatis disimpan.');
        }

        $session->load('package');
        [$questions, $answers] = $this->sessionQuestions($session);

        $remainingSeconds = null;
        if ($session->mode === 'timed' && $session->expires_at) {
            $remainingSeconds = $session->ad_break_started_at
                ? max(0, $session->ad_break_started_at->diffInSeconds($session->expires_at, false))
                : max(0, now()->diffInSeconds($session->expires_at, false));
        }

        $adsenseClientId = trim((string) \App\Support\AppSettings::get('adsense_client_id'));
        $adsenseExamSlot = trim((string) \App\Support\AppSettings::get('adsense_exam_slot'));
        $adsenseEnabled = preg_match('/^ca-pub-\d+$/', $adsenseClientId) === 1
            && preg_match('/^\d+$/', $adsenseExamSlot) === 1;

        return view('exam.show', [
            'session' => $session,
            'package' => $session->package,
            'questions' => $questions,
            'answers' => $answers,
            'remainingSeconds' => $remainingSeconds,
            'adsenseEnabled' => $adsenseEnabled,
            'adsenseClientId' => $adsenseEnabled ? $adsenseClientId : null,
            'adsenseExamSlot' => $adsenseEnabled ? $adsenseExamSlot : null,
            'adPlaceholder' => ! $adsenseEnabled && app()->environment('local'),
            'adInterval' => \App\Support\AppSettings::adInterval(),
        ]);
    }

    public function saveAnswer(Request $request, ExamSession $session): JsonResponse
    {
        abort_unless($session->user_id === Auth::id(), 403);

        if ($session->status !== 'in_progress') {
            return response()->json(['ok' => false, 'message' => 'Sesi ujian sudah selesai.'], 422);
        }

        if ($session->isExpired()) {
            $this->finalizeSession($session);

            return response()->json(['ok' => false, 'expired' => true, 'redirect' => route('exam.result', $session)], 422);
        }

        if ($session->ad_break_started_at) {
            return response()->json(['ok' => false, 'message' => 'Jeda iklan masih berjalan.'], 422);
        }

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_option' => ['nullable', 'in:A,B,C,D,E'],
            'is_doubtful' => ['nullable', 'boolean'],
        ]);

        $answer = ExamAnswer::where('exam_session_id', $session->id)
            ->where('question_id', $data['question_id'])
            ->firstOrFail();

        if (array_key_exists('selected_option', $data)) {
            $answer->selected_option = $data['selected_option'];
        }
        if (array_key_exists('is_doubtful', $data)) {
            $answer->is_doubtful = (bool) $data['is_doubtful'];
        }
        $answer->save();

        $answeredCount = ExamAnswer::where('exam_session_id', $session->id)
            ->whereNotNull('selected_option')
            ->count();
        $doubtfulCount = ExamAnswer::where('exam_session_id', $session->id)
            ->where('is_doubtful', true)
            ->count();

        return response()->json([
            'ok' => true,
            'answered_count' => $answeredCount,
            'doubtful_count' => $doubtfulCount,
        ]);
    }

    public function startAdBreak(ExamSession $session): JsonResponse
    {
        abort_unless($session->user_id === Auth::id(), 403);

        if ($session->status !== 'in_progress') {
            return response()->json(['ok' => false], 422);
        }
        if ($session->ad_break_started_at) {
            return response()->json(['ok' => true, 'ad_breaks' => $session->ad_breaks]);
        }
        if ($session->isExpired()) {
            $this->finalizeSession($session);

            return response()->json(['ok' => false, 'expired' => true, 'redirect' => route('exam.result', $session)], 422);
        }

        $answeredCount = ExamAnswer::where('exam_session_id', $session->id)
            ->whereNotNull('selected_option')
            ->count();
        if ($answeredCount < (($session->ad_breaks + 1) * \App\Support\AppSettings::adInterval())) {
            return response()->json(['ok' => false, 'message' => 'Jeda iklan belum waktunya.'], 422);
        }

        $session->update(['ad_break_started_at' => now()]);

        return response()->json(['ok' => true, 'ad_breaks' => $session->ad_breaks]);
    }

    public function endAdBreak(ExamSession $session): JsonResponse
    {
        abort_unless($session->user_id === Auth::id(), 403);

        if (! $session->ad_break_started_at) {
            return response()->json(['ok' => false], 422);
        }

        $pausedSeconds = (int) min(180, max(0, $session->ad_break_started_at->diffInSeconds(now(), false)));
        $updates = [
            'ad_breaks' => $session->ad_breaks + 1,
            'ad_break_started_at' => null,
        ];
        if ($session->mode === 'timed' && $session->expires_at) {
            $updates['expires_at'] = $session->expires_at->copy()->addSeconds($pausedSeconds);
        }
        $session->update($updates);

        return response()->json([
            'ok' => true,
            'ad_breaks' => $session->ad_breaks,
            'paused_seconds' => $pausedSeconds,
            'remaining_seconds' => $session->mode === 'timed' && $session->expires_at
                ? (int) max(0, now()->diffInSeconds($session->expires_at, false))
                : null,
        ]);
    }

    public function finish(ExamSession $session): RedirectResponse
    {
        abort_unless($session->user_id === Auth::id(), 403);

        if ($session->status === 'in_progress') {
            $this->finalizeSession($session);
        }

        return redirect()->route('exam.result', $session)
            ->with('success', 'Simulasi selesai! Berikut hasil dan pembahasan Anda.');
    }

    public function result(ExamSession $session): View|RedirectResponse
    {
        abort_unless($session->user_id === Auth::id(), 403);

        if ($session->status === 'in_progress') {
            return redirect()->route('exam.show', $session);
        }

        $session->load('package');
        [$questions, $answers] = $this->sessionQuestions($session);

        $topicStats = [];
        foreach ($questions as $q) {
            $topic = $q->sub_topic ?: 'Umum';
            $ans = $answers->get($q->id);
            $score = $ans ? $ans->score : 0;

            if (! isset($topicStats[$topic])) {
                $topicStats[$topic] = ['count' => 0, 'score' => 0, 'max' => 0];
            }
            $topicStats[$topic]['count']++;
            $topicStats[$topic]['score'] += $score;
            $topicStats[$topic]['max'] += 5;
        }

        // Hitung Peringkat Peserta (client) pada paket ini berdasarkan skor terbaik per peserta
        $leaderboard = ExamSession::query()
            ->join('users', 'exam_sessions.user_id', '=', 'users.id')
            ->where('exam_sessions.package_id', $session->package_id)
            ->where('exam_sessions.status', 'completed')
            ->where('users.role', 'client')
            ->select(
                'users.id as user_id',
                'users.name',
                DB::raw('MAX(exam_sessions.total_score) as best_score'),
                DB::raw('MIN(TIMESTAMPDIFF(SECOND, exam_sessions.started_at, exam_sessions.finished_at)) as best_seconds')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('best_score')
            ->orderBy('best_seconds')
            ->get();

        $myRankIndex = $leaderboard->search(fn ($row) => (int) $row->user_id === Auth::id());
        $myRank = $myRankIndex !== false ? $myRankIndex + 1 : null;

        return view('exam.result', [
            'session' => $session,
            'package' => $session->package,
            'questions' => $questions,
            'answers' => $answers,
            'topicStats' => $topicStats,
            'leaderboard' => $leaderboard->take(10),
            'totalRankedUsers' => $leaderboard->count(),
            'myRank' => $myRank,
        ]);
    }

    public function ranking(Request $request): View
    {
        $category = strtoupper($request->query('category', 'ALL'));
        if (! in_array($category, ['ALL', 'SKD', 'KEDINASAN', 'TWK', 'TIU', 'TKP'], true)) {
            $category = 'ALL';
        }

        $query = ExamSession::query()
            ->join('users', 'exam_sessions.user_id', '=', 'users.id')
            ->join('packages', 'exam_sessions.package_id', '=', 'packages.id')
            ->where('exam_sessions.status', 'completed')
            ->where('users.role', 'client');

        if ($category !== 'ALL') {
            $query->where('packages.category', $category);
        }

        $rankings = $query
            ->select(
                'users.id as user_id',
                'users.name',
                DB::raw('COUNT(exam_sessions.id) as total_attempts'),
                DB::raw('ROUND(AVG(exam_sessions.total_score), 1) as avg_score'),
                DB::raw('MAX(exam_sessions.total_score) as best_score'),
                DB::raw('SUM(exam_sessions.total_score) as total_points')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('avg_score')
            ->orderByDesc('total_points')
            ->paginate(20);

        return view('exam.ranking', compact('rankings', 'category'));
    }

    public function history(): View
    {
        $sessions = ExamSession::with('package')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('exam.history', compact('sessions'));
    }

    /**
     * Soal sesi ini terurut position (sesi lama tanpa position: urutan id,
     * yaitu urutan lama). Nomor tampil mengikuti urutan sesi.
     *
     * @return array{0: \Illuminate\Support\Collection, 1: \Illuminate\Support\Collection}
     */
    private function sessionQuestions(ExamSession $session): array
    {
        $query = $session->answers()->with('question.package');
        if (Schema::hasColumn('exam_answers', 'position')) {
            $query->orderByRaw('position IS NULL')->orderBy('position')->orderBy('id');
        } else {
            $query->orderBy('id');
        }
        $answerRows = $query->get();

        if ($answerRows->isEmpty()) {
            $questions = $session->package->questions()->with('package')->orderBy('number')->get();

            return [$questions->values(), collect()];
        }

        $questions = $answerRows
            ->map(fn ($answer) => $answer->question)
            ->filter()
            ->values()
            ->each(function ($question, $index) {
                $question->number = $index + 1;
            });

        return [$questions, $answerRows->keyBy('question_id')];
    }

    private function finalizeSession(ExamSession $session): void
    {
        DB::transaction(function () use ($session) {
            $session->loadMissing('package');
            $answers = $session->answers()->with('question.package')->get();

            $totalScore = 0;
            $twkScore = 0;
            $tiuScore = 0;
            $tkpScore = 0;
            $correctCount = 0;
            $wrongCount = 0;
            $unansweredCount = 0;

            foreach ($answers as $ans) {
                $qCat = $ans->question ? $ans->question->effectiveCategory() : $session->package->category;

                if (! $ans->question || ! $ans->selected_option) {
                    $unansweredCount++;
                    $ans->score = 0;
                    $ans->save();
                    continue;
                }

                $score = $ans->question->scoreForOption($ans->selected_option);
                $ans->score = $score;
                $ans->save();

                $totalScore += $score;
                if ($qCat === 'TWK') {
                    $twkScore += $score;
                } elseif ($qCat === 'TIU') {
                    $tiuScore += $score;
                } elseif ($qCat === 'TKP') {
                    $tkpScore += $score;
                }

                if ($qCat === 'TKP') {
                    if ($score === 5) {
                        $correctCount++;
                    }
                } else {
                    if ($ans->selected_option === $ans->question->correct_option) {
                        $correctCount++;
                    } else {
                        $wrongCount++;
                    }
                }
            }

            // Kedinasan dinilai sama seperti SKD: PG per subtes TWK/TIU/TKP.
            $isSkd = $session->package->isCombinedSkd();
            $twkPassed = $isSkd ? ($twkScore >= 65) : null;
            $tiuPassed = $isSkd ? ($tiuScore >= 80) : null;
            $tkpPassed = $isSkd ? ($tkpScore >= 166) : null;
            $isPassed = $isSkd
                ? ($twkPassed && $tiuPassed && $tkpPassed)
                : ($totalScore >= $session->package->passing_grade);

            $session->update([
                'status' => 'completed',
                'finished_at' => now(),
                'total_score' => $totalScore,
                'twk_score' => $isSkd ? $twkScore : null,
                'tiu_score' => $isSkd ? $tiuScore : null,
                'tkp_score' => $isSkd ? $tkpScore : null,
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'unanswered_count' => $unansweredCount,
                'is_passed' => $isPassed,
                'twk_passed' => $twkPassed,
                'tiu_passed' => $tiuPassed,
                'tkp_passed' => $tkpPassed,
            ]);
        });
    }
}
