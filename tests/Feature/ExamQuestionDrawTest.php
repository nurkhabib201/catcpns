<?php

namespace Tests\Feature;

use App\Models\ExamAnswer;
use App\Models\ExamSession;
use App\Models\Package;
use App\Models\Question;
use App\Models\User;
use App\Support\ExamQuestionDraw;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExamQuestionDrawTest extends TestCase
{
    use DatabaseTransactions;

    private int $seq = 0;

    private function makeUser(): User
    {
        $this->seq++;

        return User::create([
            'name' => 'Peserta Undian '.$this->seq,
            'email' => 'undian'.$this->seq.'-'.uniqid().'@example.com',
            'role' => 'client',
            'password' => Hash::make('secret123'),
        ]);
    }

    private function makePackage(string $category, int $questionCount): Package
    {
        $this->seq++;
        $package = Package::create([
            'category' => $category,
            'number' => 9000 + $this->seq,
            'title' => 'Paket Uji Undian '.$this->seq,
            'description' => 'Paket uji undian soal anti-berulang.',
            'duration_minutes' => $category === 'SKD' ? 100 : 30,
            'passing_grade' => 65,
            'is_active' => true,
        ]);

        $this->addQuestions($package, $category === 'SKD' ? null : $category, $questionCount);

        return $package;
    }

    /** Tambah soal berteks unik ke bank (kategori efektif $category). */
    private function addQuestions(Package $package, ?string $category, int $count): void
    {
        $rows = [];
        $now = now();
        for ($i = 1; $i <= $count; $i++) {
            $this->seq++;
            $rows[] = [
                'package_id' => $package->id,
                'category' => $category,
                'number' => (($i - 1) % 110) + 1,
                'sub_topic' => 'Uji Undian',
                'question_text' => 'Soal uji unik nomor urut '.$this->seq.' kategori '.($category ?? $package->category).'?',
                'option_a' => 'Pilihan A '.$this->seq,
                'option_b' => 'Pilihan B '.$this->seq,
                'option_c' => 'Pilihan C '.$this->seq,
                'option_d' => 'Pilihan D '.$this->seq,
                'option_e' => 'Pilihan E '.$this->seq,
                'correct_option' => $category === 'TKP' ? null : 'A',
                'score_a' => 5,
                'score_b' => 4,
                'score_c' => 3,
                'score_d' => 2,
                'score_e' => 1,
                'explanation' => 'Pembahasan uji.',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        Question::insert($rows);
    }

    /** Pastikan stok teks unik tiap kategori cukup untuk dua sesi SKD. */
    private function ensureUniqueStock(): Package
    {
        $skd = $this->makePackage('SKD', 0);
        $this->addQuestions($skd, 'TWK', 70);
        $this->addQuestions($skd, 'TIU', 80);
        $this->addQuestions($skd, 'TKP', 100);

        return $skd;
    }

    /** @return array<int, string> hash teks soal sesi terurut position */
    private function sessionTextHashes(ExamSession $session): array
    {
        return $session->answers()
            ->with('question')
            ->orderBy('position')
            ->get()
            ->map(fn ($answer) => ExamQuestionDraw::textHash($answer->question->question_text))
            ->all();
    }

    public function test_start_skd_draws_110_unique_questions_with_30_35_45_composition(): void
    {
        $user = $this->makeUser();
        $skd = $this->ensureUniqueStock();

        $this->actingAs($user)
            ->post("/packages/{$skd->id}/start")
            ->assertRedirect();

        $session = ExamSession::where('user_id', $user->id)->latest('id')->firstOrFail();
        $answers = $session->answers()->with('question.package')->orderBy('position')->get();

        $this->assertCount(110, $answers);
        $this->assertSame(range(1, 110), $answers->pluck('position')->all());

        $hashes = $this->sessionTextHashes($session);
        $this->assertCount(110, array_unique($hashes), 'Teks soal dalam satu sesi tidak boleh berulang');

        $composition = $answers
            ->groupBy(fn ($answer) => $answer->question->effectiveCategory())
            ->map->count()
            ->all();
        $this->assertSame(30, $composition['TWK'] ?? 0);
        $this->assertSame(35, $composition['TIU'] ?? 0);
        $this->assertSame(45, $composition['TKP'] ?? 0);

        // Urutan tampil: TWK dulu, lalu TIU, lalu TKP.
        $orderedCategories = $answers->map(fn ($answer) => $answer->question->effectiveCategory())->all();
        $this->assertSame(
            array_merge(array_fill(0, 30, 'TWK'), array_fill(0, 35, 'TIU'), array_fill(0, 45, 'TKP')),
            $orderedCategories
        );
    }

    public function test_second_session_avoids_questions_already_seen_when_stock_allows(): void
    {
        $user = $this->makeUser();
        $skd = $this->ensureUniqueStock();

        $this->actingAs($user)->post("/packages/{$skd->id}/start")->assertRedirect();
        $first = ExamSession::where('user_id', $user->id)->latest('id')->firstOrFail();
        $this->actingAs($user)->post("/exam/{$first->id}/finish")->assertRedirect();

        $this->actingAs($user)->post("/packages/{$skd->id}/start")->assertRedirect();
        $second = ExamSession::where('user_id', $user->id)->latest('id')->firstOrFail();

        $this->assertNotSame($first->id, $second->id);
        $overlap = array_intersect($this->sessionTextHashes($first), $this->sessionTextHashes($second));
        $this->assertCount(0, $overlap, 'Sesi kedua harus memakai soal yang belum pernah dilihat selama stok cukup');
    }

    public function test_single_category_package_draws_unique_random_questions(): void
    {
        $user = $this->makeUser();
        $twk = $this->makePackage('TWK', 30);
        $bankLain = $this->makePackage('TWK', 0);
        $this->addQuestions($bankLain, 'TWK', 40);

        $this->actingAs($user)->post("/packages/{$twk->id}/start")->assertRedirect();
        $session = ExamSession::where('user_id', $user->id)->latest('id')->firstOrFail();
        $answers = $session->answers()->with('question.package')->orderBy('position')->get();

        $this->assertCount(30, $answers);
        $this->assertSame(range(1, 30), $answers->pluck('position')->all());
        $this->assertCount(30, array_unique($this->sessionTextHashes($session)));
        foreach ($answers as $answer) {
            $this->assertSame('TWK', $answer->question->effectiveCategory());
        }

        // Jawaban untuk soal hasil undian (bisa dari paket lain) tersimpan.
        $drawn = $answers->first()->question;
        $this->actingAs($user)
            ->postJson("/exam/{$session->id}/answer", [
                'question_id' => $drawn->id,
                'selected_option' => 'A',
                'is_doubtful' => false,
            ])
            ->assertOk()
            ->assertJson(['ok' => true, 'answered_count' => 1]);
    }

    public function test_legacy_session_without_position_still_opens_and_finishes(): void
    {
        $user = $this->makeUser();
        $package = $this->makePackage('TWK', 3);
        $questions = $package->questions()->orderBy('number')->get();

        $session = ExamSession::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'mode' => 'timed',
            'status' => 'in_progress',
            'started_at' => now(),
            'expires_at' => now()->addMinutes(30),
        ]);
        foreach ($questions as $question) {
            ExamAnswer::create([
                'exam_session_id' => $session->id,
                'question_id' => $question->id,
                'position' => null,
                'selected_option' => 'A',
                'is_doubtful' => false,
                'score' => 0,
            ]);
        }

        $this->actingAs($user)
            ->get("/exam/{$session->id}")
            ->assertOk()
            ->assertSee('Soal 1 dari 3')
            ->assertSee('Soal 3 dari 3');

        $this->actingAs($user)->post("/exam/{$session->id}/finish")->assertRedirect();
        $this->actingAs($user)
            ->get("/exam/{$session->id}/result")
            ->assertOk()
            ->assertSee('Pembahasan Lengkap (3 Soal)');
    }
}
