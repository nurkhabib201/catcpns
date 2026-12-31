<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Berita Terkini', 'berita-terkini', 'Kabar terbaru seputar seleksi, pendidikan, dan dunia kerja.', '#db2777', 'ti-speakerphone'],
            ['Info CPNS', 'info-cpns', 'Panduan dan kabar seleksi CPNS. Selalu cek sumber resmi.', '#4f46e5', 'ti-clipboard-check'],
            ['Tips SKD', 'tips-skd', 'Strategi belajar dan mengerjakan SKD TWK, TIU, TKP.', '#7c3aed', 'ti-target-arrow'],
            ['Bedah TWK TIU TKP', 'bedah-twk-tiu-tkp', 'Bedah materi dan pola soal tiap subtes SKD.', '#2563eb', 'ti-books'],
            ['Karier ASN', 'karier-asn', 'Kehidupan, jenjang, dan pengembangan karier ASN.', '#0f766e', 'ti-briefcase'],
            ['Info Kampus', 'info-kampus', 'Kabar kampus, jurusan, dan kehidupan mahasiswa.', '#0891b2', 'ti-school'],
            ['Beasiswa & Pendidikan', 'beasiswa-pendidikan', 'Peluang beasiswa dan cara naik kelas lewat pendidikan.', '#d97706', 'ti-award'],
            ['Peluang Kerja', 'peluang-kerja', 'Lowongan, magang, dan persiapan masuk dunia kerja.', '#16a34a', 'ti-briefcase-2'],
            ['Teknologi & AI', 'teknologi-ai', 'Teknologi dan AI untuk belajar dan bekerja lebih cerdas.', '#9333ea', 'ti-sparkles'],
            ['Tips & Trik', 'tips-trik', 'Trik praktis belajar, produktivitas, dan keseharian.', '#ea580c', 'ti-bulb'],
            ['Motivasi', 'motivasi', 'Penyemangat untuk hari-hari yang terasa berat.', '#e11d48', 'ti-heart'],
            ['Kisah Inspiratif', 'kisah-inspiratif', 'Cerita perjuangan yang menghangatkan hati.', '#b45309', 'ti-flame'],
        ];

        $categoryIds = [];
        foreach ($categories as $i => [$name, $slug, $description, $color, $icon]) {
            $category = ArticleCategory::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $description,
                    'color' => $color,
                    'icon' => $icon,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]
            );
            $categoryIds[$slug] = $category->id;
        }

        $authorId = User::where('role', 'admin')->value('id');

        $allArticles = array_merge($this->articles(), require __DIR__.'/data/articles_extra.php');
        foreach (glob(__DIR__.'/data/articles_batch*.php') ?: [] as $batchFile) {
            $allArticles = array_merge($allArticles, require $batchFile);
        }

        // Acak deterministik agar kategori tercampur, lalu tanggal terbit
        // menyebar 1-2 artikel per hari seperti rutin upload.
        usort($allArticles, fn ($a, $b) => crc32($a['slug']) <=> crc32($b['slug']));
        $total = count($allArticles);

        foreach ($allArticles as $i => $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'category_id' => $categoryIds[$article['category']],
                    'author_id' => $authorId,
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'body' => $article['body'],
                    'cover_image' => file_exists(public_path('images/articles/'.$article['slug'].'.webp'))
                        ? 'images/articles/'.$article['slug'].'.webp'
                        : 'images/articles/kategori-'.$article['category'].'.webp',
                    'status' => 'published',
                    'is_featured' => $article['featured'] ?? false,
                    'published_at' => $this->publishedAt($i, $total),
                    'meta_title' => $article['title'],
                    'meta_description' => $article['excerpt'],
                ]
            );
        }
    }

    private function publishedAt(int $index, int $total): \Illuminate\Support\Carbon
    {
        $daysAgo = intdiv(max(0, $total - 1 - $index), 2);
        $date = now()->subDays($daysAgo)->setTime(6 + (($index * 7) % 14), ($index * 13) % 60, 0);

        return $date->isFuture() ? $date->subDay() : $date;
    }

    private function articles(): array
    {
        return [
            [
                'category' => 'tips-skd',
                'featured' => true,
                'title' => 'Strategi 30 Hari Menuju SKD: Pelan tapi Nempel',
                'slug' => 'strategi-30-hari-menuju-skd',
                'excerpt' => 'Bukan belajar maraton semalam, tapi ritme kecil yang konsisten. Ini peta 30 hari yang realistis buat kamu yang juga kerja atau kuliah.',
                'body' => <<<'TXT'
Banyak pejuang CPNS tumbang bukan karena kurang pintar, tapi karena belajarnya meledak di awal lalu padam. Padahal SKD itu lomba konsistensi: materi TWK, TIU, dan TKP sama-sama butuh paparan berulang supaya nempel.

## Minggu 1: Kenali Medan
Mulai dengan satu simulasi penuh untuk tahu posisi awalmu. Catat subtes dan topik yang paling lemah, lalu jadikan itu prioritas. Jangan langsung menghafal semua materi; cukup petakan dulu.

## Minggu 2–3: Latihan Terarah
Bagi hari menjadi blok kecil, misalnya 45 menit belajar dan 10 menit istirahat. Selingi latihan per topik dengan pembahasan. Setiap salah, tulis alasannya: tidak tahu konsep, kurang teliti, atau kehabisan waktu.

- TWK: pahami konsep Pancasila, UUD 1945, dan sejarah, bukan sekadar hafalan tanggal.
- TIU: latih pola deret, silogisme, dan aritmetika dasar sampai refleks.
- TKP: biasakan memilih jawaban paling melayani, jujur, dan profesional.

## Minggu 4: Simulasi dan Jaga Stamina
Naikkan frekuensi simulasi ber-timer, lalu evaluasi skornya. Di tiga hari terakhir, kurangi beban, cukup ulangi catatan kesalahan dan jaga tidur. Otak yang segar sering mengalahkan otak yang begadang.

Ingat, targetmu bukan sempurna. Targetmu adalah **lebih baik dari kemarin**, sedikit demi sedikit, sampai hari ujian tiba.
TXT,
            ],
            [
                'category' => 'info-cpns',
                'title' => 'Baru Mau Daftar CPNS? Kenali Dulu Tahapannya',
                'slug' => 'kenali-tahapan-seleksi-cpns',
                'excerpt' => 'Dari pengumuman lowongan sampai pengisian DRH, ini gambaran tahapan seleksi CPNS supaya kamu tidak kaget di tengah jalan.',
                'body' => <<<'TXT'
Seleksi CPNS bukan cuma soal ujian. Ada rangkaian tahapan yang harus dilewati satu per satu, dan banyak peserta gugur di tahap administrasi karena dokumen tidak rapi.

## Tahapan Umumnya
- Pengumuman lowongan oleh instansi.
- Pendaftaran dan unggah dokumen secara daring.
- Seleksi administrasi dan masa sanggah.
- Seleksi Kompetensi Dasar (SKD) dengan CAT: TWK, TIU, TKP.
- Seleksi Kompetensi Bidang (SKB) sesuai formasi.
- Pengumuman akhir, masa sanggah, lalu pengisian Daftar Riwayat Hidup (DRH).

## Yang Sering Jadi Masalah
Dokumen buram, nama berkas tidak sesuai ketentuan, ijazah dan transkrip tidak terbaca, sampai memilih formasi yang kualifikasinya tidak cocok. Semua itu bisa dicegah dengan membaca pengumuman instansi pelan-pelan dan menyiapkan berkas jauh-jauh hari.

**Catatan penting:** jadwal dan ketentuan tiap periode bisa berubah. Artikel ini hanya gambaran umum, bukan pengumuman resmi. Selalu cek informasi terbaru di portal resmi SSCASN BKN di sscasn.bkn.go.id dan pengumuman instansi yang kamu tuju.

Sambil menunggu, gunakan waktu untuk latihan SKD. Persiapan yang dimulai lebih awal hampir selalu terasa lebih ringan.
TXT,
            ],
            [
                'category' => 'karier-asn',
                'title' => 'Jadi ASN Itu Ngapain Saja? Gambaran Jujur Buat Pemula',
                'slug' => 'jadi-asn-itu-ngapain-saja',
                'excerpt' => 'Di balik seragam dan gaji tetap, ada kerja pelayanan publik yang nyata. Ini gambaran keseharian dan jenjang karier ASN.',
                'body' => <<<'TXT'
Banyak orang membayangkan ASN hanya duduk di balik meja. Kenyataannya jauh lebih beragam: ada guru, tenaga kesehatan, analis kebijakan, petugas lapangan, pranata komputer, sampai penyuluh yang keliling desa.

## Keseharian yang Beragam
Pekerjaan ASN bergantung pada jabatan dan instansinya. Ada yang melayani masyarakat langsung, ada yang mengelola data dan anggaran, ada pula yang merancang program. Benang merahnya satu: **pelayanan publik** dan akuntabilitas.

## Jenjang dan Pengembangan
ASN punya jalur pengembangan kompetensi, pelatihan, dan kesempatan melanjutkan pendidikan. Nilai-nilai BerAKHLAK menjadi pegangan: berorientasi pelayanan, akuntabel, kompeten, harmonis, loyal, adaptif, dan kolaboratif.

## Sisi yang Perlu Dipikirkan
Penempatan bisa jauh dari kampung halaman, aturan disiplinnya ketat, dan perubahan kebijakan bisa mengubah ritme kerja. Karena itu, motivasi jadi ASN sebaiknya bukan hanya soal aman secara finansial, tapi juga siap melayani.

Kalau kamu memang terpanggil, persiapan SKD yang serius adalah langkah pertamamu. Sisanya adalah perjalanan panjang yang layak diperjuangkan.
TXT,
            ],
            [
                'category' => 'teknologi-ai',
                'title' => 'Belajar Pakai AI: Teman Diskusi, Bukan Joki Tugas',
                'slug' => 'belajar-pakai-ai-dengan-bijak',
                'excerpt' => 'AI bisa jadi tutor sabar yang siap 24 jam, asal kamu tahu cara bertanya dan tetap memeriksa jawabannya.',
                'body' => <<<'TXT'
Kecerdasan buatan mengubah cara kita belajar. Materi yang dulu terasa rumit sekarang bisa dijelaskan dengan bahasa sederhana, lengkap dengan contoh. Tapi AI juga bisa keliru, jadi kuncinya ada di cara kita memakainya.

## Cara Memakai yang Sehat
- Minta penjelasan bertahap: "Jelaskan silogisme seperti ke anak SMA, lalu beri contoh."
- Minta dibuatkan soal latihan, kerjakan sendiri dulu, baru minta pembahasannya.
- Minta ringkasan dari catatanmu sendiri, bukan menyalin mentah-mentah jawaban AI.
- Selalu periksa fakta penting ke sumber resmi atau buku.

## Batas yang Perlu Dijaga
Jangan memasukkan data pribadi sensitif ke layanan AI. Jangan memakai AI untuk mengerjakan ujian atau tugas yang seharusnya hasil pikiranmu sendiri; itu merugikan proses belajarmu dan bisa melanggar aturan.

Dipakai dengan benar, AI adalah **teman diskusi** yang mempercepat pemahaman. Keputusan dan usaha tetap milikmu, dan justru di situlah nilai belajarmu tumbuh.
TXT,
            ],
            [
                'category' => 'beasiswa-pendidikan',
                'title' => 'Beasiswa Bukan Cuma Buat yang IPK-nya Sempurna',
                'slug' => 'beasiswa-bukan-cuma-buat-ipk-sempurna',
                'excerpt' => 'Banyak beasiswa menilai motivasi, kontribusi, dan rencana masa depan. Ini cara menyiapkan diri dari sekarang.',
                'body' => <<<'TXT'
Banyak anak muda mundur sebelum mencoba beasiswa karena merasa IPK-nya biasa saja. Padahal pemberi beasiswa beragam: ada yang menekankan prestasi akademik, ada yang melihat kepemimpinan, pengabdian, atau latar belakang ekonomi.

## Siapkan Portofolio Kecilmu
- Catat kegiatan organisasi, relawan, lomba, dan karya yang pernah kamu buat.
- Latih menulis esai motivasi: masalah apa yang kamu pedulikan dan rencana nyatamu.
- Jaga nilai tetap stabil dan bangun relasi baik dengan dosen atau guru untuk rekomendasi.
- Latih bahasa Inggris sedikit demi sedikit, karena banyak program mensyaratkannya.

## Hindari Jebakan
Beasiswa resmi tidak memungut biaya pendaftaran lewat transfer ke rekening pribadi. Waspada pengumuman palsu di media sosial; selalu periksa situs resmi penyelenggara.

Beasiswa pada dasarnya adalah investasi pada orang yang punya arah. Kalau kamu punya tujuan jelas dan mau berusaha, peluangmu jauh lebih besar dari yang kamu kira.
TXT,
            ],
            [
                'category' => 'motivasi',
                'title' => 'Gagal Sekali Bukan Berarti Selesai: Surat Buat Kamu yang Lagi Lelah',
                'slug' => 'gagal-sekali-bukan-berarti-selesai',
                'excerpt' => 'Nilai belum lolos, lamaran belum dibalas, teman sudah duluan. Tarik napas. Perjalananmu belum selesai.',
                'body' => <<<'TXT'
Ada hari-hari ketika membuka media sosial terasa menyakitkan. Teman mengumumkan kelulusan, yang lain pamer pekerjaan baru, sementara kamu masih berjuang di titik yang sama. Perasaan tertinggal itu manusiawi.

## Berhenti Membandingkan Bab yang Berbeda
Kamu tidak tahu berapa kali orang lain gagal sebelum berhasil, karena yang dipamerkan biasanya hanya hasil akhirnya. Hidup bukan lomba lari dengan garis start yang sama.

## Langkah Kecil Hari Ini
- Istirahat yang cukup, lalu evaluasi satu hal yang bisa diperbaiki.
- Kerjakan satu paket latihan, bukan memikirkan seratus paket sekaligus.
- Cerita ke orang yang kamu percaya; beban terasa lebih ringan saat dibagi.

Gagal memberi data, bukan vonis. Selama kamu masih mau belajar dari hasilnya, kamu sedang bergerak. Pelan tidak apa-apa, yang penting **tidak berhenti**.
TXT,
            ],
            [
                'category' => 'tips-trik',
                'title' => 'Manajemen Waktu Buat yang Kerja Sambil Belajar',
                'slug' => 'manajemen-waktu-kerja-sambil-belajar',
                'excerpt' => 'Waktu luangmu sempit, tapi cukup kalau dipakai dengan sadar. Ini cara mencuri waktu belajar tanpa mengorbankan kesehatan.',
                'body' => <<<'TXT'
Belajar sambil bekerja itu berat. Pulang sudah lelah, akhir pekan ingin istirahat. Kuncinya bukan menambah jam secara brutal, melainkan memakai waktu yang ada dengan sengaja.

## Temukan Celah Waktumu
Perjalanan pulang, jam makan siang, atau 30 menit sebelum tidur bisa jadi sesi belajar mini. Satu topik kecil per sesi lebih baik daripada menunggu waktu luang besar yang tidak pernah datang.

## Aturan Sederhana
- Tentukan target mingguan yang realistis, bukan harian yang menyiksa.
- Siapkan materi malam sebelumnya supaya tidak buang waktu memilih.
- Gunakan teknik fokus singkat: 25 menit belajar, 5 menit jeda.
- Satu hari dalam seminggu bebas belajar untuk memulihkan tenaga.

Produktivitas bukan soal sibuk terus, tapi soal **konsisten pada hal yang penting**. Dengan ritme yang manusiawi, kamu bisa bertahan jauh lebih lama.
TXT,
            ],
            [
                'category' => 'peluang-kerja',
                'title' => 'Wawancara Kerja Pertama: Tenang, Kamu Bisa Menyiapkannya',
                'slug' => 'wawancara-kerja-pertama',
                'excerpt' => 'Deg-degan itu wajar. Dengan persiapan sederhana, wawancara pertama bisa jadi pengalaman yang menguatkan, bukan menakutkan.',
                'body' => <<<'TXT'
Wawancara kerja pertama hampir selalu menegangkan. Kabar baiknya, sebagian besar pertanyaan bisa disiapkan jawabannya, dan pewawancara sebenarnya hanya ingin mengenalmu lebih dekat.

## Persiapan Dasar
- Pelajari profil perusahaan dan posisi yang kamu lamar.
- Siapkan cerita singkat tentang dirimu: latar belakang, keahlian, dan alasan melamar.
- Latih menjawab dengan contoh nyata, bukan sekadar klaim.
- Siapkan pertanyaan balik yang sopan tentang tim dan pekerjaannya.

## Saat Hari H
Datang lebih awal, berpakaian rapi, dan sapa dengan ramah. Dengarkan pertanyaan sampai selesai sebelum menjawab. Kalau tidak tahu, jujur saja dan tunjukkan kemauan belajar; itu jauh lebih baik daripada mengarang.

Ingat, wawancara adalah percakapan dua arah. Kamu juga sedang menilai apakah tempat itu cocok untukmu. Tarik napas, tersenyum, dan tunjukkan versi terbaik dirimu yang apa adanya.
TXT,
            ],
        ];
    }
}
