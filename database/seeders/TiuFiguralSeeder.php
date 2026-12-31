<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiuFiguralSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();

        DB::transaction(function () {
            $now = now()->toDateTimeString();

            // Paket 201..210 TIU Khusus Figural (Pola Bergambar sesuai kisi-kisi BKN: 300 soal)
            for ($pkgNum = 201; $pkgNum <= 210; $pkgNum++) {
                $package = Package::firstOrCreate(
                    ['category' => 'TIU', 'number' => $pkgNum],
                    [
                        'title' => "Paket {$pkgNum} - TIU Figural (Pola Gambar)",
                        'description' => "Tes Intelegensia Umum Khusus Figural sesuai kisi-kisi BKN (Serial Pola Gambar, Analogi Gambar, Ketidaksamaan Gambar). Paket ke-{$pkgNum} (30 soal).",
                        'duration_minutes' => 30,
                        'passing_grade' => 70,
                        'is_active' => true,
                    ]
                );

                if ($package->questions()->count() >= 30) {
                    continue;
                }

                Question::insert($this->generateFiguralQuestions($package->id, $pkgNum, $now));
            }
        });
    }

    private function tok(array $spec): string
    {
        return '[[FIGURAL:'.json_encode($spec, JSON_UNESCAPED_UNICODE).']]';
    }

    private function generateFiguralQuestions(int $packageId, int $pkgNum, string $now): array
    {
        $shapes = ['arrow', 'triangle', 'lshape', 'halfcircle', 'pentagon'];
        $dots = ['tl', 'tr', 'br', 'bl'];
        $inners = ['', 'circle', 'square', 'triangle'];
        $letters = ['A', 'B', 'C', 'D', 'E'];
        $rows = [];

        for ($i = 1; $i <= 30; $i++) {
            $seed = ($pkgNum * 43) + ($i * 17);
            $type = $i % 3;

            if ($type === 1) {
                // 1. Figural Serial (Deret Pola 4 Kotak -> ?)
                $shape = $shapes[$seed % count($shapes)];
                $startRot = (($seed % 4) * 90);
                $stepRot = ($seed % 2 === 0) ? 90 : 45;
                $dotIdx = $seed % 4;
                $alternateFill = ($i % 2 === 0);

                $boxes = [];
                for ($k = 0; $k < 4; $k++) {
                    $boxes[] = [
                        'shape' => $shape,
                        'rot' => ($startRot + $k * $stepRot) % 360,
                        'fill' => $alternateFill ? ($k % 2 === 0) : true,
                        'dot' => $dots[($dotIdx + $k) % 4],
                    ];
                }

                $ansCell = [
                    'shape' => $shape,
                    'rot' => ($startRot + 4 * $stepRot) % 360,
                    'fill' => $alternateFill,
                    'dot' => $dots[($dotIdx + 4) % 4],
                ];

                $distractors = [
                    ['shape' => $shape, 'rot' => ($ansCell['rot'] + 90) % 360, 'fill' => $ansCell['fill'], 'dot' => $ansCell['dot']],
                    ['shape' => $shape, 'rot' => ($ansCell['rot'] + 180) % 360, 'fill' => ! $ansCell['fill'], 'dot' => $dots[($dotIdx + 1) % 4]],
                    ['shape' => $shape, 'rot' => $ansCell['rot'], 'fill' => ! $ansCell['fill'], 'dot' => $dots[($dotIdx + 2) % 4]],
                    ['shape' => $shape, 'rot' => ($ansCell['rot'] + 270) % 360, 'fill' => $ansCell['fill'], 'dot' => $dots[($dotIdx + 3) % 4]],
                ];

                $ansIdx = ($seed + $i) % 5;
                $opts = $this->arrangeOptions($ansCell, $distractors, $ansIdx);
                $ansLetter = $letters[$ansIdx];

                $qText = "Perhatikan serial pola gambar berikut. Gambar manakah yang tepat untuk mengisi tanda tanya (?)?\n"
                    .$this->tok(['kind' => 'serial', 'boxes' => $boxes]);
                $arah = $stepRot === 90 ? '90° searah jarum jam' : '45° searah jarum jam';
                $exp = "Bentuk utama berotasi {$arah} di setiap langkah, dan titik merah berpindah 1 sudut searah jarum jam"
                    .($alternateFill ? ' dengan warna isi bergantian.' : '.')." Pola ke-5 yang tepat adalah pilihan {$ansLetter}.";
                $subTopic = 'Figural: Serial Gambar';
            } elseif ($type === 2) {
                // 2. Figural Analogi (A : B = C : ?)
                $shape1 = $shapes[$seed % count($shapes)];
                $shape2 = $shapes[($seed + 2) % count($shapes)];
                $rotA = (($seed % 4) * 90);
                $rotC = ((($seed + 1) % 4) * 90);
                $inner = $inners[1 + ($seed % 3)];

                $cellA = ['shape' => $shape1, 'rot' => $rotA, 'fill' => false, 'inner' => ''];
                $cellB = ['shape' => $shape1, 'rot' => ($rotA + 180) % 360, 'fill' => true, 'inner' => $inner];
                $cellC = ['shape' => $shape2, 'rot' => $rotC, 'fill' => false, 'inner' => ''];
                $ansCell = ['shape' => $shape2, 'rot' => ($rotC + 180) % 360, 'fill' => true, 'inner' => $inner];

                $distractors = [
                    ['shape' => $shape2, 'rot' => $rotC, 'fill' => true, 'inner' => $inner],
                    ['shape' => $shape2, 'rot' => ($rotC + 180) % 360, 'fill' => false, 'inner' => $inner],
                    ['shape' => $shape2, 'rot' => ($rotC + 90) % 360, 'fill' => true, 'inner' => ''],
                    ['shape' => $shape1, 'rot' => ($rotC + 180) % 360, 'fill' => true, 'inner' => $inner],
                ];

                $ansIdx = ($seed * 3 + $i) % 5;
                $opts = $this->arrangeOptions($ansCell, $distractors, $ansIdx);
                $ansLetter = $letters[$ansIdx];

                $qText = "Tentukan gambar yang memiliki hubungan analogi yang sama untuk menggantikan tanda tanya (?):\n"
                    .$this->tok(['kind' => 'analogy', 'a' => $cellA, 'b' => $cellB, 'c' => $cellC]);
                $exp = "Dari kotak 1 ke kotak 2 terjadi 3 perubahan: bentuk berotasi 180°, warna isi berubah menjadi terisi (biru), dan muncul simbol di dalam. Menerapkan aturan sama pada kotak 3 menghasilkan pilihan {$ansLetter}.";
                $subTopic = 'Figural: Analogi Gambar';
            } else {
                // 3. Figural Ketidaksamaan (4 sama pola, 1 berbeda)
                $shape = $shapes[$seed % count($shapes)];
                $baseCount = 2 + ($seed % 3); // 2, 3, atau 4 titik bawah
                $normalRot = (($seed % 2) * 90);

                // 4 gambar sama-sama memiliki titik merah di sudut & jumlah titik bawah sama (hanya rotasi kelipatan 90°),
                // sedangkan 1 gambar berbeda (warna isi terbalik + jumlah titik bawah berbeda / ada tanda silang).
                $oddCell = ['shape' => $shape, 'rot' => $normalRot, 'fill' => true, 'dot' => 'tr', 'inner' => 'cross', 'count' => $baseCount + 1];
                $sameCells = [
                    ['shape' => $shape, 'rot' => 0, 'fill' => false, 'dot' => 'tl', 'count' => $baseCount],
                    ['shape' => $shape, 'rot' => 90, 'fill' => false, 'dot' => 'tr', 'count' => $baseCount],
                    ['shape' => $shape, 'rot' => 180, 'fill' => false, 'dot' => 'br', 'count' => $baseCount],
                    ['shape' => $shape, 'rot' => 270, 'fill' => false, 'dot' => 'bl', 'count' => $baseCount],
                ];

                $ansIdx = ($seed + $i * 2) % 5;
                $opts = $this->arrangeOptions($oddCell, $sameCells, $ansIdx);
                $ansLetter = $letters[$ansIdx];

                $qText = 'Pilihlah satu gambar yang memiliki pola BERBEDA dari keempat gambar lainnya:';
                $exp = "Keempat gambar lainnya hanyalah hasil rotasi 90° dengan isi kosong dan {$baseCount} titik di bawah, sedangkan pilihan {$ansLetter} memiliki isi terisi (biru), jumlah titik bawah berbeda (".($baseCount + 1)."), serta tanda silang.";
                $subTopic = 'Figural: Ketidaksamaan Gambar';
            }

            $rows[] = [
                'package_id' => $packageId,
                'category' => null,
                'number' => $i,
                'sub_topic' => $subTopic,
                'question_text' => $qText,
                'option_a' => $opts[0],
                'option_b' => $opts[1],
                'option_c' => $opts[2],
                'option_d' => $opts[3],
                'option_e' => $opts[4],
                'correct_option' => $ansLetter,
                'score_a' => $ansLetter === 'A' ? 5 : 0,
                'score_b' => $ansLetter === 'B' ? 5 : 0,
                'score_c' => $ansLetter === 'C' ? 5 : 0,
                'score_d' => $ansLetter === 'D' ? 5 : 0,
                'score_e' => $ansLetter === 'E' ? 5 : 0,
                'explanation' => $exp,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    /** @return array<int, string> */
    private function arrangeOptions(array $correctCell, array $others, int $targetIdx): array
    {
        $result = [];
        $otherPtr = 0;
        for ($idx = 0; $idx < 5; $idx++) {
            $cell = ($idx === $targetIdx) ? $correctCell : $others[$otherPtr++];
            $result[] = $this->tok(['kind' => 'single', 'cell' => $cell]);
        }

        return $result;
    }
}
