<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CpnsPackageSeeder extends Seeder
{
    public function run(): void
    {
        if (Question::count() >= 10000 && Package::count() >= 310) {
            return;
        }

        DB::disableQueryLog();

        DB::transaction(function () {
            $categories = [
                'TWK' => [
                    'passing_grade' => 65,
                    'duration' => 30,
                    'desc' => 'Tes Wawasan Kebangsaan HOTS sesuai kisi-kisi BKN (Pancasila, UUD 1945, Bhinneka Tunggal Ika, NKRI, Integritas, Bela Negara, Bahasa Indonesia).',
                ],
                'TIU' => [
                    'passing_grade' => 70,
                    'duration' => 30,
                    'desc' => 'Tes Intelegensia Umum (Verbal, Silogisme, Analitis, Deret Angka, Aritmatika Sosial, Perbandingan Kuantitatif).',
                ],
                'TKP' => [
                    'passing_grade' => 110,
                    'duration' => 30,
                    'desc' => 'Tes Karakteristik Pribadi BerAKHLAK (Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK, Profesionalisme, Anti Radikalisme).',
                ],
            ];

            $now = now()->toDateTimeString();

            // 100 Paket TWK + 100 Paket TIU + 100 Paket TKP (masing-masing 30 soal = 9.000 soal)
            foreach ($categories as $category => $meta) {
                for ($pkgNum = 1; $pkgNum <= 100; $pkgNum++) {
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
                        'TWK' => $this->generateTwkQuestions($package->id, $pkgNum, $now),
                        'TIU' => $this->generateTiuQuestions($package->id, $pkgNum, $now),
                        'TKP' => $this->generateTkpQuestions($package->id, $pkgNum, $now),
                    };

                    Question::insert($questions);
                }
            }

            // 10 Paket Gabungan SKD Lengkap (110 Soal: 30 TWK + 35 TIU + 45 TKP = 1.100 soal)
            for ($skdNum = 1; $skdNum <= 10; $skdNum++) {
                $skdPackage = Package::firstOrCreate(
                    ['category' => 'SKD', 'number' => $skdNum],
                    [
                        'title' => "Tryout SKD Lengkap {$skdNum}",
                        'description' => 'Simulasi penuh standar CAT BKN: 30 TWK (PG 65) + 35 TIU (PG 80) + 45 TKP (PG 166) dalam 100 menit.',
                        'duration_minutes' => 100,
                        'passing_grade' => 311,
                        'is_active' => true,
                    ]
                );

                if ($skdPackage->questions()->count() >= 110) {
                    continue;
                }

                $skdQuestions = $this->generateSkdCombinedQuestions($skdPackage->id, $skdNum, $now);
                Question::insert($skdQuestions);
            }
        });

        $this->call(CpnsPackageExpansionSeeder::class);
        $this->call(TiuFiguralSeeder::class);
    }

    private function generateSkdCombinedQuestions(int $packageId, int $skdNum, string $now): array
    {
        $twk = $this->generateTwkQuestions($packageId, $skdNum + 100, $now);
        foreach ($twk as &$row) {
            $row['category'] = 'TWK';
        }
        unset($row);

        $tiuA = $this->generateTiuQuestions($packageId, $skdNum + 100, $now);
        $tiuB = array_slice($this->generateTiuQuestions($packageId, $skdNum + 120, $now), 0, 5);
        $tiu = array_merge($tiuA, $tiuB);
        foreach ($tiu as $idx => &$row) {
            $row['category'] = 'TIU';
            $row['number'] = 31 + $idx;
        }
        unset($row);

        $tkpA = $this->generateTkpQuestions($packageId, $skdNum + 100, $now);
        $tkpB = array_slice($this->generateTkpQuestions($packageId, $skdNum + 120, $now), 0, 15);
        $tkp = array_merge($tkpA, $tkpB);
        foreach ($tkp as $idx => &$row) {
            $row['category'] = 'TKP';
            $row['number'] = 66 + $idx;
        }
        unset($row);

        return array_merge($twk, $tiu, $tkp);
    }

    private function generateTwkQuestions(int $packageId, int $pkgNum, string $now): array
    {
        $bank = [
            [
                'sub_topic' => 'Pancasila',
                'q' => 'Sebuah Peraturan Daerah (Perda) dibatalkan melalui uji materi Mahkamah Agung karena dinilai diskriminatif dan mencederai rasa keadilan kelompok masyarakat tertentu. Dalam tata urutan perundang-undangan, pembatalan tersebut menegaskan kedudukan Pancasila sebagai...',
                'opts' => ['Perjanjian luhur saat kemerdekaan', 'Sumber dari segala sumber hukum negara', 'Ideologi tertutup yang kaku', 'Pedoman teknis administrasi daerah', 'Konvensi ketatanegaraan tidak tertulis'],
                'ans' => 'B',
                'exp' => 'Pancasila adalah staatsfundamentalnorm (sumber dari segala sumber hukum). Seluruh peraturan di bawahnya termasuk Perda tidak boleh bertentangan dengan nilai keadilan Pancasila.',
            ],
            [
                'sub_topic' => 'UUD 1945',
                'q' => 'Pasal 27 ayat (3) UUD 1945 menyatakan setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara, sedangkan UU PSDN mengatur keikutsertaan sipil dalam Komponen Cadangan bersifat sukarela. Penalaran konstitusional yang tepat adalah...',
                'opts' => ['Kewajiban bela negara hanya berlaku bagi prajurit aktif TNI', 'Warga sipil bebas menolak segala bentuk bela negara', 'Bela negara dapat diwujudkan melalui pengabdian profesi, sedangkan komponen cadangan militer bersifat sukarela', 'Pertahanan negara sepenuhnya diserahkan kepada pihak swasta', 'Undang-undang dapat menghapus perintah konstitusi'],
                'ans' => 'C',
                'exp' => 'Berdasarkan UU No. 23 Tahun 2019, bela negara mencakup pengabdian sesuai profesi (ASN, guru, dokter) yang bersifat wajib konstitusional, sementara pelatihan militer Komcad bersifat sukarela.',
            ],
            [
                'sub_topic' => 'Integritas & Bela Negara',
                'q' => 'Seorang PNS pelayanan perizinan menemukan sebuah ponsel baru di mejanya dari rekanan usaha sebagai "ucapan terima kasih" atas kelancaran berkas sebelumnya. Sikap berintegritas yang paling tepat adalah...',
                'opts' => ['Menerima dengan syarat tidak memengaruhi berkas berikutnya', 'Menolak tegas dan melaporkan potensi gratifikasi ke Unit Pengendali Gratifikasi (UPG)', 'Menyimpan barang di laci agar tidak terlihat rekan kerja', 'Membagikan barang tersebut kepada staf operasional kantor', 'Mengembalikan diam-diam di luar jam kerja tanpa catatan'],
                'ans' => 'B',
                'exp' => 'Sesuai UU Tipikor dan pedoman KPK, pemberian yang berhubungan dengan jabatan adalah gratifikasi. ASN wajib menolak atau melaporkan ke UPG/KPK maksimal 30 hari kerja.',
            ],
            [
                'sub_topic' => 'Nasionalisme',
                'q' => 'Arus globalisasi membuat sebagian generasi muda lebih menggemari budaya populer asing dibanding kesenian tradisional daerah. Sebagai ASN, langkah paling konstruktif untuk menjaga identitas nasional adalah...',
                'opts' => ['Memblokir seluruh akses media sosial asing', 'Menyaring budaya asing yang masuk dan aktif mempromosikan budaya lokal melalui platform digital', 'Mengabaikannya karena perubahan budaya tidak dapat dicegah', 'Melarang generasi muda mempelajari bahasa asing', 'Mengikuti seluruh tren asing agar tidak dianggap tertinggal'],
                'ans' => 'B',
                'exp' => 'Nasionalisme modern menuntut sikap adaptif sekaligus selektif: memfilter budaya luar yang tidak sesuai nilai bangsa sambil mempromosikan budaya lokal secara kreatif.',
            ],
            [
                'sub_topic' => 'Bela Negara',
                'q' => 'Di ruang digital, penyebaran hoaks dan disinformasi kerap memicu polarisasi di tengah masyarakat. Wujud nyata bela negara non-fisik seorang ASN dalam menghadapi kondisi tersebut adalah...',
                'opts' => ['Melakukan peretasan terhadap akun penyebar hoaks', 'Menerapkan saring sebelum sharing, memverifikasi fakta, dan menyebarkan narasi pemersatu', 'Menghapus semua akun media sosial agar aman', 'Melaporkan setiap orang yang berbeda pendapat politik', 'Memboikot seluruh layanan internet'],
                'ans' => 'B',
                'exp' => 'Literasi digital, verifikasi informasi (saring sebelum sharing), dan menjaga ruang publik tetap kondusif adalah wujud bela negara non-fisik di era informasi.',
            ],
            [
                'sub_topic' => 'Pancasila',
                'q' => 'Pengamalan sila ke-2 "Kemanusiaan yang Adil dan Beradab" di loket pelayanan publik paling tepat ditunjukkan dengan...',
                'opts' => ['Mengutamakan musyawarah saat rapat internal', 'Memberikan pelayanan yang sama dan ramah kepada semua pemohon tanpa diskriminasi status sosial', 'Menjaga kerukunan saat peringatan hari besar keagamaan', 'Membeli seragam dinas buatan UMKM lokal', 'Menyelesaikan laporan keuangan tepat waktu'],
                'ans' => 'B',
                'exp' => 'Sila ke-2 menekankan pengakuan kesetaraan martabat manusia dan perlakuan adil tanpa membedakan latar belakang sosial, ekonomi, suku, atau agama.',
            ],
            [
                'sub_topic' => 'UUD 1945',
                'q' => 'Menurut Pasal 1 ayat (2) UUD NRI 1945 setelah amandemen, kedaulatan berada di tangan rakyat dan dilaksanakan menurut...',
                'opts' => ['Ketetapan MPR', 'Undang-Undang Dasar', 'Peraturan Pemerintah Pengganti UU', 'Keputusan Presiden', 'Peraturan Daerah'],
                'ans' => 'B',
                'exp' => 'Pasal 1 ayat (2) UUD 1945 hasil amandemen ketiga menegaskan kedaulatan rakyat dilaksanakan menurut Undang-Undang Dasar (konstitusi).',
            ],
            [
                'sub_topic' => 'UUD 1945',
                'q' => 'Lembaga negara yang berwenang memutus sengketa kewenangan lembaga negara yang kewenangannya diberikan oleh UUD 1945 serta menguji undang-undang terhadap UUD 1945 adalah...',
                'opts' => ['Mahkamah Agung', 'Mahkamah Konstitusi', 'Komisi Yudisial', 'Dewan Perwakilan Daerah', 'Badan Pemeriksa Keuangan'],
                'ans' => 'B',
                'exp' => 'Pasal 24C ayat (1) UUD 1945 memberikan kewenangan tersebut kepada Mahkamah Konstitusi dengan putusan bersifat final.',
            ],
            [
                'sub_topic' => 'NKRI & Sejarah Nasional',
                'q' => 'Deklarasi Djuanda 13 Desember 1957 menjadi tonggak penting kedaulatan wilayah Indonesia karena menegaskan prinsip...',
                'opts' => ['Landas kontinen Asia Tenggara', 'Negara kepulauan (Archipelagic State) di mana laut menjadi penghubung pulau', 'Otonomi khusus provinsi perbatasan', 'Zona perdagangan bebas maritim', 'Pembagian wilayah waktu nasional'],
                'ans' => 'B',
                'exp' => 'Deklarasi Djuanda menyatukan wilayah darat dan laut di antara pulau-pulau Indonesia sebagai satu kesatuan wilayah kedaulatan negara kepulauan.',
            ],
            [
                'sub_topic' => 'NKRI & Sejarah Nasional',
                'q' => 'Tujuan utama golongan muda membawa Soekarno dan Hatta ke Rengasdengklok pada 16 Agustus 1945 adalah...',
                'opts' => ['Menyusun kabinet pemerintahan baru', 'Menjauhkan keduanya dari pengaruh Jepang agar proklamasi segera dilaksanakan', 'Memilih lagu kebangsaan Indonesia Raya', 'Merumuskan naskah Piagam Jakarta', 'Membentuk Badan Keamanan Rakyat'],
                'ans' => 'B',
                'exp' => 'Peristiwa Rengasdengklok bertujuan mendesak proklamasi kemerdekaan dilaksanakan segera atas kekuatan bangsa sendiri tanpa campur tangan PPKI bentukan Jepang.',
            ],
            [
                'sub_topic' => 'Bhinneka Tunggal Ika',
                'q' => 'Kitab Kakawin Sutasoma yang memuat ungkapan "Bhinneka Tunggal Ika tan hana dharma mangrwa" ditulis oleh...',
                'opts' => ['Mpu Prapanca', 'Mpu Tantular', 'Mpu Sedah', 'Mpu Panuluh', 'Mpu Kanwa'],
                'ans' => 'B',
                'exp' => 'Mpu Tantular menulis Kakawin Sutasoma pada masa Majapahit sebagai pesan toleransi antarumat beragama dan keberagaman.',
            ],
            [
                'sub_topic' => 'Bahasa Indonesia',
                'q' => 'Penulisan kata baku yang seluruhnya tepat sesuai KBBI dan EYD V terdapat pada kalimat...',
                'opts' => ['Apotik itu melayani resep dokter selama 24 jam.', 'Analisa dampak lingkungan dilakukan secara berkala.', 'Sistem antrean daring mempermudah masyarakat mengakses layanan.', 'Jadwal praktek spesialis ditempel di papan pengumuman.', 'Kwalitas pelayanan publik harus ditingkatkan.'],
                'ans' => 'C',
                'exp' => 'Bentuk baku: sistem, antrean, daring. Kata tidak baku pada opsi lain: apotik (apotek), analisa (analisis), praktek (praktik), kwalitas (kualitas).',
            ],
            [
                'sub_topic' => 'Bahasa Indonesia',
                'q' => 'Manakah kalimat efektif yang tidak mengandung pleonasme maupun kesalahan struktur subjek-predikat?',
                'opts' => ['Bagi seluruh peserta harap segera memasuki ruang ujian.', 'Para hadirin sekalian dimohon berdiri sejenak.', 'Peserta seleksi wajib membawa kartu identitas yang masih berlaku.', 'Meskipun hujan deras, tetapi ia tetap berangkat bekerja.', 'Waktu dan tempat kami persilakan kepada narasumber.'],
                'ans' => 'C',
                'exp' => 'Kalimat C memiliki pola S-P-O yang utuh tanpa kata tugas di awal subjek ("Bagi") dan tanpa pengulangan makna ("Para hadirin sekalian").',
            ],
            [
                'sub_topic' => 'Pancasila',
                'q' => 'Tiga dimensi Pancasila sebagai ideologi terbuka menurut Alfian adalah dimensi realitas, dimensi idealisme, dan dimensi...',
                'opts' => ['Dogmatis', 'Fleksibilitas', 'Pragmatis', 'Statis', 'Formalitas'],
                'ans' => 'B',
                'exp' => 'Dimensi fleksibilitas berarti Pancasila mampu menyesuaikan dan mengembangkan pemikiran baru tanpa kehilangan jati diri nilai dasarnya.',
            ],
            [
                'sub_topic' => 'UUD 1945',
                'q' => 'Pasal 28D ayat (1) UUD 1945 menjamin setiap orang berhak atas pengakuan, jaminan, perlindungan, dan kepastian hukum yang adil serta...',
                'opts' => ['Kebebasan memilih domisili', 'Perlakuan yang sama di hadapan hukum', 'Hak atas pendidikan tinggi', 'Kebebasan mendirikan serikat pekerja', 'Hak mendapat subsidi negara'],
                'ans' => 'B',
                'exp' => 'Pasal 28D ayat (1) menegaskan prinsip equality before the law (perlakuan yang sama di hadapan hukum).',
            ],
            [
                'sub_topic' => 'Integritas & Bela Negara',
                'q' => 'Seorang bendahara instansi menemukan selisih kecil pada bukti kwitansi perjalanan dinas rekan kerjanya. Tindakan yang mencerminkan integritas akuntabel adalah...',
                'opts' => ['Menutup selisih tersebut dengan dana pribadi agar cepat selesai', 'Meminta rekan kerja melengkapi bukti sah dan mengembalikan kelebihan bayar ke kas negara', 'Mengabaikannya karena nominalnya tidak signifikan', 'Menandatangani laporan tanpa memeriksa ulang', 'Mengubah angka pada laporan agar terlihat seimbang'],
                'ans' => 'B',
                'exp' => 'Integritas menuntut ketepatan pertanggungjawaban keuangan negara sekecil apa pun nominalnya sesuai bukti riil.',
            ],
            [
                'sub_topic' => 'Nasionalisme',
                'q' => 'Sumpah Pemuda 28 Oktober 1928 memiliki makna strategis dalam pembentukan karakter bangsa Indonesia, terutama dalam aspek...',
                'opts' => ['Pengakuan kemerdekaan secara de jure dari Belanda', 'Penegasan satu tanah air, satu bangsa, dan satu bahasa persatuan melampaui sekat kedaerahan', 'Pembentukan tentara nasional pertama', 'Pengesahan UUD 1945', 'Penetapan sistem ekonomi terpimpin'],
                'ans' => 'B',
                'exp' => 'Sumpah Pemuda menyatukan berbagai organisasi kepemudaan berbasis daerah/suku menjadi satu kesadaran kebangsaan Indonesia.',
            ],
            [
                'sub_topic' => 'Bhinneka Tunggal Ika',
                'q' => 'Sikap ekstrem yang menganggap suku atau budayanya sendiri jauh lebih unggul dan merendahkan budaya kelompok lain disebut...',
                'opts' => ['Patriotisme', 'Etnosentrisme', 'Nasionalisme', 'Pluralisme', 'Inklusivisme'],
                'ans' => 'B',
                'exp' => 'Etnosentrisme menilai budaya lain dengan standar budayanya sendiri dan merasa paling unggul, sehingga berpotensi memicu konflik sosial.',
            ],
            [
                'sub_topic' => 'Bahasa Indonesia',
                'q' => 'Penulisan gabungan kata yang benar sesuai kaidah EYD V adalah...',
                'opts' => ['tanggungjawab, kerjasama, tandatangan', 'tanggung jawab, kerja sama, tanda tangan', 'tanggung-jawab, kerja-sama, tanda-tangan', 'tanggungjawab, kerja sama, tandatangan', 'tanggung jawab, kerjasama, tanda tangan'],
                'ans' => 'B',
                'exp' => 'Gabungan kata dasar (tanggung jawab, kerja sama, tanda tangan) ditulis terpisah kecuali mendapat awalan dan akhiran sekaligus (mis. pertanggungjawaban).',
            ],
            [
                'sub_topic' => 'UUD 1945',
                'q' => 'Dalam sistem pemerintahan presidensial menurut UUD 1945, Presiden memegang kekuasaan pemerintahan sekaligus...',
                'opts' => ['Bertanggung jawab secara politik kepada DPR dan dapat dijatuhkan lewat mosi tidak percaya', 'Tidak dapat membubarkan DPR, dan masa jabatannya tetap sesuai konstitusi', 'Dipilih oleh MPR setiap lima tahun sekali', 'Menjabat sebagai ketua Mahkamah Agung', 'Berhak membatalkan putusan Mahkamah Konstitusi'],
                'ans' => 'B',
                'exp' => 'Salah satu ciri sistem presidensial di Indonesia (Pasal 7C UUD 1945) adalah Presiden tidak dapat membekukan atau membubarkan DPR.',
            ],
            [
                'sub_topic' => 'NKRI & Sejarah Nasional',
                'q' => 'Pada sidang BPUPKI pertama (29 Mei – 1 Juni 1945), agenda utama yang dibahas oleh para pendiri bangsa adalah...',
                'opts' => ['Penetapan ibu kota negara', 'Perumusan dasar negara Indonesia merdeka', 'Pembagian wilayah provinsi', 'Pemilihan anggota DPR sementara', 'Pembentukan Tentara Nasional'],
                'ans' => 'B',
                'exp' => 'Sidang BPUPKI I secara khusus membahas rumusan dasar negara yang disampaikan Moh. Yamin, Soepomo, dan Ir. Soekarno.',
            ],
            [
                'sub_topic' => 'Pancasila',
                'q' => 'Nilai keadilan sosial dalam sila ke-5 Pancasila diwujudkan dalam kebijakan ekonomi negara melalui prinsip...',
                'opts' => ['Monopoli pasar oleh korporasi besar', 'Pemerataan kesejahteraan dan perlindungan bagi kelompok ekonomi lemah', 'Penghapusan seluruh pajak daerah', 'Privatisasi seluruh sumber daya alam', 'Pembebasan tarif ekspor bagi konglomerat'],
                'ans' => 'B',
                'exp' => 'Sila ke-5 menghendaki pemerataan hasil pembangunan dan keadilan ekonomi bagi seluruh rakyat Indonesia.',
            ],
            [
                'sub_topic' => 'Bahasa Indonesia',
                'q' => 'Penulisan huruf kapital yang tepat sesuai EYD V terdapat pada kalimat...',
                'opts' => ['Saya bertemu dengan gubernur jawa barat di kantor.', 'Sungai Musi membelah Kota Palembang.', 'Kami berencana mendaki Gunung merapi bulan depan.', 'Setiap hari senin dilaksanakan upacara bendera.', 'Adik membeli jeruk Bali di pasar tradisional.'],
                'ans' => 'B',
                'exp' => 'Nama diri geografis yang disertai nama tempat (Sungai Musi, Kota Palembang) ditulis dengan huruf kapital pada awal setiap unsur.',
            ],
            [
                'sub_topic' => 'Integritas & Bela Negara',
                'q' => 'Seorang pejabat pengadaan diminta mempercepat pencairan proyek yang belum selesai 100% oleh pihak luar dengan imbalan komisi. Sikap yang mencerminkan nilai anti-korupsi adalah...',
                'opts' => ['Menyetujui pencairan sebagian agar proyek cepat berjalan', 'Menolak tegas dan hanya mencairkan anggaran sesuai progres fisik riil yang terverifikasi', 'Meminta staf yang menandatangani berita acara', 'Menunda pemeriksaan hingga akhir tahun anggaran', 'Menerima komisi untuk kas kegiatan kantor'],
                'ans' => 'B',
                'exp' => 'Akuntabilitas dan anti-korupsi mewajibkan kesesuaian antara realisasi fisik pekerjaan dan pencairan anggaran negara.',
            ],
        ];

        $rows = [];
        for ($i = 1; $i <= 30; $i++) {
            $item = $bank[($i * 7 + $pkgNum * 5) % count($bank)];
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

    private function generateTiuQuestions(int $packageId, int $pkgNum, string $now): array
    {
        $verbalBank = [
            [
                'sub_topic' => 'Silogisme',
                'q' => 'Semua pegawai yang disiplin selalu datang tepat waktu dan menyelesaikan pekerjaan sesuai target. Sebagian pegawai pemasaran datang tepat waktu tetapi tidak menyelesaikan pekerjaan sesuai target. Kesimpulan yang sah adalah...',
                'opts' => ['Sebagian pegawai pemasaran adalah pegawai yang disiplin.', 'Sebagian pegawai pemasaran bukan merupakan pegawai yang disiplin.', 'Semua pegawai pemasaran tidak disiplin.', 'Pegawai yang tidak menyelesaikan target pasti bukan bagian pemasaran.', 'Tidak ada pegawai pemasaran yang datang tepat waktu.'],
                'ans' => 'B',
                'exp' => 'Syarat disiplin adalah (tepat waktu DAN selesai target). Karena sebagian pegawai pemasaran tidak menyelesaikan target, maka sebagian pegawai pemasaran bukan pegawai yang disiplin.',
            ],
            [
                'sub_topic' => 'Silogisme',
                'q' => 'Semua peserta seleksi CPNS wajib membawa kartu ujian. Sebagian mahasiswa tingkat akhir mengikuti seleksi CPNS. Kesimpulan yang paling tepat adalah...',
                'opts' => ['Semua mahasiswa tingkat akhir wajib membawa kartu ujian.', 'Sebagian mahasiswa tingkat akhir wajib membawa kartu ujian.', 'Semua yang membawa kartu ujian adalah mahasiswa tingkat akhir.', 'Tidak ada mahasiswa tingkat akhir yang mengikuti seleksi CPNS.', 'Sebagian peserta CPNS tidak membawa kartu ujian.'],
                'ans' => 'B',
                'exp' => 'Sebagian mahasiswa tingkat akhir termasuk peserta seleksi CPNS, dan semua peserta seleksi CPNS wajib membawa kartu ujian.',
            ],
            [
                'sub_topic' => 'Sinonim & Antonim',
                'q' => 'Sinonim dari kata AKSELERASI adalah...',
                'opts' => ['Perlambatan', 'Percepatan', 'Penyeimbangan', 'Pengurangan', 'Penyesuaian'],
                'ans' => 'B',
                'exp' => 'Akselerasi berarti laju perubahan kecepatan atau percepatan.',
            ],
            [
                'sub_topic' => 'Sinonim & Antonim',
                'q' => 'Antonim dari kata HETEROGEN adalah...',
                'opts' => ['Beragam', 'Majemuk', 'Homogen', 'Kompleks', 'Variatif'],
                'ans' => 'C',
                'exp' => 'Heterogen berarti beraneka ragam unsur; lawannya adalah homogen (seragam/sejenis).',
            ],
            [
                'sub_topic' => 'Sinonim & Antonim',
                'q' => 'Sinonim dari kata EPILOG adalah...',
                'opts' => ['Pengantar', 'Penutup', 'Konflik', 'Ringkasan', 'Catatan kaki'],
                'ans' => 'B',
                'exp' => 'Epilog adalah bagian penutup pada karya sastra atau pidato; lawannya prolog (pembuka).',
            ],
            [
                'sub_topic' => 'Analogi Verbal',
                'q' => 'GURU : SEKOLAH = DOKTER : ...',
                'opts' => ['Stetoskop', 'Pasien', 'Resep', 'Rumah Sakit', 'Obat'],
                'ans' => 'D',
                'exp' => 'Hubungan profesi dan tempat bertugas: Guru di Sekolah, Dokter di Rumah Sakit.',
            ],
            [
                'sub_topic' => 'Analogi Verbal',
                'q' => 'KOMPAS : ARAH = TERMOMETER : ...',
                'opts' => ['Air Raksa', 'Suhu', 'Demam', 'Cuaca', 'Kaca'],
                'ans' => 'B',
                'exp' => 'Kompas adalah alat penunjuk arah; Termometer adalah alat pengukur suhu.',
            ],
            [
                'sub_topic' => 'Penalaran Analitis',
                'q' => 'Dalam suatu antrean loket, Andi berada di depan Budi. Citra berada tepat di belakang Budi. Dedi berada di depan Andi. Urutan antrean dari paling depan ke belakang adalah...',
                'opts' => ['Andi, Dedi, Budi, Citra', 'Dedi, Andi, Budi, Citra', 'Dedi, Budi, Andi, Citra', 'Citra, Budi, Andi, Dedi', 'Andi, Budi, Citra, Dedi'],
                'ans' => 'B',
                'exp' => 'Dedi > Andi > Budi > Citra, sehingga urutan dari depan adalah Dedi, Andi, Budi, Citra.',
            ],
            [
                'sub_topic' => 'Penalaran Analitis',
                'q' => 'Lima berkas (P, Q, R, S, T) diperiksa berurutan. P diperiksa sebelum Q tetapi sesudah R. S diperiksa paling akhir. T diperiksa tepat sebelum R. Urutan berkas yang diperiksa pertama kali adalah...',
                'opts' => ['P', 'Q', 'R', 'T', 'S'],
                'ans' => 'D',
                'exp' => 'Urutannya: T -> R -> P -> Q -> S. Jadi yang diperiksa pertama adalah T.',
            ],
        ];

        $rows = [];
        for ($i = 1; $i <= 30; $i++) {
            $type = $i % 5;

            if ($type === 0) {
                $start = $pkgNum + $i;
                $diff = ($pkgNum % 6) + 2;
                $stepInc = ($i % 3) + 1;
                $n1 = $start;
                $n2 = $n1 + $diff;
                $n3 = $n2 + $diff + $stepInc;
                $n4 = $n3 + $diff + 2 * $stepInc;
                $n5 = $n4 + $diff + 3 * $stepInc;
                $ansVal = $n5 + $diff + 4 * $stepInc;

                $opts = [$ansVal - 4, $ansVal - 2, $ansVal, $ansVal + 3, $ansVal + 6];
                $ansLetter = 'C';
                $qText = "Tentukan angka yang tepat untuk melengkapi deret berikut: {$n1}, {$n2}, {$n3}, {$n4}, {$n5}, ...";
                $exp = "Pola selisih bertingkat +{$stepInc} setiap suku: +{$diff}, +".($diff + $stepInc).', +'.($diff + 2 * $stepInc).', +'.($diff + 3 * $stepInc).', sehingga suku berikutnya = '.$n5.' + '.($diff + 4 * $stepInc)." = {$ansVal}.";
                $subTopic = 'Deret Angka';
            } elseif ($type === 1) {
                $harga = (($pkgNum + $i) * 10) * 1000;
                $diskon = (($i % 3) + 1) * 10;
                $bayar = (int) ($harga * (100 - $diskon) / 100);
                $opts = [
                    'Rp'.number_format($bayar - 10000, 0, ',', '.'),
                    'Rp'.number_format($bayar, 0, ',', '.'),
                    'Rp'.number_format($bayar + 5000, 0, ',', '.'),
                    'Rp'.number_format($bayar + 15000, 0, ',', '.'),
                    'Rp'.number_format($harga - $diskon * 100, 0, ',', '.'),
                ];
                $ansLetter = 'B';
                $qText = 'Sebuah modul persiapan CPNS seharga Rp'.number_format($harga, 0, ',', '.')." mendapat diskon {$diskon}%. Berapakah harga yang harus dibayar setelah diskon?";
                $exp = "Potongan = {$diskon}% × Rp".number_format($harga, 0, ',', '.').' = Rp'.number_format($harga - $bayar, 0, ',', '.').'. Harga bayar = Rp'.number_format($bayar, 0, ',', '.').'.';
                $subTopic = 'Aritmatika Sosial';
            } elseif ($type === 2) {
                $speed = (($pkgNum + $i) % 5 + 4) * 10;
                $hours = ($i % 4) + 2;
                $dist = $speed * $hours;
                $opts = [
                    ($dist - 20).' km',
                    ($dist - 10).' km',
                    $dist.' km',
                    ($dist + 15).' km',
                    ($dist + 30).' km',
                ];
                $ansLetter = 'C';
                $qText = "Seorang peserta menuju lokasi ujian CAT dengan kecepatan rata-rata {$speed} km/jam selama {$hours} jam tanpa berhenti. Berapa jarak yang ditempuh?";
                $exp = "Jarak = Kecepatan × Waktu = {$speed} km/jam × {$hours} jam = {$dist} km.";
                $subTopic = 'Perbandingan Kuantitatif';
            } elseif ($type === 3) {
                // Perbandingan berbalik nilai (pekerja & hari) yang selalu bulat akurat
                $pekerja1 = ($pkgNum % 4 + 2) * 3; // 6, 9, 12, 15
                $hari2 = ($i % 4) + 3; // 3..6
                $pekerja2 = $pekerja1 * 2;
                $hari1 = $hari2 * 2;
                $opts = [
                    ($hari2 - 1).' hari',
                    $hari2.' hari',
                    ($hari2 + 2).' hari',
                    ($hari2 + 4).' hari',
                    $hari1.' hari',
                ];
                $ansLetter = 'B';
                $qText = "Suatu pekerjaan arsip dapat diselesaikan oleh {$pekerja1} orang dalam {$hari1} hari. Jika dikerjakan oleh {$pekerja2} orang dengan kecepatan sama, berapa hari pekerjaan itu selesai?";
                $exp = "Perbandingan berbalik nilai: {$pekerja1} × {$hari1} = {$pekerja2} × H, sehingga H = {$hari2} hari.";
                $subTopic = 'Perbandingan Kuantitatif';
            } else {
                $item = $verbalBank[($i + $pkgNum) % count($verbalBank)];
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

    private function generateTkpQuestions(int $packageId, int $pkgNum, string $now): array
    {
        $bank = [
            [
                'sub_topic' => 'Profesionalisme & Integritas',
                'q' => 'Anda bertugas sebagai panitia pengadaan barang di instansi. Rekan dekat Anda yang memenangkan tender mendekati secara pribadi dan meminta spesifikasi teknis dikurangi sedikit agar mendapat untung lebih besar, dengan janji bagian tertentu untuk Anda. Sikap Anda adalah...',
                'ranked' => [
                    'Menolak tegas tawaran tersebut dan tetap menjalankan pengadaan sesuai spesifikasi serta aturan yang berlaku',
                    'Menyampaikan bahwa seluruh proses diawasi auditor dan menolak permintaan perubahan spesifikasi',
                    'Mengalihkan komunikasi kepada tim teknis agar Anda tidak berhadapan langsung dengannya',
                    'Menolak permintaan tersebut namun berpura-pura tidak tahu jika rekan Anda tetap berbuat curang',
                    'Mempertimbangkan tawaran tersebut mengingat hubungan pertemanan yang sudah lama terjalin',
                ],
                'exp' => 'Core Values ASN BerAKHLAK (Akuntabel & Loyal) menuntut penolakan tegas terhadap segala bentuk gratifikasi, suap, atau penurunan spesifikasi tanpa kompromi.',
            ],
            [
                'sub_topic' => 'Pelayanan Publik',
                'q' => 'Saat bertugas di loket pelayanan, seorang warga lansia kebingungan mengisi formulir pendaftaran daring sementara antrean di belakangnya mulai panjang. Sikap terbaik Anda adalah...',
                'ranked' => [
                    'Membantu mengarahkan pengisian dengan ramah dan sigap tanpa mengabaikan ketertiban antrean',
                    'Meminta rekan petugas lain membantu warga tersebut agar loket Anda tetap berjalan lancar',
                    'Menjelaskan langkah pengisian secara singkat lalu memintanya menyelesaikan di kursi tunggu',
                    'Memintanya meminta bantuan keluarga yang lebih muda sebelum mengantre kembali',
                    'Menyuruhnya keluar dari antrean karena belum melengkapi formulir',
                ],
                'exp' => 'Pelayanan Publik yang prima menggabungkan empati, keramahan, solusi cepat bagi kelompok rentan, dan efisiensi antrean.',
            ],
            [
                'sub_topic' => 'Jejaring Kerja',
                'q' => 'Anda ditugaskan berkolaborasi dengan tim dari divisi lain yang memiliki gaya kerja berbeda dan sempat terjadi miskomunikasi jadwal. Langkah yang paling tepat adalah...',
                'ranked' => [
                    'Menginisiasi rapat koordinasi singkat untuk menyamakan target, jadwal, dan pembagian peran secara tertulis',
                    'Menghubungi ketua tim divisi lain untuk menyampaikan kendala komunikasi secara terbuka dan konstruktif',
                    'Menyesuaikan jadwal kerja tim Anda agar tetap selaras sambil mencatat poin kesepakatan',
                    'Menunggu arahan atasan langsung sebelum mengambil tindakan lebih lanjut',
                    'Mengerjakan bagian tim Anda sendiri tanpa terlalu bergantung pada divisi tersebut',
                ],
                'exp' => 'Jejaring kerja menilai kemampuan membangun komunikasi kolaboratif lintas unit dan menyelesaikan hambatan secara proaktif.',
            ],
            [
                'sub_topic' => 'Sosial Budaya',
                'q' => 'Anda ditempatkan di daerah baru dengan adat istiadat yang sangat berbeda dari daerah asal Anda. Agar cepat beradaptasi dan bekerja optimal, Anda akan...',
                'ranked' => [
                    'Mempelajari budaya setempat, menghormati norma lokal, dan aktif berbaur dengan rekan serta warga',
                    'Bersikap sopan dan mengikuti kebiasaan rekan kerja di kantor saat berinteraksi',
                    'Menjalankan tugas sesuai aturan kantor sambil menjaga jarak aman agar tidak salah sikap',
                    'Hanya bergaul dengan rekan yang berasal dari daerah atau latar belakang yang sama',
                    'Mempertahankan kebiasaan lama dan meminta warga setempat memahami cara kerja Anda',
                ],
                'exp' => 'Aspek Sosial Budaya mengukur keterbukaan, toleransi, dan kemampuan beradaptasi di tengah masyarakat Indonesia yang majemuk.',
            ],
            [
                'sub_topic' => 'Teknologi Informasi & Komunikasi',
                'q' => 'Instansi Anda baru menerapkan aplikasi pelaporan kinerja berbasis web yang dirasa rumit oleh beberapa pegawai senior. Sebagai pegawai yang lebih paham teknologi, Anda...',
                'ranked' => [
                    'Membuat panduan ringkas bergambar dan meluangkan waktu mendampingi rekan yang kesulitan',
                    'Membantu mengoperasikan aplikasi jika ada rekan senior yang meminta bantuan langsung',
                    'Menyarankan mereka mengikuti pelatihan resmi yang dijadwalkan bagian kepegawaian',
                    'Fokus menyelesaikan laporan sendiri lebih dulu agar tidak terlambat tenggat waktu',
                    'Mengeluhkan sistem baru karena memperlambat pekerjaan pegawai senior',
                ],
                'exp' => 'Kompetensi TIK ASN mencakup kemampuan berbagi pengetahuan digital untuk mempercepat transformasi layanan di unit kerja.',
            ],
            [
                'sub_topic' => 'Anti Radikalisme',
                'q' => 'Di grup percakapan internal kantor, seorang rekan membagikan konten yang menyudutkan kelompok tertentu dan meragukan ideologi Pancasila. Tindakan Anda adalah...',
                'ranked' => [
                    'Mengingatkan secara bijak dan objektif untuk menjaga etika ASN, serta melaporkan ke admin/atasan bila terus berlanjut',
                    'Menyampaikan bahwa grup kerja sebaiknya hanya digunakan untuk koordinasi tugas dan menjaga persatuan',
                    'Menghubungi rekan tersebut secara pribadi untuk meluruskan informasi secara persuasif',
                    'Mengabaikan pesan tersebut dan tidak ikut menanggapi agar tidak memperpanjang polemik',
                    'Meneruskan pesan tersebut ke grup lain untuk menanyakan pendapat rekan lainnya',
                ],
                'exp' => 'ASN wajib menjaga netralitas, kesetiaan pada Pancasila, dan aktif mencegah penyebaran paham intoleran/radikal di lingkungan kerja.',
            ],
            [
                'sub_topic' => 'Profesionalisme & Integritas',
                'q' => 'Menjelang akhir jam kerja hari Jumat, atasan meminta revisi laporan penting yang harus diserahkan keesokan paginya untuk rapat pimpinan. Sikap Anda adalah...',
                'ranked' => [
                    'Menerima tugas dengan penuh tanggung jawab, memetakan bagian yang direvisi, dan menyelesaikannya tepat waktu',
                    'Menyanggupi revisi tersebut dan segera mengerjakannya meski harus lembur',
                    'Mengerjakan semampunya hari ini dan melanjutkan sisanya keesokan pagi sebelum rapat',
                    'Meminta rekan satu tim menggantikan karena Anda sudah memiliki agenda pribadi',
                    'Menolak secara halus karena permintaan diberikan mendekati jam pulang kantor',
                ],
                'exp' => 'Profesionalisme ditunjukkan oleh komitmen tinggi terhadap kualitas pekerjaan dan kesiapan menghadapi tuntutan tugas mendesak.',
            ],
        ];

        $rows = [];
        for ($i = 1; $i <= 30; $i++) {
            $item = $bank[($i * 3 + $pkgNum) % count($bank)];
            $shift = ($i + $pkgNum) % 5;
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
