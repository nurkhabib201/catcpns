<?php

namespace Tests\Feature;

use App\Models\ExamSession;
use App\Models\Package;
use App\Models\Question;
use App\Models\User;
use App\Support\ExamQuestionDraw;
use Database\Seeders\KedinasanPackageSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KedinasanPackageTest extends TestCase
{
    use DatabaseTransactions;

    private int $seq = 0;

    private function makeUser(): User
    {
        $this->seq++;

        return User::create([
            'name' => 'Peserta Kedinasan '.$this->seq,
            'email' => 'kedinasan'.$this->seq.'-'.uniqid().'@example.com',
            'role' => 'client',
            'password' => Hash::make('secret123'),
        ]);
    }

    /** Stok teks unik tiap kategori cukup untuk satu sesi 110 soal. */
    private function ensureUniqueStock(): void
    {
        $this->seq++;
        $bank = Package::create([
            'category' => 'SKD',
            'number' => 9200 + $this->seq,
            'title' => 'Bank Uji Kedinasan '.$this->seq,
            'description' => 'Bank soal uji tryout kedinasan.',
            'duration_minutes' => 100,
            'passing_grade' => 311,
            'is_active' => false,
        ]);

        foreach (['TWK' => 40, 'TIU' => 45, 'TKP' => 55] as $category => $count) {
            $rows = [];
            $now = now();
            for ($i = 1; $i <= $count; $i++) {
                $this->seq++;
                $rows[] = [
                    'package_id' => $bank->id,
                    'category' => $category,
                    'number' => (($i - 1) % 110) + 1,
                    'sub_topic' => 'Uji Kedinasan',
                    'question_text' => 'Soal uji kedinasan unik nomor urut '.$this->seq.' kategori '.$category.'?',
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
    }

    public function test_seeder_is_idempotent_and_creates_five_active_kedinasan_packages(): void
    {
        $this->seed(KedinasanPackageSeeder::class);
        $totalAfterFirst = Package::where('category', 'KEDINASAN')->count();

        $this->seed(KedinasanPackageSeeder::class);

        $this->assertSame($totalAfterFirst, Package::where('category', 'KEDINASAN')->count());

        $packages = Package::where('category', 'KEDINASAN')
            ->whereBetween('number', [1, 5])
            ->orderBy('number')
            ->get();
        $this->assertCount(5, $packages);

        foreach ($packages as $index => $package) {
            $this->assertSame('Tryout Kedinasan '.($index + 1), $package->title);
            $this->assertTrue($package->is_active);
            $this->assertSame(100, $package->duration_minutes);
            $this->assertSame(311, $package->passing_grade);
            $this->assertSame(110, $package->expectedQuestionCount());
            $this->assertSame(550, $package->maxScore());
        }
    }

    public function test_guest_cannot_access_kedinasan_packages(): void
    {
        $this->seed(KedinasanPackageSeeder::class);
        $package = Package::where('category', 'KEDINASAN')->where('number', 1)->firstOrFail();

        $this->get('/packages?category=KEDINASAN')->assertRedirect(route('login'));
        $this->post("/packages/{$package->id}/start")->assertRedirect(route('login'));
    }

    public function test_logged_in_participant_sees_kedinasan_packages_but_not_internal_bank(): void
    {
        $this->seed(KedinasanPackageSeeder::class);
        Package::updateOrCreate(
            ['category' => 'KEDINASAN', 'number' => 241],
            [
                'title' => 'Bank Internal Kedinasan Uji',
                'description' => 'Paket bank internal, tidak boleh tampil.',
                'duration_minutes' => 100,
                'passing_grade' => 311,
                'is_active' => false,
            ]
        );

        $this->actingAs($this->makeUser())
            ->get('/packages?category=KEDINASAN')
            ->assertOk()
            ->assertSee('Tryout Kedinasan')
            ->assertSee('Tryout Kedinasan 1')
            ->assertSee('Tryout Kedinasan 5')
            ->assertSee('110 Soal')
            ->assertSee('100 Menit')
            ->assertDontSee('Bank Internal Kedinasan Uji');
    }

    public function test_start_kedinasan_draws_110_unique_questions_with_skd_composition(): void
    {
        $this->seed(KedinasanPackageSeeder::class);
        $this->ensureUniqueStock();
        $user = $this->makeUser();
        $package = Package::where('category', 'KEDINASAN')->where('number', 1)->firstOrFail();

        $this->actingAs($user)
            ->post("/packages/{$package->id}/start")
            ->assertRedirect();

        $session = ExamSession::where('user_id', $user->id)->latest('id')->firstOrFail();
        $this->assertSame(100, (int) round($session->started_at->diffInMinutes($session->expires_at)));

        $answers = $session->answers()->with('question.package')->orderBy('position')->get();
        $this->assertCount(110, $answers);
        $this->assertSame(range(1, 110), $answers->pluck('position')->all());

        $hashes = $answers
            ->map(fn ($answer) => ExamQuestionDraw::textHash($answer->question->question_text))
            ->all();
        $this->assertCount(110, array_unique($hashes), 'Teks soal dalam satu sesi kedinasan tidak boleh berulang');

        $orderedCategories = $answers->map(fn ($answer) => $answer->question->effectiveCategory())->all();
        $this->assertSame(
            array_merge(array_fill(0, 30, 'TWK'), array_fill(0, 35, 'TIU'), array_fill(0, 45, 'TKP')),
            $orderedCategories
        );

        // Hasil dinilai per subtes seperti SKD (skor subtes terisi, maks 550).
        $this->actingAs($user)->post("/exam/{$session->id}/finish")->assertRedirect();
        $session->refresh();
        $this->assertNotNull($session->twk_score);
        $this->assertNotNull($session->tiu_score);
        $this->assertNotNull($session->tkp_score);

        $this->actingAs($user)
            ->get("/exam/{$session->id}/result")
            ->assertOk()
            ->assertSee('/ 550')
            ->assertSee('Tes Wawasan Kebangsaan')
            ->assertSee('Pembahasan Lengkap (110 Soal)');
    }
}
