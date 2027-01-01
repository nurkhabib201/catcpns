<?php

namespace Database\Seeders;

use App\Models\ExamSession;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@simulasicpns.test'],
            [
                'name' => 'Administrator CPNS',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peserta@simulasicpns.test'],
            [
                'name' => 'Peserta Latihan CPNS',
                'role' => 'client',
                'password' => Hash::make('password'),
            ]
        );

        $this->call(CpnsPackageSeeder::class);
        $this->call(KedinasanPackageSeeder::class);
        $this->call(UniqueQuestionBankSeeder::class);
        $this->call(ArticleSeeder::class);

        // Seed beberapa peserta pembanding (client) untuk papan peringkat agar langsung hidup
        if (ExamSession::count() === 0) {
            $rivals = [
                ['name' => 'Nadia Putri', 'email' => 'nadia@simulasicpns.test', 'twk' => 115, 'tiu' => 125, 'tkp' => 136],
                ['name' => 'Rizky Pratama', 'email' => 'rizky@simulasicpns.test', 'twk' => 105, 'tiu' => 110, 'tkp' => 128],
                ['name' => 'Dewi Lestari', 'email' => 'dewi@simulasicpns.test', 'twk' => 90, 'tiu' => 95, 'tkp' => 122],
                ['name' => 'Fajar Nugroho', 'email' => 'fajar@simulasicpns.test', 'twk' => 75, 'tiu' => 85, 'tkp' => 115],
            ];

            $pkgTwk1 = Package::where('category', 'TWK')->where('number', 1)->first();
            $pkgTiu1 = Package::where('category', 'TIU')->where('number', 1)->first();
            $pkgTkp1 = Package::where('category', 'TKP')->where('number', 1)->first();

            foreach ($rivals as $idx => $rival) {
                $user = User::updateOrCreate(
                    ['email' => $rival['email']],
                    [
                        'name' => $rival['name'],
                        'role' => 'client',
                        'password' => Hash::make('password'),
                    ]
                );

                foreach ([
                    [$pkgTwk1, $rival['twk']],
                    [$pkgTiu1, $rival['tiu']],
                    [$pkgTkp1, $rival['tkp']],
                ] as [$pkg, $score]) {
                    if (! $pkg) {
                        continue;
                    }
                    $started = now()->subHours(5 + $idx);
                    $finished = $started->copy()->addMinutes(22 + $idx);
                    $correct = $pkg->category === 'TKP' ? 18 : intdiv($score, 5);
                    $wrong = $pkg->category === 'TKP' ? 0 : (30 - $correct);

                    ExamSession::create([
                        'user_id' => $user->id,
                        'package_id' => $pkg->id,
                        'mode' => 'timed',
                        'status' => 'completed',
                        'started_at' => $started,
                        'expires_at' => $started->copy()->addMinutes(30),
                        'finished_at' => $finished,
                        'total_score' => $score,
                        'correct_count' => $correct,
                        'wrong_count' => $wrong,
                        'unanswered_count' => 0,
                        'is_passed' => $score >= $pkg->passing_grade,
                    ]);
                }
            }
        }
    }
}
