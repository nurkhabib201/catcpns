<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ExamAnswer;
use App\Models\ExamSession;
use App\Models\Package;
use App\Models\Question;
use App\Support\AppSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function landing(): View
    {
        $stats = Cache::remember('landing_package_stats', 300, function () {
            $byCat = Package::where('is_active', true)
                ->select('category', DB::raw('COUNT(*) as total'))
                ->groupBy('category')
                ->pluck('total', 'category');

            return [
                'packages' => (int) $byCat->sum(),
                'questions' => Question::count(),
                'skd_packages' => (int) ($byCat['SKD'] ?? 0),
                'twk_packages' => (int) ($byCat['TWK'] ?? 0),
                'tiu_packages' => (int) ($byCat['TIU'] ?? 0),
                'tkp_packages' => (int) ($byCat['TKP'] ?? 0),
            ];
        });

        $contact = [
            'address' => AppSettings::get('contact_office_address', ''),
            'whatsapp' => AppSettings::get('contact_whatsapp', ''),
            'instagram' => AppSettings::get('contact_instagram', ''),
            'facebook' => AppSettings::get('contact_facebook', ''),
            'tiktok' => AppSettings::get('contact_tiktok', ''),
            'youtube' => AppSettings::get('contact_youtube', ''),
            'maps_embed' => AppSettings::get('contact_maps_embed', ''),
        ];

        $latestArticles = Schema::hasTable('articles')
            ? Article::published()->with('category')
                ->orderByDesc('is_featured')->latest('published_at')->take(3)->get()
            : collect();

        return view('landing', compact('stats', 'contact', 'latestArticles'));
    }

    public function dashboard(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $completedSessions = ExamSession::with('package')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->latest('finished_at')
            ->get();

        $inProgressSessions = ExamSession::with('package')
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest('started_at')
            ->get();

        $categorySummary = [];
        foreach (['TWK', 'TIU', 'TKP'] as $cat) {
            $catSessions = $completedSessions->filter(fn ($s) => $s->package->category === $cat);
            $completedPackageCount = $catSessions->pluck('package_id')->unique()->count();
            $totalPackages = Package::where('is_active', true)->where('category', $cat)->count();

            $categorySummary[$cat] = [
                'total_packages' => $totalPackages,
                'completed_packages' => $completedPackageCount,
                'attempts' => $catSessions->count(),
                'avg_score' => $catSessions->count() ? round($catSessions->avg('total_score'), 1) : 0,
                'best_score' => $catSessions->count() ? $catSessions->max('total_score') : 0,
                'passed_count' => $catSessions->where('is_passed', true)->count(),
            ];
        }

        // Analisis "Latih Bagian yang Lemah" berdasarkan sub_topic dari jawaban user
        $weakTopics = ExamAnswer::query()
            ->join('exam_sessions', 'exam_answers.exam_session_id', '=', 'exam_sessions.id')
            ->join('questions', 'exam_answers.question_id', '=', 'questions.id')
            ->join('packages', 'questions.package_id', '=', 'packages.id')
            ->where('exam_sessions.user_id', $user->id)
            ->where('exam_sessions.status', 'completed')
            ->whereNotNull('questions.sub_topic')
            ->select(
                'packages.category',
                'questions.sub_topic',
                DB::raw('COUNT(*) as total_answered'),
                DB::raw('AVG(exam_answers.score) as avg_score')
            )
            ->groupBy('packages.category', 'questions.sub_topic')
            ->orderBy('avg_score', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'completedSessions' => $completedSessions->take(6),
            'inProgressSessions' => $inProgressSessions,
            'totalCompleted' => $completedSessions->count(),
            'totalPassed' => $completedSessions->where('is_passed', true)->count(),
            'categorySummary' => $categorySummary,
            'weakTopics' => $weakTopics,
        ]);
    }
}
