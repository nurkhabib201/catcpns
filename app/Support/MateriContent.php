<?php

namespace App\Support;

/**
 * Konten materi belajar publik CATCPNS.
 *
 * Cara menambah materi baru:
 * - Tambah kategori baru sebagai elemen array di all() (kunci = slug URL),
 *   lalu daftarkan route + method controller-nya.
 * - Tambah bab cukup dengan menambah elemen di 'bab' kategori terkait.
 * Bab TWK/TIU/TKP disimpan di app/Support/Materi/{Twk,Tiu,Tkp}Materi.php.
 * Setiap bab: judul, slug (anchor), isi (paragraf), subbab, tabel ringkasan,
 * gambar (public/images/materi/), poin_penting, jebakan ujian,
 * contoh_soal_list (soal, opsi, kunci huruf A-E, pembahasan), tips.
 *
 * Seluruh penjelasan ditulis ulang dengan bahasa sendiri untuk belajar,
 * bukan salinan dari buku/PDF rujukan mana pun.
 */
class MateriContent
{
    public static function all(): array
    {
        return [
            'twk' => [
                'slug' => 'twk',
                'judul' => 'Materi TWK',
                'singkat' => 'TWK',
                'ikon' => 'ti-flag',
                'warna' => '#dc2626',
                'deskripsi' => 'Tes Wawasan Kebangsaan: Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika, tata negara, demokrasi, sejarah, bela negara, dan bahasa Indonesia.',
                'meta_description' => 'Materi TWK SKD CPNS lengkap: Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika, lembaga negara, demokrasi, sejarah, bela negara, bahasa Indonesia, plus contoh soal dan pembahasan.',
                'bab' => \App\Support\Materi\TwkMateri::bab(),
            ],
            'tiu' => [
                'slug' => 'tiu',
                'judul' => 'Materi TIU',
                'singkat' => 'TIU',
                'ikon' => 'ti-calculator',
                'warna' => '#2563eb',
                'deskripsi' => 'Tes Intelegensia Umum: verbal, numerik, dan logika. Kuncinya kecepatan dan ketepatan, bukan hafalan rumus yang rumit.',
                'meta_description' => 'Materi TIU SKD CPNS lengkap: sinonim antonim, analogi kata, aritmetika, perbandingan, statistika, jarak waktu kecepatan, himpunan, barisan deret, logika, dan figural, plus contoh soal pembahasan.',
                'bab' => \App\Support\Materi\TiuMateri::bab(),
            ],
            'tkp' => [
                'slug' => 'tkp',
                'judul' => 'Materi TKP',
                'singkat' => 'TKP',
                'ikon' => 'ti-user-heart',
                'warna' => '#db2777',
                'deskripsi' => 'Tes Karakteristik Pribadi: tidak ada jawaban salah, yang ada skor 1 sampai 5. Pelajari enam aspeknya dan cara memilih respons terbaik sebagai calon ASN.',
                'meta_description' => 'Materi TKP SKD CPNS lengkap: pelayanan publik, jejaring kerja, sosial budaya, teknologi informasi, profesionalisme, anti radikalisme, integritas, strategi skor 5, dan contoh soal pembahasan.',
                'bab' => \App\Support\Materi\TkpMateri::bab(),
            ],
            'kedinasan' => [
                'slug' => 'kedinasan',
                'judul' => 'Materi Kedinasan',
                'singkat' => 'Kedinasan',
                'ikon' => 'ti-school',
                'warna' => '#0f766e',
                'deskripsi' => 'Persiapan sekolah kedinasan: SKD-nya sama dengan CPNS, ditambah seleksi lanjutan khas tiap sekolah. Mulai dari materi TWK, TIU, dan TKP yang sama.',
                'meta_description' => 'Materi persiapan sekolah kedinasan: komposisi SKD TWK TIU TKP, contoh sekolah kedinasan, tahapan seleksi, dan strategi belajar, plus contoh soal.',
                'bab' => [
                    [
                        'judul' => 'SKD Kedinasan: Komposisinya Sama dengan CPNS',
                        'slug' => 'skd-kedinasan',
                        'isi' => [
                            'Kabar baiknya, seleksi kompetensi dasar (SKD) sekolah kedinasan menggunakan komposisi yang sama dengan SKD CPNS: 110 soal yang terdiri atas 30 soal TWK, 35 soal TIU, dan 45 soal TKP, dikerjakan dengan sistem CAT dalam waktu terbatas. Artinya, seluruh materi TWK, TIU, dan TKP di CATCPNS juga berlaku penuh untuk persiapan kedinasan.',
                            'Perbedaannya terletak pada nilai ambang batas dan seleksi lanjutannya, yang ditetapkan masing-masing instansi dan bisa berubah setiap tahun. Karena peminat sekolah kedinasan sangat banyak sementara kuotanya terbatas, persaingan biasanya ketat dan nilai SKD yang aman adalah nilai yang jauh di atas ambang batas, bukan sekadar lulus.',
                            'Strategi belajarnya sama: kuasai materi per bab, latih kecepatan dengan paket soal ber-timer, lalu evaluasi bagian yang paling sering salah. Setelah SKD, barulah siapkan seleksi lanjutan sesuai sekolah tujuan, misalnya tes kesehatan, kesamaptaan, psikotes, atau wawancara.',
                        ],
                        'poin_penting' => [
                            'SKD kedinasan = 110 soal: TWK 30, TIU 35, TKP 45, sistem CAT.',
                            'Materi sama persis dengan SKD CPNS.',
                            'Ambang batas dan seleksi lanjutan berbeda tiap instansi dan tahun.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Komposisi soal SKD sekolah kedinasan yang benar adalah …',
                            'opsi' => ['TWK 35, TIU 30, TKP 45', 'TWK 30, TIU 35, TKP 45', 'TWK 30, TIU 30, TKP 50', 'TWK 45, TIU 35, TKP 30', 'TWK 25, TIU 35, TKP 50'],
                            'kunci' => 'B',
                            'pembahasan' => 'SKD terdiri atas 110 soal: 30 TWK, 35 TIU, dan 45 TKP, sama untuk CPNS maupun sekolah kedinasan.',
                        ],
                        'tips' => 'Jangan menunggu pengumuman resmi untuk mulai belajar. Materi SKD tidak berubah; yang berubah hanya jadwal dan ambang batas.',
                    ],
                    [
                        'judul' => 'Contoh Sekolah Kedinasan dan Bidangnya',
                        'slug' => 'contoh-sekolah-kedinasan',
                        'isi' => [
                            'Sekolah kedinasan adalah perguruan tinggi yang diselenggarakan kementerian atau lembaga, dan lulusannya umumnya diangkat menjadi ASN sesuai ikatan dinas atau ketentuan instansi. Contoh yang dikenal luas antara lain PKN STAN (keuangan negara), IPDN (pemerintahan dalam negeri), STIS (statistika), STMKG (meteorologi, klimatologi, dan geofisika), serta sekolah-sekolah di bawah Kementerian Perhubungan untuk bidang transportasi darat, laut, dan udara.',
                            'Ada pula sekolah kedinasan di bidang intelijen, persandian, pemasyarakatan, dan imigrasi, misalnya STIN, Poltek SSN, Poltekip, dan Poltekim. Setiap sekolah memiliki syarat usia, tinggi badan, kesehatan, dan jurusan sekolah yang berbeda, jadi selalu periksa pengumuman resmi instansi pada tahun pendaftaran.',
                            'Memilih sekolah kedinasan sebaiknya berdasarkan minat bidang dan kesiapan mengikuti kehidupan asrama serta ikatan dinasnya, bukan sekadar ikut-ikutan. Sebagian besar menerapkan disiplin semi-militer atau asrama penuh, dan lulusan wajib mengabdi sesuai ketentuan.',
                        ],
                        'poin_penting' => [
                            'Contoh: PKN STAN, IPDN, STIS, STMKG, sekolah Kemenhub, STIN, Poltek SSN, Poltekip, Poltekim.',
                            'Syarat usia, fisik, dan jurusan berbeda tiap sekolah.',
                            'Ada ikatan dinas dan kehidupan asrama yang disiplin.',
                        ],
                        'contoh_soal' => null,
                        'tips' => 'Tentukan satu sekolah tujuan utama sejak awal agar persiapan seleksi lanjutannya terarah, tetapi fondasi SKD-nya tetap sama.',
                    ],
                    [
                        'judul' => 'Tahapan Seleksi Setelah SKD',
                        'slug' => 'tahapan-seleksi-kedinasan',
                        'isi' => [
                            'Setelah lulus SKD, peserta mengikuti seleksi lanjutan yang berbeda-beda tiap sekolah. Tahapan yang umum meliputi tes kesehatan, tes kesamaptaan atau kebugaran jasmani (lari, push up, sit up, dan sejenisnya), psikotes, wawancara, serta tes kemampuan akademik atau bahasa Inggris pada sekolah tertentu.',
                            'Karena tahapan fisik dan kesehatan tidak bisa disiapkan dalam semalam, mulailah menjaga kebugaran sejak jauh hari: olahraga teratur, tidur cukup, dan periksa kesehatan dasar seperti mata, gigi, dan tekanan darah. Banyak peserta gugur bukan karena nilai SKD, melainkan karena kesehatan atau kebugaran yang diabaikan.',
                            'Pantau pengumuman resmi di portal SSCASN Dikdin dan situs instansi tujuan. Waspadai calo dan pihak yang menjanjikan kelulusan dengan imbalan uang; seleksi kedinasan resmi tidak memungut biaya di luar ketentuan dan tidak bisa dititipkan.',
                        ],
                        'poin_penting' => [
                            'Seleksi lanjutan: kesehatan, kesamaptaan, psikotes, wawancara, dan tes khusus.',
                            'Siapkan fisik dan kesehatan sejak jauh hari.',
                            'Info resmi hanya dari SSCASN Dikdin dan situs instansi; waspada calo.',
                        ],
                        'contoh_soal' => null,
                        'tips' => 'Latihan SKD dan latihan fisik berjalan beriringan. Jadwalkan keduanya, jangan menunggu hasil SKD.',
                    ],
                    [
                        'judul' => 'Strategi Belajar Kedinasan di CATCPNS',
                        'slug' => 'strategi-belajar-kedinasan',
                        'isi' => [
                            'Mulailah dari materi: baca bab TWK, TIU, dan TKP secara bergantian, lalu kerjakan paket soal per kategori untuk mengukur pemahaman. Setelah cukup stabil, naik ke paket gabungan 110 soal dengan timer agar terbiasa dengan tekanan waktu CAT yang sebenarnya.',
                            'Catat pola kesalahanmu. Bila TIU numerik yang lemah, perbanyak latihan hitung cepat; bila TKP yang rendah, baca ulang strategi skor 5 dan latih konsistensi memilih opsi. Evaluasi mingguan jauh lebih efektif daripada belajar maraton tanpa arah.',
                            'Masuk atau daftar gratis di CATCPNS untuk mengerjakan tryout kedinasan dengan paket gabungan 110 soal, melihat riwayat dan peringkat, serta memantau perkembangan nilai dari waktu ke waktu.',
                        ],
                        'poin_penting' => [
                            'Urutan: materi, paket per kategori, lalu tryout gabungan 110 soal.',
                            'Evaluasi pola kesalahan setiap minggu.',
                            'Gunakan riwayat dan peringkat untuk memantau perkembangan.',
                        ],
                        'contoh_soal' => null,
                        'tips' => 'Targetkan nilai tryout konsisten di atas ambang batas tahun sebelumnya, bukan hanya sekali mencapai.',
                    ],
                ],
            ],
            'lainnya' => [
                'slug' => 'lainnya',
                'judul' => 'Materi Lainnya',
                'singkat' => 'Lainnya',
                'ikon' => 'ti-books',
                'warna' => '#9333ea',
                'deskripsi' => 'Materi pendukung lain di luar TWK, TIU, dan TKP sedang disiapkan. Sambil menunggu, manfaatkan artikel dan paket soal yang sudah tersedia.',
                'meta_description' => 'Materi pendukung seleksi ASN lainnya di CATCPNS: persiapan SKB, wawancara, psikotes, dan materi tambahan yang segera hadir.',
                'bab' => [
                    [
                        'judul' => 'Segera Hadir: Materi Pendukung Seleksi',
                        'slug' => 'segera-hadir',
                        'isi' => [
                            'Selain TWK, TIU, TKP, dan kedinasan, CATCPNS sedang menyiapkan materi pendukung lain agar persiapanmu makin lengkap. Materi yang direncanakan antara lain gambaran seleksi kompetensi bidang (SKB), persiapan wawancara, pengenalan psikotes, serta tips administrasi dan pemberkasan.',
                            'Materi-materi ini akan ditambahkan bertahap ke halaman ini. Setiap materi baru akan mengikuti pola yang sama: penjelasan ringkas berbahasa sendiri, poin penting, dan contoh atau panduan praktis yang bisa langsung dipraktikkan.',
                            'Sambil menunggu, jangan berhenti belajar. Fondasi terpenting tetap SKD: kuasai materi TWK, TIU, dan TKP, lalu uji kemampuanmu lewat paket soal dan tryout gabungan.',
                        ],
                        'poin_penting' => [
                            'Direncanakan: SKB, wawancara, psikotes, dan tips pemberkasan.',
                            'Ditambahkan bertahap di halaman ini.',
                            'Fondasi utama tetap materi dan latihan SKD.',
                        ],
                        'contoh_soal' => null,
                        'tips' => 'Bookmark halaman ini dan cek berkala; materi baru akan muncul di sini.',
                    ],
                    [
                        'judul' => 'Sambil Menunggu: Baca Artikel CATCPNS',
                        'slug' => 'baca-artikel',
                        'isi' => [
                            'Halaman artikel CATCPNS berisi info seleksi, tips belajar SKD, karier ASN, beasiswa, teknologi, dan motivasi yang diperbarui berkala. Artikel-artikel ini cocok dibaca di sela latihan untuk menambah wawasan dan menjaga semangat.',
                            'Gunakan kategori artikel untuk menemukan topik yang kamu butuhkan, misalnya tips SKD untuk strategi belajar atau info CPNS untuk perkembangan jadwal seleksi. Tautan menuju halaman artikel tersedia di bawah halaman ini dan pada menu utama.',
                        ],
                        'poin_penting' => [
                            'Artikel: info seleksi, tips SKD, karier ASN, beasiswa, motivasi.',
                            'Gunakan kategori untuk mencari topik yang dibutuhkan.',
                        ],
                        'contoh_soal' => null,
                        'tips' => 'Selang-seling antara latihan soal dan membaca artikel agar belajar tidak jenuh.',
                    ],
                ],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    /** Daftar kategori untuk menu dan halaman indeks materi. */
    public static function categories(): array
    {
        return array_map(fn (array $materi) => [
            'slug' => $materi['slug'],
            'judul' => $materi['judul'],
            'singkat' => $materi['singkat'],
            'ikon' => $materi['ikon'],
            'warna' => $materi['warna'],
            'deskripsi' => $materi['deskripsi'],
            'jumlah_bab' => count($materi['bab']),
        ], self::all());
    }
}
