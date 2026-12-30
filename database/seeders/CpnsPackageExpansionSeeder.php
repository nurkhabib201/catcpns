<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CpnsPackageExpansionSeeder extends Seeder
{
    public function run(): void
    {
        if (Question::count() >= 20200 && Package::count() >= 620) {
            return;
        }

        DB::disableQueryLog();

        DB::transaction(function () {
            $categories = [
                'TWK' => [
                    'passing_grade' => 65,
                    'duration' => 30,
                    'desc' => 'Tes Wawasan Kebangsaan HOTS Seri II (Konstitusi, Otonomi Daerah, Geopolitik, Etika Publik, EYD V, Keamanan Siber Nasional).',
                ],
                'TIU' => [
                    'passing_grade' => 70,
                    'duration' => 30,
                    'desc' => 'Tes Intelegensia Umum Seri II (Ekuivalensi Logika, Analitis Jadwal/Posisi, Deret Bertingkat, Kecepatan-Jarak-Waktu, Diskon & Peluang).',
                ],
                'TKP' => [
                    'passing_grade' => 110,
                    'duration' => 30,
                    'desc' => 'Tes Karakteristik Pribadi BerAKHLAK Seri II (SPBE/Digitalisasi, Pelayanan Inklusif, Keamanan Data, Adaptasi Mutasi, Anti-Radikalisme).',
                ],
            ];

            $now = now()->toDateTimeString();

            // Paket 101..200 untuk TWK, TIU, TKP (masing-masing 30 soal = 9.000 soal baru)
            foreach ($categories as $category => $meta) {
                for ($pkgNum = 101; $pkgNum <= 200; $pkgNum++) {
                    $package = Package::firstOrCreate(
                        ['category' => $category, 'number' => $pkgNum],
                        [
                            'title' => "Paket {$pkgNum} - {$category}",
                            'description' => $meta['desc']." Paket latihan ke-{$pkgNum} (30 soal).",
                            'duration_minutes' => $meta['duration'],
                            'passing_grade' => $meta['passing_grade'],
                            'is_active' => true,
                        ]
                    );

                    if ($package->questions()->count() >= 30) {
                        continue;
                    }

                    $questions = match ($category) {
                        'TWK' => $this->generateTwkV2Questions($package->id, $pkgNum, $now),
                        'TIU' => $this->generateTiuV2Questions($package->id, $pkgNum, $now),
                        'TKP' => $this->generateTkpV2Questions($package->id, $pkgNum, $now),
                    };

                    Question::insert($questions);
                }
            }

            // Paket SKD Lengkap 11..20 (110 soal/paket = 1.100 soal baru)
            for ($skdNum = 11; $skdNum <= 20; $skdNum++) {
                $skdPackage = Package::firstOrCreate(
                    ['category' => 'SKD', 'number' => $skdNum],
                    [
                        'title' => "Tryout SKD Lengkap {$skdNum}",
                        'description' => 'Simulasi penuh standar CAT BKN Seri II: 30 TWK (PG 65) + 35 TIU (PG 80) + 45 TKP (PG 166) dalam 100 menit.',
                        'duration_minutes' => 100,
                        'passing_grade' => 311,
                        'is_active' => true,
                    ]
                );

                if ($skdPackage->questions()->count() >= 110) {
                    continue;
                }

                $skdQuestions = $this->generateSkdV2Questions($skdPackage->id, $skdNum, $now);
                Question::insert($skdQuestions);
            }
        });
    }

    private function generateSkdV2Questions(int $packageId, int $skdNum, string $now): array
    {
        $twk = $this->generateTwkV2Questions($packageId, $skdNum + 200, $now);
        foreach ($twk as &$row) {
            $row['category'] = 'TWK';
        }
        unset($row);

        $tiuA = $this->generateTiuV2Questions($packageId, $skdNum + 200, $now);
        $tiuB = array_slice($this->generateTiuV2Questions($packageId, $skdNum + 230, $now), 0, 5);
        $tiu = array_merge($tiuA, $tiuB);
        foreach ($tiu as $idx => &$row) {
            $row['category'] = 'TIU';
            $row['number'] = 31 + $idx;
        }
        unset($row);

        $tkpA = $this->generateTkpV2Questions($packageId, $skdNum + 200, $now);
        $tkpB = array_slice($this->generateTkpV2Questions($packageId, $skdNum + 230, $now), 0, 15);
        $tkp = array_merge($tkpA, $tkpB);
        foreach ($tkp as $idx => &$row) {
            $row['category'] = 'TKP';
            $row['number'] = 66 + $idx;
        }
        unset($row);

        return array_merge($twk, $tiu, $tkp);
    }

    private function generateTwkV2Questions(int $packageId, int $pkgNum, string $now): array
    {
        $bank = [
            [
                'sub_topic' => 'Konstitusi & Amandemen UUD 1945',
                'q' => 'Pasca Amandemen UUD 1945, lembaga negara yang berwenang memutus sengketa kewenangan lembaga negara yang kewenangannya diberikan oleh UUD 1945 adalah...',
                'opts' => ['Mahkamah Agung', 'Mahkamah Konstitusi', 'Majelis Permusyawaratan Rakyat', 'Komisi Yudisial', 'Dewan Perwakilan Daerah'],
                'ans' => 'B',
                'exp' => 'Berdasarkan Pasal 24C ayat (1) UUD 1945, Mahkamah Konstitusi berwenang memutus sengketa kewenangan lembaga negara yang kewenangannya diberikan oleh UUD 1945.',
            ],
            [
                'sub_topic' => 'Otonomi Daerah & NKRI',
                'q' => 'Dalam sistem otonomi daerah Indonesia menurut UU Pemda, urusan pemerintahan absolut yang tetap menjadi kewenangan penuh pemerintah pusat mencakup...',
                'opts' => ['Pendidikan menengah, kesehatan, dan pariwisata', 'Politik luar negeri, pertahanan, keamanan, yustisi, moneter/fiskal nasional, dan agama', 'Pertanian, kelautan, dan penanaman modal daerah', 'Pekerjaan umum, perhubungan daerah, dan ketenagakerjaan', 'Lingkungan hidup, koperasi, dan pengendalian penduduk'],
                'ans' => 'B',
                'exp' => 'Enam urusan pemerintahan absolut pemerintah pusat adalah politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama.',
            ],
            [
                'sub_topic' => 'Pancasila sebagai Ideologi Terbuka',
                'q' => 'Nilai praksis Pancasila dalam kehidupan bernegara bersifat dinamis dan kontekstual. Contoh penerapan nilai praksis sila keempat di era pemerintahan digital adalah...',
                'opts' => ['Menutup ruang kritik publik terhadap kebijakan pemerintah daerah', 'Menyediakan kanal aspirasi publik digital yang transparan untuk perumusan kebijakan daerah', 'Memaksakan keputusan kepala dinas tanpa rapat koordinasi', 'Membatasi akses informasi anggaran hanya untuk pejabat eselon', 'Mengganti seluruh musyawarah tatap muka tanpa dokumentasi hasil'],
                'ans' => 'B',
                'exp' => 'Sila keempat menekankan kerakyatan dan permusyawaratan. Kanal aspirasi digital yang transparan memperluas partisipasi warga dalam perumusan kebijakan.',
            ],
            [
                'sub_topic' => 'Wawasan Nusantara & Geopolitik',
                'q' => 'Pengakuan internasional terhadap konsep negara kepulauan Indonesia yang menyatukan perairan antarpulau sebagai satu kesatuan wilayah tertuang dalam...',
                'opts' => ['Konferensi Meja Bundar 1949', 'UNCLOS 1982 (Konvensi Hukum Laut PBB)', 'Perjanjian Linggarjati 1946', 'Piagam PBB Pasal 51', 'Deklarasi Bangkok 1967'],
                'ans' => 'B',
                'exp' => 'Konsep Negara Kepulauan dari Deklarasi Djuanda 1957 diakui secara internasional dalam UNCLOS 1982 dan diratifikasi Indonesia melalui UU No. 17 Tahun 1985.',
            ],
            [
                'sub_topic' => 'Bela Negara Era Siber',
                'q' => 'Seorang ASN menerima pesan berantai berisi tautan tidak resmi yang mengatasnamakan pemutakhiran data kepegawaian nasional. Tindakan bela negara di bidang keamanan informasi yang tepat adalah...',
                'opts' => ['Mengisi data NIP dan kata sandi segera agar tidak tertinggal', 'Meneruskan tautan ke grup WhatsApp kantor agar rekan lain ikut mengisi', 'Tidak mengeklik tautan, memverifikasi ke kanal resmi BKN/instansi, dan melaporkan indikasi phishing ke tim TI', 'Mengunduh lampiran file terlebih dahulu untuk melihat isinya', 'Mengabaikan tanpa memberi peringatan kepada rekan kerja yang rentan tertipu'],
                'ans' => 'C',
                'exp' => 'Kewaspadaan terhadap phishing dan perlindungan data instansi merupakan wujud nyata bela negara non-fisik di era transformasi digital.',
            ],
            [
                'sub_topic' => 'Sejarah Pergerakan Nasional',
                'q' => 'Organisasi pergerakan nasional pertama yang secara tegas mencantumkan tujuan Indonesia merdeka di bidang politik dan menjadi tonggak nasionalisme modern adalah...',
                'opts' => ['Budi Utomo', 'Indische Partij', 'Taman Siswa', 'Muhammadiyah', 'Nahdlatul Ulama'],
                'ans' => 'B',
                'exp' => 'Indische Partij (1912) yang didirikan Tiga Serangkai (Douwes Dekker, Tjipto Mangoenkoesoemo, Suwardi Suryaningrat) adalah organisasi politik pertama yang menuntut kemerdekaan Hindia/Indonesia.',
            ],
            [
                'sub_topic' => 'Politik Luar Negeri Bebas Aktif',
                'q' => 'Sikap Indonesia yang menolak bergabung dalam pakta militer blok mana pun namun aktif mengirim pasukan perdamaian PBB (Kontingen Garuda) mencerminkan prinsip...',
                'opts' => ['Politik isolasionis', 'Politik luar negeri bebas aktif', 'Aliansi pertahanan regional', 'Proteksionisme ekonomi', 'Netralitas pasif'],
                'ans' => 'B',
                'exp' => 'Bebas berarti tidak terikat blok kekuatan dunia; aktif berarti ikut serta melaksanakan ketertiban dunia berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial.',
            ],
            [
                'sub_topic' => 'Bhinneka Tunggal Ika',
                'q' => 'Di sebuah unit pelayanan publik, terdapat pemohon layanan yang menggunakan bahasa daerah karena keterbatasan bahasa Indonesia. Sikap ASN yang mencerminkan Bhinneka Tunggal Ika adalah...',
                'opts' => ['Meminta pemohon pulang dan membawa penerjemah sendiri', 'Melayani dengan ramah, meminta bantuan rekan yang memahami bahasa tersebut atau menjelaskan dengan bahasa sederhana', 'Mendahulukan pemohon lain yang fasih berbahasa Indonesia', 'Menegur pemohon karena tidak memakai bahasa resmi negara', 'Menunda berkas hingga pemohon bisa mengisi formulir sendiri'],
                'ans' => 'B',
                'exp' => 'Persatuan dalam keberagaman menuntut pelayanan publik yang inklusif, empatik, dan tidak diskriminatif terhadap latar belakang bahasa atau budaya.',
            ],
            [
                'sub_topic' => 'Bahasa Indonesia (Kalimat Efektif)',
                'q' => 'Kalimat berikut yang memenuhi kaidah kalimat efektif dan EYD V adalah...',
                'opts' => ['Para hadirin sekalian dimohon berdiri sejenak.', 'Demi untuk kelancaran rapat, semua peserta diharapkan hadir tepat waktu.', 'Rapat evaluasi kinerja triwulan pertama dihadiri oleh seluruh kepala bidang.', 'Meskipun hujan deras, tetapi kegiatan bakti sosial tetap dilaksanakan.', 'Hasil daripada penelitian tersebut sangat bermanfaat bagi masyarakat.'],
                'ans' => 'C',
                'exp' => 'Pilihan C hemat kata dan jelas struktur S-P-O. Pilihan A pleonasme (para + sekalian), B (demi untuk), D (meskipun + tetapi), dan E (daripada) tidak efektif.',
            ],
            [
                'sub_topic' => 'Bahasa Indonesia (Penulisan Imbuhan & Partikel)',
                'q' => 'Penulisan partikel "pun" dan kata depan yang tepat sesuai EYD V terdapat pada kalimat...',
                'opts' => ['Di manapun berada, integritas harus tetap di jaga.', 'Walaupun lelah, ia tetap bekerja di kantor hingga sore.', 'Apapun masalahnya, kita harus menyelesaikannya di dalam forum.', 'Kemanapun ia pergi, buku catatan itu selalu di bawa.', 'Siapa pun yang melanggar aturan akan di berikan sanksi.'],
                'ans' => 'B',
                'exp' => '"Walaupun" adalah kata penghubung yang penulisannya serangkai, dan "di kantor" dipisah karena menunjukkan tempat. Kata kerja pasif seperti "dijaga", "dibawa", dan "diberikan" harus dirangkai.',
            ],
            [
                'sub_topic' => 'Integritas & Benturan Kepentingan',
                'q' => 'Ketika menjadi anggota tim seleksi mitra kerja sama, Anda mengetahui salah satu peserta seleksi adalah perusahaan milik saudara kandung Anda. Tindakan paling berintegritas adalah...',
                'opts' => ['Tetap menilai seperti biasa sambil diam-diam memberi skor tinggi', 'Menyatakan konflik kepentingan secara tertulis kepada atasan dan mengundurkan diri dari proses penilaian peserta tersebut', 'Meminta rekan tim memberi nilai tambahan agar tidak terlihat memihak', 'Membocorkan kisi-kisi wawancara sebelum hari penilaian', 'Mengganti nama pemilik perusahaan di berkas administrasi'],
                'ans' => 'B',
                'exp' => 'Deklarasi benturan kepentingan (conflict of interest) dan penarikan diri dari penilaian merupakan standar tata kelola pemerintahan yang bersih.',
            ],
            [
                'sub_topic' => 'Hak Asasi Manusia dalam UUD 1945',
                'q' => 'Menurut Pasal 28I ayat (1) UUD 1945, hak yang tidak dapat dikurangi dalam keadaan apa pun (non-derogable rights) meliputi...',
                'opts' => ['Hak memperoleh pekerjaan dan tunjangan jabatan', 'Hak untuk hidup, hak tidak disiksa, hak kemerdekaan pikiran dan hati nurani, serta hak tidak diperbudak', 'Hak mendirikan partai politik dan organisasi profesi', 'Hak mendapatkan subsidi perumahan dan transportasi', 'Hak mengajukan cuti tahunan di luar tanggungan negara'],
                'ans' => 'B',
                'exp' => 'Pasal 28I ayat (1) UUD 1945 menetapkan hak hidup, bebas dari penyiksaan, kemerdekaan pikiran/hati nurani, beragama, tidak diperbudak, diakui di hadapan hukum, dan tidak dituntut atas hukum berlaku surut sebagai hak non-derogable.',
            ],
        ];

        $rows = [];
        for ($i = 1; $i <= 30; $i++) {
            $item = $bank[($i * 5 + $pkgNum * 3) % count($bank)];
            $ans = $item['ans'];
            $rows[] = [
                'package_id' => $packageId,
                'category' => null,
                'number' => $i,
                'sub_topic' => $item['sub_topic'],
                'question_text' => $item['q'],
                'option_a' => $item['opts'][0],
                'option_b' => $item['opts'][1],
                'option_c' => $item['opts'][2],
                'option_d' => $item['opts'][3],
                'option_e' => $item['opts'][4],
                'correct_option' => $ans,
                'score_a' => $ans === 'A' ? 5 : 0,
                'score_b' => $ans === 'B' ? 5 : 0,
                'score_c' => $ans === 'C' ? 5 : 0,
                'score_d' => $ans === 'D' ? 5 : 0,
                'score_e' => $ans === 'E' ? 5 : 0,
                'explanation' => $item['exp'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    private function generateTiuV2Questions(int $packageId, int $pkgNum, string $now): array
    {
        $logicBank = [
            [
                'sub_topic' => 'Ekuivalensi Logika',
                'q' => 'Pernyataan "Jika anggaran disetujui, maka pengadaan perangkat lunak segera dilaksanakan" ekuivalen dengan...',
                'opts' => ['Jika anggaran tidak disetujui, maka pengadaan perangkat lunak tidak dilaksanakan.', 'Anggaran tidak disetujui atau pengadaan perangkat lunak segera dilaksanakan.', 'Pengadaan perangkat lunak dilaksanakan jika dan hanya jika anggaran tidak disetujui.', 'Anggaran disetujui dan pengadaan perangkat lunak tidak dilaksanakan.', 'Jika pengadaan dilaksanakan, maka anggaran pasti disetujui.'],
                'ans' => 'B',
                'exp' => 'Implikasi (P -> Q) secara logika ekuivalen dengan (~P v Q), yaitu "Anggaran tidak disetujui atau pengadaan perangkat lunak segera dilaksanakan".',
            ],
            [
                'sub_topic' => 'Penalaran Analitis (Urutan Jadwal)',
                'q' => 'Lima pegawai (A, B, C, D, E) mendapat jadwal presentasi berurutan Senin–Jumat. B tampil sebelum D. C tampil tepat setelah A. E tampil di hari terakhir (Jumat). Jika A tampil pada hari Rabu, siapa yang tampil pada hari Senin?',
                'opts' => ['A', 'B', 'C', 'D', 'E'],
                'ans' => 'B',
                'exp' => 'E = Jumat, A = Rabu, maka C = Kamis (tepat setelah A). Sisa hari Senin dan Selasa untuk B dan D. Karena B sebelum D, maka B = Senin dan D = Selasa.',
            ],
            [
                'sub_topic' => 'Ingkaran Pernyataan',
                'q' => 'Ingkaran dari pernyataan "Semua peserta tryout membawa kartu ujian dan datang sebelum pukul 08.00" adalah...',
                'opts' => ['Semua peserta tryout tidak membawa kartu ujian atau datang setelah pukul 08.00.', 'Ada peserta tryout yang tidak membawa kartu ujian atau datang tidak sebelum pukul 08.00.', 'Tidak ada peserta tryout yang membawa kartu ujian.', 'Semua peserta tryout membawa kartu ujian atau datang tepat pukul 08.00.', 'Ada peserta tryout yang membawa kartu ujian dan datang tepat waktu.'],
                'ans' => 'B',
                'exp' => 'Ingkaran dari "Semua (P dan Q)" adalah "Ada/Sebagian (~P atau ~Q)".',
            ],
            [
                'sub_topic' => 'Analogi Verbal',
                'q' => 'ARCA : PAHAT = LUKISAN : ...',
                'opts' => ['Kanvas', 'Kuas', 'Cat', 'Bingkai', 'Pameran'],
                'ans' => 'B',
                'exp' => 'Arca dibuat menggunakan alat pahat, sebagaimana lukisan dibuat menggunakan alat kuas.',
            ],
        ];

        $rows = [];
        for ($i = 1; $i <= 30; $i++) {
            $seed = ($pkgNum * 37) + ($i * 19);
            $mode = $i % 5;

            if ($mode === 1) {
                // Deret bertingkat (selisih bertambah +2, +4, +6, +8, +10)
                $start = 3 + ($seed % 15);
                $step0 = 2 + ($seed % 5);
                $inc = 2 + ($seed % 3);
                $n1 = $start;
                $n2 = $n1 + $step0;
                $n3 = $n2 + $step0 + $inc;
                $n4 = $n3 + $step0 + (2 * $inc);
                $n5 = $n4 + $step0 + (3 * $inc);
                $ans = $n5 + $step0 + (4 * $inc);
                $opts = [$ans - 2, $ans, $ans + $inc, $ans + 4, $ans - 4];
                $ansLetter = 'B';
                $qText = "Tentukan angka berikutnya pada deret bertingkat: {$n1}, {$n2}, {$n3}, {$n4}, {$n5}, ...";
                $exp = "Selisih tiap suku bertambah +{$inc}: +{$step0}, +".($step0 + $inc).", +".($step0 + 2 * $inc).", +".($step0 + 3 * $inc).", lalu +".($step0 + 4 * $inc)." -> {$n5} + ".($step0 + 4 * $inc)." = {$ans}.";
                $subTopic = 'Deret Bertingkat';
            } elseif ($mode === 2) {
                // Kecepatan - Jarak - Waktu (berpapasan)
                $v1 = 40 + (($seed % 4) * 10);
                $v2 = 50 + (($seed % 3) * 10);
                $jam = 2 + ($seed % 3);
                $jarak = ($v1 + $v2) * $jam;
                $opts = [$jam - 0.5, $jam + 1, $jam, $jam + 0.5, $jam + 2];
                $ansLetter = 'C';
                $qText = "Mobil A melaju dari Kota X ke Kota Y dengan kecepatan {$v1} km/jam, sementara Mobil B melaju dari Kota Y ke Kota X pada waktu bersamaan dengan kecepatan {$v2} km/jam. Jika jarak kedua kota {$jarak} km, setelah berapa jam mereka berpapasan?";
                $exp = "Waktu berpapasan = Jarak / (v1 + v2) = {$jarak} / ({$v1} + {$v2}) = {$jarak} / ".($v1 + $v2)." = {$jam} jam.";
                $subTopic = 'Kecepatan, Jarak & Waktu';
            } elseif ($mode === 3) {
                // Diskon & Persentase
                $hargaAwal = (100 + ($seed % 10) * 20) * 1000;
                $diskon = [10, 15, 20, 25][$seed % 4];
                $hargaAkhir = (int) ($hargaAwal * (100 - $diskon) / 100);
                $opts = [
                    'Rp'.number_format($hargaAkhir, 0, ',', '.'),
                    'Rp'.number_format($hargaAkhir + 5000, 0, ',', '.'),
                    'Rp'.number_format($hargaAkhir - 5000, 0, ',', '.'),
                    'Rp'.number_format($hargaAwal - $diskon * 100, 0, ',', '.'),
                    'Rp'.number_format($hargaAkhir + 10000, 0, ',', '.'),
                ];
                $ansLetter = 'A';
                $qText = 'Harga sebuah buku panduan CAT CPNS adalah Rp'.number_format($hargaAwal, 0, ',', '.').". Jika toko memberikan diskon {$diskon}%, berapa harga yang harus dibayar?";
                $exp = "Potongan = {$diskon}% × Rp".number_format($hargaAwal, 0, ',', '.').' = Rp'.number_format($hargaAwal - $hargaAkhir, 0, ',', '.').', sehingga harga bayar = Rp'.number_format($hargaAkhir, 0, ',', '.').'.';
                $subTopic = 'Aritmatika Sosial (Diskon)';
            } elseif ($mode === 4) {
                // Peluang sederhana (mengambil bola)
                $merah = 3 + ($seed % 4);
                $biru = 2 + ($seed % 5);
                $total = $merah + $biru;
                $opts = [
                    "{$biru}/{$total}",
                    "{$merah}/{$biru}",
                    "{$merah}/{$total}",
                    "1/{$total}",
                    ($merah - 1)."/{$total}",
                ];
                $ansLetter = 'C';
                $qText = "Sebuah kotak berisi {$merah} kartu merah dan {$biru} kartu biru. Jika diambil 1 kartu secara acak, berapakah peluang terambilnya kartu merah?";
                $exp = "Total kartu = {$merah} + {$biru} = {$total}. Peluang terambil kartu merah = {$merah}/{$total}.";
                $subTopic = 'Peluang Dasar';
            } else {
                $item = $logicBank[($i + $pkgNum) % count($logicBank)];
                $opts = $item['opts'];
                $ansLetter = $item['ans'];
                $qText = $item['q'];
                $exp = $item['exp'];
                $subTopic = $item['sub_topic'];
            }

            $rows[] = [
                'package_id' => $packageId,
                'category' => null,
                'number' => $i,
                'sub_topic' => $subTopic,
                'question_text' => $qText,
                'option_a' => (string) $opts[0],
                'option_b' => (string) $opts[1],
                'option_c' => (string) $opts[2],
                'option_d' => (string) $opts[3],
                'option_e' => (string) $opts[4],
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

    private function generateTkpV2Questions(int $packageId, int $pkgNum, string $now): array
    {
        $bank = [
            [
                'sub_topic' => 'Transformasi Digital & SPBE',
                'q' => 'Instansi Anda meluncurkan aplikasi layanan administrasi berbasis web untuk menggantikan formulir kertas, tetapi sebagian pegawai senior masih enggan beralih karena belum terbiasa. Sebagai ASN muda, langkah Anda adalah...',
                'ranked' => [
                    'Membuat panduan ringkas langkah demi langkah dan mendampingi rekan senior mempraktikkan aplikasi dengan sabar',
                    'Mengusulkan sesi pelatihan singkat bersama tim TI agar seluruh pegawai bisa mencoba langsung',
                    'Mengajak beberapa rekan yang sudah paham untuk membantu memproses input data sementara',
                    'Memfokuskan penggunaan aplikasi hanya pada pegawai muda terlebih dahulu',
                    'Membiarkan mereka tetap memakai formulir kertas selama pekerjaan tidak menumpuk',
                ],
                'exp' => 'Nilai Adaptif & Kolaboratif BerAKHLAK mendorong pendampingan aktif dan empati saat terjadi perubahan sistem kerja digital.',
            ],
            [
                'sub_topic' => 'Pelayanan Publik Inklusif',
                'q' => 'Seorang penyandang disabilitas datang ke loket layanan pada jam istirahat menjelang loket ditutup sementara karena petugas lain sudah keluar. Sikap Anda yang paling tepat adalah...',
                'ranked' => [
                    'Melayani keperluan pemohon tersebut dengan ramah hingga tuntas terlebih dahulu sebelum beristirahat',
                    'Mempersilakan pemohon duduk di ruang tunggu yang nyaman dan menyelesaikan berkas prioritasnya dengan cepat',
                    'Mencatat keperluannya dan mengarahkan ke petugas piket agar tetap dibantu saat itu juga',
                    'Meminta pemohon menunggu 30 menit hingga jam istirahat selesai',
                    'Menyarankan pemohon datang kembali keesokan harinya dengan membawa pendamping',
                ],
                'exp' => 'Berorientasi Pelayanan menuntut empati, responsif, dan prioritas khusus bagi kelompok rentan/disabilitas.',
            ],
            [
                'sub_topic' => 'Keamanan Data & Kerahasiaan',
                'q' => 'Seorang kenalan yang bekerja sebagai peneliti meminta salinan database mentah berisi NIK dan alamat warga yang dikelola unit Anda tanpa surat izin resmi, dengan alasan untuk riset akademik. Sikap Anda adalah...',
                'ranked' => [
                    'Menolak memberikan data mentah dan mengarahkan yang bersangkutan mengajukan permohonan resmi sesuai prosedur PPID serta aturan perlindungan data pribadi',
                    'Menjelaskan bahwa data kependudukan dilindungi undang-undang dan hanya bisa diberikan dalam bentuk agregat melalui jalur resmi',
                    'Melaporkan permintaan tersebut kepada atasan agar ditindaklanjuti sesuai SOP',
                    'Memberikan data setelah menghapus kolom nama namun tetap menyertakan data lainnya',
                    'Memberikan sebagian data karena tujuannya untuk penelitian kampus',
                ],
                'exp' => 'Akuntabel dan amanah berarti menjaga kerahasiaan data pribadi warga sesuai UU Perlindungan Data Pribadi dan SOP instansi.',
            ],
            [
                'sub_topic' => 'Adaptasi Mutasi & Penugasan Baru',
                'q' => 'Anda baru saja dimutasi ke unit kerja di daerah terpencil yang memiliki keterbatasan fasilitas internet dibandingkan kantor pusat. Sikap Anda adalah...',
                'ranked' => [
                    'Menerima penugasan dengan positif, segera memetakan kondisi lapangan, dan mencari solusi kerja yang efektif termasuk mode luring/sinkronisasi terjadwal',
                    'Beradaptasi cepat dengan budaya kerja setempat sambil mengusulkan penguatan jaringan secara bertahap',
                    'Mempelajari alur kerja pegawai senior di unit baru agar tetap bisa memenuhi target',
                    'Menjalankan tugas seadanya sesuai fasilitas yang tersedia',
                    'Mengajukan permohonan pindah kembali ke kantor pusat setelah beberapa minggu',
                ],
                'exp' => 'ASN yang Adaptif mampu menyesuaikan diri dengan cepat di lingkungan baru dan tetap produktif meski menghadapi keterbatasan.',
            ],
            [
                'sub_topic' => 'Anti-Radikalisme & Harmonis',
                'q' => 'Di grup komunikasi internal kantor, seorang rekan membagikan konten yang menyudutkan kelompok agama tertentu dan mengajak rekan lain memboikot kegiatan kantor yang melibatkan kelompok tersebut. Sikap Anda adalah...',
                'ranked' => [
                    'Mengingatkan secara santun dan tegas di forum atau melalui pimpinan bahwa ASN wajib menjaga netralitas, toleransi, dan persatuan bangsa sesuai kode etik',
                    'Melaporkan konten tersebut kepada atasan/pejabat pembina kepegawaian agar ditangani sesuai aturan disiplin ASN',
                    'Tidak ikut menyebarkan dan meluruskan informasi dengan pesan persatuan',
                    'Mengabaikan pesan tersebut dan keluar dari grup agar tidak terlibat perdebatan',
                    'Mendiamkan saja karena merasa bukan urusan bagian Anda',
                ],
                'exp' => 'ASN wajib menjadi perekat dan pemersatu bangsa (Harmonis & Loyal), menolak ujaran kebencian maupun intoleransi di lingkungan kerja.',
            ],
            [
                'sub_topic' => 'Jejaring Kerja & Kolaborasi Lintas Unit',
                'q' => 'Proyek integrasi data antara dinas Anda dan dua dinas lain terlambat karena perbedaan format laporan dari masing-masing dinas. Sebagai koordinator teknis, Anda akan...',
                'ranked' => [
                    'Menginisiasi pertemuan lintas dinas untuk menyepakati satu standar format bersama yang praktis bagi semua pihak',
                    'Menyusun draf template standar terlebih dahulu lalu meminta masukan dari perwakilan kedua dinas lain',
                    'Mengusulkan kepada pimpinan agar diadakan rapat koordinasi antar-kepala bidang',
                    'Mengonversi data dinas lain secara manual sendiri agar laporan Anda cepat selesai',
                    'Menunggu dinas lain mengirim ulang format mereka sesuai keinginan unit Anda',
                ],
                'exp' => 'Kolaboratif berarti membangun sinergi lintas unit melalui komunikasi terbuka dan penyelarasan standar bersama.',
            ],
        ];

        $rows = [];
        for ($i = 1; $i <= 30; $i++) {
            $item = $bank[($i * 5 + $pkgNum * 3) % count($bank)];
            $shift = ($i * 2 + $pkgNum) % 5;
            $options = [];
            $scores = [];
            $letters = ['A', 'B', 'C', 'D', 'E'];

            for ($idx = 0; $idx < 5; $idx++) {
                $letterIdx = ($idx + $shift) % 5;
                $letter = $letters[$letterIdx];
                $options[$letter] = $item['ranked'][$idx];
                $scores[$letter] = 5 - $idx;
            }

            $rows[] = [
                'package_id' => $packageId,
                'category' => null,
                'number' => $i,
                'sub_topic' => $item['sub_topic'],
                'question_text' => $item['q'],
                'option_a' => $options['A'],
                'option_b' => $options['B'],
                'option_c' => $options['C'],
                'option_d' => $options['D'],
                'option_e' => $options['E'],
                'correct_option' => null,
                'score_a' => $scores['A'],
                'score_b' => $scores['B'],
                'score_c' => $scores['C'],
                'score_d' => $scores['D'],
                'score_e' => $scores['E'],
                'explanation' => $item['exp'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }
}
