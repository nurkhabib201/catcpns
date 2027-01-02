<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Bank soal berteks unik untuk memperbanyak stok undian anti-berulang.
 *
 * Bank lama berisi ±20.500 baris tetapi teks uniknya sangat sedikit
 * (template yang sama disalin ke ratusan paket), sehingga TKP 45 soal
 * dalam satu tryout gabungan masih mengulang teks yang sama. Seeder ini
 * menambah stok teks unik: 1.350 TKP, 450 TKP gaya pendek
 * (stem 1-2 kalimat, pola bank soal TKP klasik), 360 TKP gaya
 * pendek jejaring kerja/pelayanan, 930 TWK, 450 TWK gaya
 * skenario-analisis (stem situasi nyata 2-3 kalimat, opsi berupa
 * kesimpulan/analisis), 700 TIU verbal & logika (sinonim,
 * antonim, analogi kata, negasi/silogisme, penalaran analitis,
 * deret angka/huruf), dan 900 soal HOTS tingkat lanjut
 * (TWK/TIU/TKP masing-masing 300: skenario multi-langkah,
 * numerik/logika kompleks, dilema dua nilai baik) (data di
 * database/seeders/data/unique_tkp.json, unique_tkp_pendek.json,
 * unique_tkp_jejaring.json, unique_twk.json,
 * unique_twk_skenario.json, unique_tiu_verbal.json, dan
 * unique_twk_hots.json / unique_tiu_hots.json /
 * unique_tkp_hots.json).
 *
 * Soal disimpan di paket bank internal (is_active=false, nomor paket
 * mulai 241) sehingga tidak tampil di daftar paket peserta dan tidak
 * bisa dimulai langsung, tetapi tetap ikut terundi ExamQuestionDraw
 * karena undian mengambil semua questions tanpa filter aktif paket.
 * Satu paket bank menampung maksimal 225 soal karena kolom
 * questions.number adalah unsignedTinyInteger (maksimal 255).
 *
 * Idempotent dan deterministik: paket dicari/dibuat dari
 * (category, number), soal dari (package_id, number), lalu isinya
 * diperbarui sesuai data. Aman dijalankan berulang tanpa menggandakan.
 */
class UniqueQuestionBankSeeder extends Seeder
{
    /** Nomor paket pertama yang dicadangkan untuk bank internal. */
    private const BANK_PACKAGE_NUMBER_START = 241;

    /** Maksimal soal per paket bank (batas tinyint questions.number). */
    private const QUESTIONS_PER_BANK_PACKAGE = 225;

    public function run(): void
    {
        DB::disableQueryLog();

        DB::transaction(function () {
            $this->seedBank('TKP', 'unique_tkp.json', 110);
            // Paket bank TKP utama memakai nomor 241-246 (6 x 225),
            // jadi batch gaya pendek mulai nomor 247 agar tidak bentrok.
            $this->seedBank('TKP', 'unique_tkp_pendek.json', 110, 247);
            // Batch jejaring kerja memakai nomor 249-250, lanjutan
            // setelah batch gaya pendek (247-248).
            $this->seedBank('TKP', 'unique_tkp_jejaring.json', 110, 249);
            $this->seedBank('TWK', 'unique_twk.json', 65);
            // Paket bank TWK utama memakai nomor 241-245 (5 paket),
            // jadi batch skenario-analisis mulai nomor 246-247.
            $this->seedBank('TWK', 'unique_twk_skenario.json', 65, 246);
            // Batch TIU verbal & logika memakai nomor 251-254,
            // lanjutan setelah nomor bank terakhir (250).
            $this->seedBank('TIU', 'unique_tiu_verbal.json', 80, 251);
            // Batch HOTS (soal tingkat lanjut): TWK memakai nomor
            // 248-249 (lanjutan setelah skenario 246-247), TIU memakai
            // 241-242 (nomor kategori TIU yang masih kosong, karena
            // 255 adalah batas tinyint), TKP memakai 251-252
            // (lanjutan setelah jejaring 249-250).
            $this->seedBank('TWK', 'unique_twk_hots.json', 65, 248);
            $this->seedBank('TWK', 'unique_twk_fr_500.json', 65, 250);
            $this->seedBank('TWK', 'unique_twk_pancasila_uud.json', 65, 253);
            $this->seedBank('TIU', 'unique_tiu_hots.json', 80, 241);
            $this->seedBank('TIU', 'unique_tiu_numerik_cepat.json', 80, 243);
            $this->seedBank('TIU', 'unique_tiu_hots_fr.json', 80, 246);
            $this->seedBank('TIU', 'unique_tiu_variasi_fr.json', 80, 248);
            $this->seedBank('TKP', 'unique_tkp_hots.json', 110, 251);
            $this->seedBank('TKP', 'unique_tkp_fr_500.json', 110, 253);
        });
    }

    private function seedBank(string $category, string $dataFile, int $passingGrade, int $packageNumberStart = self::BANK_PACKAGE_NUMBER_START): void
    {
        $path = database_path('seeders/data/'.$dataFile);
        $items = json_decode((string) file_get_contents($path), true);

        if (! is_array($items) || $items === []) {
            throw new RuntimeException("Data bank soal tidak terbaca: {$path}");
        }

        foreach (array_chunk($items, self::QUESTIONS_PER_BANK_PACKAGE) as $chunkIndex => $chunk) {
            $packageNumber = $packageNumberStart + $chunkIndex;

            $package = Package::updateOrCreate(
                ['category' => $category, 'number' => $packageNumber],
                [
                    'title' => "Bank Soal Unik {$category} ".($chunkIndex + 1).match ($dataFile) {
                        'unique_tkp_pendek.json' => ' Gaya Pendek',
                        'unique_tkp_jejaring.json' => ' Jejaring Kerja',
                        'unique_tkp_fr_500.json' => ' FR 6 Aspek',
                        'unique_twk_skenario.json' => ' Skenario Analisis',
                        'unique_tiu_verbal.json' => ' Verbal Logika',
                        'unique_twk_hots.json', 'unique_tiu_hots.json', 'unique_tkp_hots.json' => ' HOTS',
                        'unique_twk_fr_500.json' => ' FR & Studi Kasus',
                        'unique_twk_pancasila_uud.json' => ' Konsep Pancasila & UUD 1945',
                        'unique_tiu_numerik_cepat.json' => ' Numerik & Hitung Cepat',
                        'unique_tiu_hots_fr.json' => ' HOTS & FR Extreme',
                        'unique_tiu_variasi_fr.json' => ' Variasi FR Terpadu',
                        default => '',
                    }.' (internal)',
                    'description' => 'Paket bank internal berisi soal berteks unik untuk undian anti-berulang. Tidak tampil ke peserta.',
                    'duration_minutes' => 30,
                    'passing_grade' => $passingGrade,
                    'is_active' => false,
                ]
            );

            foreach ($chunk as $index => $item) {
                Question::updateOrCreate(
                    ['package_id' => $package->id, 'number' => $index + 1],
                    [
                        'category' => $category,
                        'sub_topic' => $item['sub_topic'],
                        'question_text' => $item['question_text'],
                        'option_a' => $item['options'][0],
                        'option_b' => $item['options'][1],
                        'option_c' => $item['options'][2],
                        'option_d' => $item['options'][3],
                        'option_e' => $item['options'][4],
                        'correct_option' => $item['correct_option'],
                        'score_a' => $item['scores'][0],
                        'score_b' => $item['scores'][1],
                        'score_c' => $item['scores'][2],
                        'score_d' => $item['scores'][3],
                        'score_e' => $item['scores'][4],
                        'explanation' => $item['explanation'],
                    ]
                );
            }

            // Bersihkan sisa soal lama bila data menyusut, hanya yang
            // belum pernah dipakai sesi ujian agar tidak melanggar FK.
            Question::query()
                ->where('package_id', $package->id)
                ->where('number', '>', count($chunk))
                ->whereDoesntHave('examAnswers')
                ->delete();
        }
    }
}
