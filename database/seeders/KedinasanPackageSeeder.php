<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

/**
 * 5 paket Tryout Kedinasan (format SKD: 110 soal TWK 30 + TIU 35 + TKP 45,
 * 100 menit, passing grade sama seperti SKD).
 *
 * Paket ini tidak punya soal tetap sendiri: soal diundi acak anti-berulang
 * dari bank soal yang sama lewat ExamQuestionDraw. Idempotent —
 * updateOrCreate by (category, number), aman dijalankan ulang dan tidak
 * menimpa paket kategori lain.
 */
class KedinasanPackageSeeder extends Seeder
{
    public function run(): void
    {
        for ($number = 1; $number <= 5; $number++) {
            Package::updateOrCreate(
                ['category' => 'KEDINASAN', 'number' => $number],
                [
                    'title' => "Tryout Kedinasan {$number}",
                    'description' => 'Simulasi sekolah kedinasan format SKD: 30 TWK (PG 65) + 35 TIU (PG 80) + 45 TKP (PG 166) dalam 100 menit. Soal diundi acak dari bank soal.',
                    'duration_minutes' => 100,
                    'passing_grade' => 311,
                    'is_active' => true,
                ]
            );
        }
    }
}
