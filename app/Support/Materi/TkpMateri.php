<?php

namespace App\Support\Materi;

/**
 * Materi Tes Karakteristik Pribadi (TKP) SKD CPNS.
 *
 * Setiap bab: judul, slug, isi (paragraf), subbab, tabel, gambar,
 * poin_penting, jebakan, contoh_soal_list (minimal dua soal, kunci adalah
 * opsi berskor 5), dan tips.
 *
 * Seluruh penjelasan dan contoh soal ditulis dengan bahasa sendiri untuk
 * keperluan belajar.
 */
class TkpMateri
{
    public static function bab(): array
    {
        return [
            [
                'judul' => 'Gambaran Umum TKP: 45 Soal, Skor 1 sampai 5, dan Enam Aspek',
                'slug' => 'gambaran-umum-tkp',
                'isi' => [
                    'Tes Karakteristik Pribadi atau TKP adalah bagian Seleksi Kompetensi Dasar yang menilai kecenderungan perilaku peserta saat menghadapi situasi kerja dan kehidupan bermasyarakat. Berbeda dengan TWK dan TIU yang mencari satu jawaban benar, TKP menyajikan sebuah situasi lalu lima pilihan tindakan. Kelima pilihan itu semuanya diberi skor, dari yang paling rendah 1 sampai yang paling tinggi 5. Tidak ada jawaban yang dianggap salah mutlak dan tidak ada pengurangan nilai. Namun, soal yang dikosongkan atau tidak dijawab bernilai 0, lebih rendah daripada opsi terendah sekalipun. Perbedaan skor antaropsi inilah yang menentukan apakah nilai akhir peserta cukup tinggi atau justru tertinggal.',
                    'Jumlah soal TKP adalah 45 soal, sehingga skor maksimalnya 225 apabila semua jawaban bernilai 5. Nilai ambang batas atau passing grade TKP adalah 166. Angka ini penting dipahami sejak awal: peserta yang menjawab semua soal dengan opsi berskor 4 hanya memperoleh 180, memang lolos ambang batas tetapi belum tentu aman untuk bersaing menuju peringkat SKB. Sebaliknya, peserta yang terlalu sering memilih opsi berskor 3 akan mengumpulkan sekitar 135 dan gugur, meskipun ia merasa tidak pernah memilih jawaban yang buruk. TKP bukan tes yang bisa dianggap enteng hanya karena tidak ada jawaban salah.',
                    'Enam aspek yang dinilai adalah pelayanan publik, jejaring kerja, sosial budaya, adaptasi teknologi informasi dan komunikasi, profesionalisme, serta anti radikalisme. Keenamnya menggambarkan profil aparatur sipil negara yang diharapkan: melayani masyarakat dengan baik, mampu bekerja sama, menghargai keberagaman, cakap memanfaatkan teknologi, bekerja secara profesional, dan menolak paham yang mengancam persatuan. Soal-soal TKP biasanya tidak menyebut nama aspeknya secara terang-terangan, sehingga peserta harus mengenali sendiri aspek apa yang sedang diuji dari situasi yang diceritakan.',
                    'Cara membaca soal TKP yang efektif adalah membayangkan diri sebagai ASN yang sedang bertugas, bukan sebagai pribadi yang bebas mengikuti selera. Pilihan berskor 5 hampir selalu merupakan tindakan yang paling bermanfaat bagi masyarakat atau organisasi, dilakukan secara aktif dan tuntas, tetap sesuai aturan, serta tidak merugikan pihak lain. Pilihan yang hanya baik untuk diri sendiri, yang menunda masalah, yang melempar tanggung jawab kepada orang lain, atau yang melanggar aturan demi niat baik biasanya berada di skor yang lebih rendah.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Sistem Skor 1 sampai 5 dan Arti Passing Grade 166',
                        'isi' => [
                            'Setiap soal TKP memiliki lima opsi dengan bobot berjenjang. Opsi berskor 5 adalah tindakan paling ideal menurut indikator aspek yang diuji. Opsi berskor 4 biasanya juga baik, tetapi kurang lengkap, kurang aktif, atau manfaatnya lebih sempit. Opsi berskor 3 umumnya netral atau pasif, misalnya menunggu, membiarkan, atau melakukan sesuatu hanya sebagian. Opsi berskor 2 cenderung menghindar atau mementingkan diri, sedangkan opsi berskor 1 adalah tindakan yang paling bertentangan dengan nilai yang dinilai, misalnya menolak melayani, bersikap diskriminatif, atau membiarkan pelanggaran terjadi.',
                            'Passing grade 166 dari skor maksimal 225 berarti rata-rata jawaban peserta harus berada di kisaran 3,7 per soal. Dengan kata lain, peserta tidak boleh terlalu sering berhenti di opsi yang sekadar lumayan. Strategi yang sehat adalah membidik skor 5 pada sebanyak mungkin soal, menerima skor 4 pada soal yang benar-benar membingungkan, dan menghindari skor 1 sampai 3 sejauh mungkin. Karena tidak ada pengurangan nilai, tidak ada alasan untuk mengosongkan jawaban; soal yang kosong pasti tidak memberi poin, sedangkan tebakan yang masuk akal selalu berpeluang memberi poin.',
                        ],
                    ],
                    [
                        'judul' => 'Enam Aspek yang Dinilai',
                        'isi' => [
                            'Aspek pelayanan publik menilai kemauan dan kemampuan melayani masyarakat secara ramah, adil, cepat, dan sesuai prosedur. Aspek jejaring kerja menilai kemampuan membangun kerja sama, berkomunikasi, dan menjaga hubungan baik dengan rekan, atasan, bawahan, maupun mitra dari luar organisasi. Aspek sosial budaya menilai toleransi, empati, dan kemampuan beradaptasi di tengah keberagaman suku, agama, budaya, dan pandangan.',
                            'Aspek adaptasi teknologi informasi dan komunikasi, yang biasa disingkat adaptasi TIK, menilai kemampuan menyesuaikan diri dengan perkembangan teknologi serta kecakapan memanfaatkan perangkat dan aplikasi digital untuk bekerja, termasuk kehati-hatian memeriksa kebenaran informasi. Aspek profesionalisme menilai disiplin, tanggung jawab, integritas dalam bekerja, dan kesediaan mengutamakan tugas di atas kepentingan pribadi. Aspek anti radikalisme menilai penolakan terhadap paham dan tindakan kekerasan yang mengancam persatuan, serta kesediaan menjaga kerukunan dan menyebarkan informasi yang benar dan menenangkan.',
                        ],
                    ],
                    [
                        'judul' => 'Cara Mengenali Aspek dari Bunyi Soal',
                        'isi' => [
                            'Kata kunci dalam soal biasanya memberi petunjuk aspek yang diuji. Jika soal bercerita tentang warga yang datang mengurus layanan, antrean yang panjang, atau keluhan masyarakat, aspeknya hampir pasti pelayanan publik. Jika soal bercerita tentang konflik antarrekan, kerja tim, atau hubungan dengan atasan, aspeknya jejaring kerja. Jika soal menyinggung perbedaan agama, adat, bahasa, atau kebiasaan daerah lain, aspeknya sosial budaya.',
                            'Soal tentang aplikasi baru, sistem yang eror, data digital, atau berita yang beredar di grup percakapan mengarah ke adaptasi TIK. Soal tentang tenggat pekerjaan, godaan meninggalkan tugas, atau benturan antara urusan pribadi dan pekerjaan mengarah ke profesionalisme. Soal tentang ajakan kekerasan, ujaran kebencian, atau paham yang memecah belah mengarah ke anti radikalisme. Mengenali aspek sejak awal membantu peserta mengingat indikator perilaku yang dicari, sehingga pilihan terbaik lebih mudah ditemukan.',
                        ],
                    ],
                    [
                        'judul' => 'Prinsip Umum Memilih Opsi Terbaik',
                        'isi' => [
                            'Ada beberapa prinsip yang berlaku hampir di semua soal TKP. Pertama, utamakan kepentingan masyarakat dan organisasi di atas kenyamanan pribadi. Kedua, pilih tindakan yang aktif dan menyelesaikan masalah sampai tuntas, bukan sekadar menenangkan keadaan sesaat. Ketiga, tetap patuhi aturan dan prosedur; niat baik yang melanggar aturan jarang menjadi opsi berskor 5. Keempat, libatkan pihak yang berwenang atau berkompeten bila masalahnya memang di luar kewenangan kita, bukan melempar tanggung jawab begitu saja.',
                            'Kelima, hindari opsi yang mengandung kata mutlak yang merugikan, misalnya menolak, membiarkan, menyalahkan, atau memarahi. Keenam, waspadai opsi yang terdengar sangat heroik tetapi tidak realistis atau melanggar batas kewenangan, seperti membayar semua kerugian warga dari kantong pribadi atau mengambil alih tugas unit lain tanpa koordinasi. Opsi berskor 5 biasanya terasa paling lengkap: ada kepedulian, ada tindakan nyata, ada kepatuhan pada aturan, dan ada tindak lanjut.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Enam Aspek TKP dan Fokus Penilaiannya',
                        'kolom' => ['Aspek', 'Fokus penilaian', 'Situasi yang sering muncul'],
                        'baris' => [
                            ['Pelayanan Publik', 'Melayani masyarakat ramah, adil, cepat, sesuai SOP', 'Warga mengurus berkas, antrean panjang, keluhan layanan'],
                            ['Jejaring Kerja', 'Kerja sama, komunikasi, kemitraan, mengelola konflik', 'Rekan sulit diajak kerja sama, beda pendapat dalam tim'],
                            ['Sosial Budaya', 'Toleransi, empati, adaptasi terhadap keberagaman', 'Perbedaan agama, adat, bahasa, kebiasaan daerah'],
                            ['Adaptasi TIK', 'Beradaptasi dan memanfaatkan teknologi informasi dan komunikasi, memeriksa kebenaran informasi', 'Aplikasi baru, sistem eror, berita viral di grup'],
                            ['Profesionalisme', 'Disiplin, tanggung jawab, utamakan tugas', 'Tenggat pekerjaan, gangguan pribadi, tugas mendadak'],
                            ['Anti Radikalisme', 'Menolak kekerasan dan paham pemecah persatuan', 'Ajakan kekerasan, ujaran kebencian, hoaks provokatif'],
                        ],
                    ],
                    [
                        'judul' => 'Hitungan Skor TKP',
                        'kolom' => ['Keterangan', 'Angka'],
                        'baris' => [
                            ['Jumlah soal', '45 soal'],
                            ['Skor tiap soal', '1 sampai 5 untuk opsi yang dipilih, 0 jika kosong atau tidak dijawab, tidak ada minus'],
                            ['Skor maksimal', '225'],
                            ['Passing grade', '166'],
                            ['Rata-rata minimal per soal', 'Sekitar 3,7'],
                            ['Jika semua jawaban skor 4', '180, lolos ambang batas tetapi belum tentu aman'],
                            ['Jika semua jawaban skor 3', '135, di bawah ambang batas'],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/tkp-enam-aspek.svg',
                        'alt' => 'Diagram enam aspek TKP: pelayanan publik, jejaring kerja, sosial budaya, adaptasi TIK, profesionalisme, dan anti radikalisme',
                        'caption' => 'Enam aspek yang dinilai dalam TKP. Mengenali aspek dari bunyi soal adalah langkah pertama memilih opsi berskor 5.',
                    ],
                    [
                        'src' => 'images/materi/tkp-tangga-skor.svg',
                        'alt' => 'Tangga skor TKP dari 1 sampai 5 beserta passing grade 166 dari skor maksimal 225',
                        'caption' => 'Setiap opsi TKP bernilai 1 sampai 5. Passing grade 166 berarti rata-rata jawaban harus mendekati skor 4.',
                    ],
                ],
                'poin_penting' => [
                    'TKP berisi 45 soal, skor tiap soal 1 sampai 5, skor 0 jika kosong, skor maksimal 225.',
                    'Passing grade TKP adalah 166, setara rata-rata sekitar 3,7 per soal.',
                    'Tidak ada jawaban salah dan tidak ada pengurangan nilai, tetapi jawaban kosong bernilai 0 dan opsi pasif membuat nilai tertinggal.',
                    'Enam aspek: pelayanan publik, jejaring kerja, sosial budaya, adaptasi TIK, profesionalisme, anti radikalisme.',
                    'Opsi skor 5 umumnya aktif, tuntas, bermanfaat luas, dan tetap sesuai aturan.',
                ],
                'jebakan' => [
                    'Menganggap TKP mudah karena tidak ada jawaban salah, lalu menjawab seadanya.',
                    'Memilih opsi yang paling nyaman untuk diri sendiri, bukan yang paling bermanfaat bagi masyarakat.',
                    'Memilih opsi heroik yang melanggar aturan atau kewenangan karena terdengar mulia.',
                    'Mengosongkan jawaban padahal tidak ada pengurangan nilai.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Anda sedang menyelesaikan laporan yang harus dikumpulkan sore ini. Tiba-tiba seorang warga lanjut usia datang tampak kebingungan mencari loket pengurusan kartu keluarga. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Tetap fokus pada laporan dan membiarkan warga mencari sendiri agar tidak mengganggu pekerjaan',
                            'Menunjuk arah loket dengan tangan sambil tetap mengetik laporan',
                            'Berhenti sejenak, menyapa dengan ramah, mengantar warga ke loket yang benar, lalu kembali menyelesaikan laporan',
                            'Meminta warga menunggu sampai laporan Anda selesai baru akan dibantu',
                            'Menyuruh warga bertanya kepada petugas keamanan di luar gedung',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena aktif, ramah, dan menuntaskan kebutuhan warga tanpa mengabaikan tugas; laporan tetap dilanjutkan setelahnya. Opsi B cukup membantu tetapi kurang tuntas untuk warga lanjut usia yang kebingungan, sehingga skornya di bawah C. Opsi D menunda pelayanan demi kenyamanan sendiri. Opsi E melempar tanggung jawab kepada pihak lain. Opsi A paling rendah karena mengabaikan warga yang membutuhkan bantuan.',
                    ],
                    [
                        'soal' => 'Dalam rapat tim, usulan Anda ditolak dan diganti usulan rekan lain yang menurut Anda kurang baik. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Diam saja selama rapat dan tidak ikut mengerjakan hasilnya',
                            'Menerima keputusan bersama, menyampaikan masukan perbaikan secara sopan, dan tetap berkontribusi maksimal dalam pelaksanaannya',
                            'Tetap memaksakan usulan sendiri karena merasa paling benar',
                            'Menerima keputusan, tetapi mengerjakan bagian Anda seadanya saja',
                            'Membicarakan ketidakpuasan Anda kepada rekan di luar rapat',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menghargai keputusan bersama, tetap memberi masukan yang membangun, dan berkomitmen pada pelaksanaan. Opsi D menerima keputusan tetapi kontribusinya setengah hati. Opsi A pasif dan menarik diri dari tim. Opsi E menyebarkan ketidakpuasan di belakang yang merusak hubungan kerja. Opsi C paling rendah karena memaksakan kehendak dan menolak musyawarah.',
                    ],
                ],
                'tips' => 'Sebelum memilih, tanyakan tiga hal: siapa yang paling diuntungkan, apakah tindakannya tuntas, dan apakah tetap sesuai aturan. Opsi yang menjawab ketiganya dengan baik biasanya berskor 5.',
            ],
            [
                'judul' => 'Pelayanan Publik: Melayani Masyarakat dengan Ramah, Adil, dan Sesuai Prosedur',
                'slug' => 'pelayanan-publik',
                'isi' => [
                    'Pelayanan publik adalah aspek TKP yang menilai bagaimana peserta memperlakukan masyarakat yang membutuhkan layanan negara. ASN pada dasarnya adalah pelayan publik: gaji dan fasilitas yang diterima berasal dari uang rakyat, sehingga masyarakat berhak memperoleh layanan yang ramah, cepat, adil, transparan, dan sesuai standar operasional prosedur. Dalam soal-soal aspek ini, peserta biasanya ditempatkan sebagai petugas loket, staf kelurahan, petugas puskesmas, atau pegawai dinas yang berhadapan langsung dengan warga yang mengurus dokumen, menyampaikan keluhan, atau meminta informasi.',
                    'Inti penilaian aspek ini adalah keberpihakan pada kepentingan masyarakat banyak tanpa melanggar aturan. Opsi berskor 5 biasanya menunjukkan petugas yang menyambut warga dengan sopan, mendengarkan kebutuhan atau keluhannya, memberi penjelasan yang jelas, membantu sampai urusan selesai atau sampai warga memahami langkah berikutnya, dan memperlakukan semua warga sama tanpa membedakan status, kedekatan, atau kemampuan membayar. Kepuasan masyarakat menjadi ukuran, tetapi kepuasan itu dicapai melalui pelayanan yang benar, bukan dengan menabrak prosedur.',
                    'Banyak peserta terjebak memilih opsi yang terasa baik hati tetapi sebenarnya keliru, misalnya mendahulukan kerabat, menerima uang terima kasih, atau meloloskan berkas yang belum lengkap karena kasihan. Dalam kacamata pelayanan publik yang dinilai, tindakan seperti itu justru merugikan masyarakat lain dan membuka pintu ketidakadilan. Sebaliknya, opsi yang kaku menolak membantu dengan alasan bukan tugas saya juga rendah nilainya, karena pelayanan publik menuntut kepedulian dan inisiatif selama masih dalam koridor aturan.',
                    'Kata kunci yang sering muncul pada opsi berskor 5 aspek ini antara lain menyapa dengan ramah, mendengarkan keluhan, menjelaskan prosedur, membantu mengisi formulir, memberi kepastian waktu, mencatat pengaduan untuk ditindaklanjuti, dan memastikan warga pulang dengan pemahaman yang jelas. Kata kunci opsi rendah antara lain membiarkan, menyuruh pulang, memarahi, mendahulukan kenalan, meminta imbalan, dan menjawab sekenanya.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah keramahan dan kesopanan: menyapa, tersenyum, menggunakan bahasa yang mudah dipahami, dan tidak menunjukkan wajah kesal meskipun warga bertanya berulang kali. Indikator kedua adalah keadilan: melayani sesuai urutan antrean dan ketentuan yang sama untuk semua orang, tidak memberi jalur khusus bagi kenalan atau orang berpengaruh. Indikator ketiga adalah kejelasan informasi: menjelaskan syarat, tahapan, biaya resmi, dan perkiraan waktu selesai secara terbuka agar warga tidak bolak-balik.',
                            'Indikator keempat adalah ketuntasan dan tindak lanjut: bila urusan belum bisa selesai hari itu, warga diberi tahu alasannya, diberi tanda terima atau nomor pengaduan, dan dihubungi kembali bila sudah selesai. Indikator kelima adalah empati terhadap kelompok rentan seperti lanjut usia, penyandang disabilitas, ibu hamil, dan warga yang kesulitan membaca; mereka dibantu lebih aktif tanpa diminta. Indikator keenam adalah kesediaan menerima kritik dan keluhan sebagai bahan perbaikan, bukan membalas dengan sikap defensif.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi klasik aspek ini antara lain: warga datang saat jam istirahat atau menjelang jam pulang, antrean sangat panjang sementara petugas terbatas, warga marah karena berkasnya ditolak, warga lanjut usia tidak bisa mengisi formulir, ada titipan berkas dari atasan atau kenalan yang minta didahulukan, warga menawarkan uang pelicin agar urusannya cepat, sistem komputer eror padahal antrean mengular, dan warga bertanya tentang layanan yang bukan bidang kita.',
                            'Pada semua situasi itu, pola jawaban terbaiknya mirip: tetap melayani atau memberi kepastian, jelaskan keadaan dengan jujur dan sopan, tawarkan jalan keluar yang sesuai aturan, dan jangan membiarkan warga pulang tanpa kejelasan. Misalnya saat sistem eror, petugas terbaik mengumumkan gangguan, mencatat data warga secara manual, memberi nomor antrean pengganti, dan menghubungi warga saat sistem pulih, bukan menyuruh semua orang pulang dan datang lagi besok tanpa kepastian.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya paling lengkap unsur pelayanannya: ada sapaan ramah, ada penjelasan, ada bantuan nyata, dan ada tindak lanjut. Opsi jebakan yang paling sering dipilih peserta adalah opsi yang hanya ramah tetapi tidak menyelesaikan masalah, misalnya tersenyum dan meminta maaf tanpa memberi solusi; opsi seperti ini biasanya berskor 3 atau 4. Jebakan lain adalah opsi yang menyelesaikan masalah tetapi dengan cara melanggar aturan, misalnya meloloskan berkas tidak lengkap atau menerima imbalan; skornya rendah meskipun niatnya membantu.',
                            'Jebakan berikutnya adalah opsi yang melempar warga ke petugas lain tanpa memastikan warga benar-benar terbantu, serta opsi yang mengutamakan kenyamanan petugas seperti menyuruh warga datang besok padahal masih bisa dilayani. Perlu juga diwaspadai opsi yang terdengar tegas atas nama aturan tetapi sebenarnya tidak empatik, misalnya menolak mentah-mentah warga yang berkasnya kurang satu lembar tanpa menjelaskan cara melengkapinya. Ketegasan pada aturan harus selalu disertai penjelasan dan bantuan.',
                        ],
                    ],
                    [
                        'judul' => 'Pelayanan di Luar Jam dan di Tengah Kesibukan',
                        'isi' => [
                            'Banyak soal menguji benturan antara kesibukan pribadi dan kebutuhan warga: sedang mengerjakan laporan mendesak, sudah jam pulang, atau sedang hari libur tetapi ada warga yang membutuhkan. Jawaban berskor 5 biasanya tetap memberi bantuan seperlunya atau memastikan warga terhubung dengan petugas yang berwenang, sambil mengatur ulang pekerjaan sendiri. Mengabaikan warga dengan alasan bukan jam layanan hampir selalu berskor rendah, kecuali bila memang ada ketentuan resmi dan warga diarahkan ke layanan darurat yang tepat.',
                            'Namun, bukan berarti petugas harus selalu mengorbankan segalanya. Opsi yang realistis dan terukur lebih dihargai daripada opsi pengorbanan berlebihan yang tidak masuk akal, misalnya membuka kantor sendirian tengah malam untuk urusan yang sebenarnya bisa menunggu. Kuncinya adalah proporsional: kebutuhan mendesak warga ditangani, kebutuhan yang bisa dijadwalkan diberi kepastian waktu, dan semuanya tetap dalam koridor ketentuan.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Pelayanan Publik',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Keramahan', 'Menyapa sopan, mendengarkan keluhan sampai selesai', 'Berkata kasar, memotong pembicaraan, wajah kesal'],
                            ['Keadilan', 'Melayani sesuai antrean dan ketentuan yang sama', 'Mendahulukan kenalan, keluarga, atau pemberi imbalan'],
                            ['Kejelasan informasi', 'Menjelaskan syarat, tahapan, biaya resmi, waktu selesai', 'Menjawab sekenanya, menyembunyikan informasi'],
                            ['Ketuntasan', 'Membantu sampai selesai atau memberi kepastian tindak lanjut', 'Menyuruh pulang tanpa kejelasan'],
                            ['Empati', 'Membantu aktif warga lanjut usia dan kelompok rentan', 'Membiarkan warga kesulitan sendiri'],
                            ['Integritas layanan', 'Menolak uang pelicin dan gratifikasi', 'Meminta atau menerima imbalan di luar ketentuan'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Utamakan kepentingan dan kepuasan masyarakat, tetapi tetap sesuai SOP dan aturan.',
                    'Layanilah semua warga secara adil sesuai antrean, tanpa jalur khusus untuk kenalan.',
                    'Jelaskan syarat, tahapan, biaya resmi, dan kepastian waktu secara terbuka.',
                    'Bantu kelompok rentan secara aktif, jangan menunggu diminta.',
                    'Tolak uang pelicin dan gratifikasi dalam bentuk apa pun.',
                ],
                'jebakan' => [
                    'Memilih opsi baik hati yang melanggar prosedur, seperti meloloskan berkas belum lengkap.',
                    'Memilih opsi ramah tetapi tanpa solusi nyata bagi warga.',
                    'Melempar warga ke petugas lain tanpa memastikan ia terbantu.',
                    'Menolak melayani dengan alasan bukan tugas atau sudah jam pulang tanpa memberi arahan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Antrean di loket Anda sangat panjang dan sistem komputer tiba-tiba eror. Warga mulai gelisah dan mengeluh. Tindakan Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Mengumumkan bahwa layanan ditutup hari ini dan meminta warga datang lagi besok',
                            'Diam saja di loket sambil menunggu teknisi datang memperbaiki sistem',
                            'Meminta maaf, menjelaskan gangguan yang terjadi, mencatat data warga secara manual sesuai urutan antrean, dan memberi kepastian tindak lanjut setelah sistem pulih',
                            'Melayani warga yang dikenal terlebih dahulu agar antrean cepat berkurang',
                            'Meminta warga yang paling marah untuk maju agar keadaan tenang',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena ada permintaan maaf, penjelasan jujur, pencatatan manual yang adil sesuai antrean, dan kepastian tindak lanjut. Opsi B pasif dan membiarkan warga tanpa informasi. Opsi A menutup layanan tanpa jalan keluar sehingga warga dirugikan. Opsi D dan E melanggar keadilan antrean; mendahulukan kenalan atau yang paling marah justru memicu ketidakpuasan warga lain, sehingga skornya paling rendah.',
                    ],
                    [
                        'soal' => 'Seorang warga yang berkasnya belum lengkap memohon agar permohonannya tetap diproses dan menawarkan uang terima kasih. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Menerima uangnya dan memproses berkas tersebut karena kasihan',
                            'Menolak uang tersebut dengan sopan, menjelaskan kekurangan berkasnya, membantu memeriksa kelengkapan, dan memberi tahu cara serta waktu melengkapinya',
                            'Menolak berkasnya mentah-mentah dan menyuruhnya pulang',
                            'Menerima berkasnya tanpa uang, tetapi tetap memprosesnya meski belum lengkap',
                            'Meminta warga menitipkan berkasnya kepada calo di luar kantor',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menolak gratifikasi, tetap patuh prosedur, dan membantu warga memahami cara melengkapi berkas. Opsi D tidak menerima uang tetapi melanggar prosedur sehingga tidak adil bagi warga lain. Opsi C patuh aturan tetapi tidak empatik dan tidak memberi penjelasan. Opsi A menerima imbalan dan melanggar aturan. Opsi E paling rendah karena mengarahkan warga ke calo yang justru merugikan masyarakat.',
                    ],
                ],
                'tips' => 'Pada soal pelayanan publik, cari opsi yang paling menguntungkan masyarakat banyak, paling tuntas, dan tetap sesuai SOP. Bila ada opsi menerima imbalan atau mendahulukan kenalan, hampir pasti skornya rendah.',
            ],
            [
                'judul' => 'Jejaring Kerja: Membangun Kerja Sama dan Kemitraan yang Sehat',
                'slug' => 'jejaring-kerja',
                'isi' => [
                    'Jejaring kerja adalah aspek TKP yang menilai kemampuan peserta membangun, menjaga, dan memanfaatkan hubungan kerja yang baik dengan rekan sejawat, atasan, bawahan, unit lain, maupun mitra di luar organisasi. Pekerjaan ASN hampir tidak pernah selesai sendirian: ada berkas yang harus diteruskan ke unit lain, program yang melibatkan banyak instansi, dan masalah warga yang membutuhkan koordinasi lintas bidang. Karena itu, kemampuan bekerja sama dipandang sama pentingnya dengan kemampuan teknis.',
                    'Inti penilaian aspek ini adalah keterbukaan dan kepedulian terhadap orang lain di lingkungan kerja. Peserta diharapkan supel, mudah diajak berkomunikasi, mau berbagi informasi dan pengetahuan, bersedia membantu rekan yang kesulitan, mampu menerima kritik dan perbedaan pendapat, serta dapat menyelesaikan konflik secara dewasa tanpa merusak hubungan. Jejaring yang baik bukan berarti memanfaatkan orang lain untuk kepentingan pribadi, melainkan membangun kepercayaan timbal balik demi kelancaran tugas bersama.',
                    'Soal-soal aspek ini sering menempatkan peserta dalam situasi yang tidak nyaman: rekan yang sulit diajak kerja sama, rekan yang meminta bantuan padahal pekerjaan sendiri menumpuk, atasan yang memberi instruksi kurang jelas, anggota tim yang tidak berkontribusi, atau perbedaan pendapat yang memanas dalam rapat. Opsi berskor 5 biasanya menunjukkan peserta yang tetap tenang, mengajak berkomunikasi secara terbuka, mencari titik temu, dan menjaga agar pekerjaan tetap berjalan tanpa mengorbankan hubungan baik.',
                    'Sebaliknya, opsi yang menutup diri, menyalahkan rekan di belakang, mengadu kepada atasan tanpa mencoba menyelesaikan sendiri, atau membalas perlakuan buruk dengan perlakuan yang sama akan berskor rendah. Perlu diingat, membantu rekan bukan berarti mengambil alih seluruh pekerjaannya sampai tugas sendiri terbengkalai; jejaring kerja yang sehat tetap proporsional, ada batas tanggung jawab masing-masing, dan bantuan diberikan dengan cara yang membuat rekan tetap belajar dan mandiri.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah keterbukaan komunikasi: bersedia mendengarkan, menyampaikan pendapat dengan sopan, dan tidak menyimpan informasi penting untuk diri sendiri. Indikator kedua adalah kepedulian dan kesediaan membantu: menawarkan bantuan kepada rekan yang kewalahan, berbagi pengetahuan, dan tidak pelit memberi arahan kepada pegawai baru. Indikator ketiga adalah kemampuan mengelola perbedaan: menghargai pendapat yang berbeda, mencari musyawarah, dan tidak memaksakan kehendak.',
                            'Indikator keempat adalah membangun kemitraan: menjalin hubungan baik dengan unit lain dan pihak luar yang terkait dengan tugas, menjaga nama baik organisasi, dan menepati kesepakatan kerja sama. Indikator kelima adalah keadilan dan kerukunan: tidak membentuk kubu-kubuan, tidak menyebarkan gosip, dan berani menengahi konflik secara netral. Indikator keenam adalah sikap terhadap atasan dan bawahan: menghormati atasan sambil tetap berani memberi masukan yang sopan, serta membimbing bawahan tanpa merendahkan.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi yang kerap muncul antara lain: rekan kerja meminta bantuan menyelesaikan tugasnya sementara pekerjaan Anda juga banyak, rekan baru yang belum memahami pekerjaan, anggota tim yang pasif dan hanya menumpang nama, perbedaan pendapat tentang cara menyelesaikan program, rekan yang menyebarkan kabar tidak benar tentang Anda, atasan yang memberi tugas di luar bidang, dan kebutuhan berkoordinasi dengan instansi lain yang lambat merespons.',
                            'Pola jawaban terbaiknya adalah berkomunikasi langsung dan baik-baik terlebih dahulu. Misalnya menghadapi rekan pasif, ajak ia bicara empat mata, tanyakan kendalanya, bagi tugas secara jelas, dan beri kesempatan berkontribusi; melaporkan ke atasan adalah langkah berikutnya bila pendekatan personal tidak berhasil, bukan langkah pertama. Menghadapi kabar tidak benar, klarifikasi dengan tenang dan buktikan lewat kinerja, bukan membalas menyebarkan kabar tentang orang lain.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya mengandung tiga unsur: komunikasi terbuka, solusi yang adil bagi semua pihak, dan kelanjutan kerja sama. Opsi jebakan yang sering dipilih adalah opsi yang menghindar demi menjaga perasaan, misalnya diam saja saat ada masalah dalam tim; sikap ini terlihat damai tetapi masalahnya tidak selesai sehingga skornya hanya menengah. Jebakan lain adalah opsi yang terlalu mengorbankan diri, misalnya mengerjakan seluruh tugas tim sendirian; ini menunjukkan kerajinan, tetapi tidak membangun jejaring dan justru membiarkan rekan tidak bertanggung jawab.',
                            'Jebakan berikutnya adalah melibatkan atasan untuk semua hal kecil, menyalahkan rekan di depan orang lain, atau membalas sikap buruk rekan dengan sikap yang sama buruknya. Waspadai juga opsi yang membangun hubungan hanya dengan orang yang menguntungkan secara pribadi, misalnya hanya ramah kepada atasan dan mengabaikan rekan sejawat atau bawahan. Jejaring kerja yang dinilai adalah hubungan yang terbuka kepada semua orang, bukan kedekatan yang bersifat transaksional.',
                        ],
                    ],
                    [
                        'judul' => 'Mengelola Konflik dalam Tim',
                        'isi' => [
                            'Konflik dalam tim adalah hal wajar dan soal TKP sering mengujinya. Langkah yang dihargai adalah menenangkan diri, mendengarkan pihak lain sampai selesai, memisahkan masalah dari pribadi orangnya, lalu mencari penyelesaian yang menguntungkan pekerjaan bersama. Menyelesaikan konflik secara langsung dan tertutup lebih baik daripada membicarakannya kepada orang yang tidak berkepentingan.',
                            'Bila konflik melibatkan dua rekan lain, peran terbaik adalah menjadi penengah yang netral: mempertemukan keduanya, membantu masing-masing menyampaikan maksudnya, dan mendorong kesepakatan. Memihak salah satu kubu, ikut menyebarkan cerita, atau membiarkan konflik membesar sampai mengganggu layanan masyarakat adalah pilihan berskor rendah. Ingat, tujuan akhir jejaring kerja adalah pekerjaan yang lancar dan suasana kerja yang rukun, bukan memenangkan perdebatan.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Jejaring Kerja',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Komunikasi terbuka', 'Mendengarkan, menyampaikan pendapat sopan, berbagi informasi', 'Menutup diri, menyimpan informasi, diam saat ada masalah'],
                            ['Kepedulian', 'Membantu rekan kesulitan, membimbing pegawai baru', 'Acuh terhadap rekan, pelit pengetahuan'],
                            ['Mengelola perbedaan', 'Musyawarah, menghargai pendapat lain, mencari titik temu', 'Memaksakan kehendak, membentuk kubu'],
                            ['Kemitraan', 'Menjaga hubungan baik antarunit dan mitra luar', 'Hanya dekat dengan pihak yang menguntungkan pribadi'],
                            ['Keadilan dan kerukunan', 'Menengahi konflik secara netral, tidak bergosip', 'Memihak, menyebarkan kabar buruk tentang rekan'],
                            ['Sikap ke atasan dan bawahan', 'Hormat tetapi berani memberi masukan sopan, membimbing bawahan', 'Menjilat atasan, merendahkan bawahan'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Terbuka dan supel kepada semua orang: rekan, atasan, bawahan, dan mitra luar.',
                    'Selesaikan masalah dengan komunikasi langsung terlebih dahulu sebelum melibatkan atasan.',
                    'Bantu rekan secara proporsional tanpa mengambil alih seluruh tanggung jawabnya.',
                    'Hargai perbedaan pendapat dan utamakan musyawarah.',
                    'Jaga kerukunan: jangan bergosip, jangan membentuk kubu, tengahi konflik secara netral.',
                ],
                'jebakan' => [
                    'Diam dan menghindar saat ada masalah tim dengan alasan menjaga perasaan.',
                    'Mengerjakan semua tugas tim sendirian sampai rekan tidak belajar bertanggung jawab.',
                    'Melaporkan rekan ke atasan sebagai langkah pertama tanpa komunikasi langsung.',
                    'Hanya membangun hubungan dengan orang yang menguntungkan diri sendiri.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Dalam tim Anda ada rekan yang selalu pasif dan tidak pernah menyelesaikan bagian tugasnya, sehingga rekan lain harus menutupinya. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Membiarkannya saja dan mengerjakan bagiannya agar pekerjaan cepat selesai',
                            'Membicarakannya dengan rekan lain agar semua tahu sifatnya',
                            'Mengajaknya bicara baik-baik, menanyakan kendalanya, menyepakati pembagian tugas yang jelas, dan bila tidak berubah menyampaikan hal ini kepada ketua tim',
                            'Langsung melaporkan perilakunya kepada atasan agar diberi sanksi',
                            'Menolak bekerja sama dengannya pada tugas berikutnya',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena dimulai dengan komunikasi langsung, mencari tahu kendala, menyepakati pembagian tugas, dan menjadikan atasan sebagai langkah lanjutan. Opsi A menyelesaikan pekerjaan tetapi membiarkan masalah berulang dan rekan tidak belajar bertanggung jawab. Opsi D melompat ke sanksi tanpa pendekatan personal. Opsi B menyebarkan gosip yang merusak kerukunan. Opsi E menolak kerja sama sehingga jejaring kerja justru putus.',
                    ],
                    [
                        'soal' => 'Rekan dari unit lain meminta data yang Anda kelola untuk keperluan program bersama, padahal Anda sedang dikejar tenggat laporan. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Menolak karena pekerjaan Anda sendiri belum selesai',
                            'Mengabaikan permintaannya sampai laporan Anda selesai tanpa memberi kabar',
                            'Menanggapi dengan ramah, menanyakan kebutuhan dan tenggatnya, mengirim data yang bisa dikirim sekarang, dan memberi kepastian waktu untuk sisanya',
                            'Mengirim seluruh data mentah tanpa memeriksa isinya agar cepat',
                            'Memintanya meminta data kepada unit lain saja',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena tetap kooperatif, berkomunikasi jelas, dan memberi kepastian tanpa mengorbankan laporan sendiri. Opsi D terlihat membantu tetapi mengirim data tanpa pemeriksaan berisiko menimbulkan kesalahan. Opsi B mengabaikan mitra kerja tanpa kabar. Opsi E melempar permintaan ke unit lain. Opsi A menolak kerja sama secara mentah sehingga hubungan antarunit memburuk.',
                    ],
                ],
                'tips' => 'Pada soal jejaring kerja, pilih opsi yang paling terbuka ke semua orang dan membuka kerukunan serta kerja sama yang adil, bukan opsi yang menghindar atau hanya menguntungkan diri sendiri.',
            ],
            [
                'judul' => 'Sosial Budaya: Toleransi, Empati, dan Adaptasi di Tengah Keberagaman',
                'slug' => 'sosial-budaya',
                'isi' => [
                    'Sosial budaya adalah aspek TKP yang menilai kemampuan peserta hidup dan bekerja di tengah masyarakat yang beragam. Indonesia terdiri atas ratusan suku bangsa, beragam agama dan kepercayaan, bahasa daerah, serta adat kebiasaan yang berbeda-beda. ASN dapat ditempatkan di daerah mana pun dan melayani warga dari latar belakang apa pun, sehingga sikap toleran, empatik, dan mudah beradaptasi merupakan syarat mutlak yang diuji dalam aspek ini.',
                    'Inti penilaian aspek sosial budaya adalah penghormatan terhadap perbedaan. Peserta diharapkan tidak memaksakan keyakinan atau kebiasaannya kepada orang lain, tidak merendahkan budaya yang berbeda, bersedia mempelajari adat setempat saat bertugas di daerah baru, dan ikut menjaga kerukunan antarwarga. Selain toleransi, aspek ini juga menilai kepedulian sosial: empati terhadap sesama, kesediaan membantu warga yang tertimpa musibah, menjaga kebersihan dan kelestarian lingkungan, serta berperilaku jujur dan bersih dalam kehidupan bermasyarakat.',
                    'Soal-soal aspek ini biasanya bercerita tentang tetangga atau rekan yang berbeda agama sedang beribadah, perayaan adat yang asing bagi peserta, penempatan tugas di daerah dengan bahasa dan budaya berbeda, warga yang membutuhkan bantuan, atau lingkungan yang kotor dan tidak terawat. Opsi berskor 5 menunjukkan peserta yang menghargai perbedaan, ikut berpartisipasi secara wajar, membantu dengan tulus sesuai kemampuan, dan menjadi teladan perilaku yang baik di lingkungannya.',
                    'Sebaliknya, opsi yang mengejek kebiasaan orang lain, menolak bergaul dengan kelompok tertentu, memaksakan pendapat, atau acuh terhadap penderitaan sesama akan berskor rendah. Perlu dicatat, toleransi bukan berarti harus mengikuti semua ritual atau keyakinan orang lain; yang dinilai adalah penghormatan dan kerukunan, misalnya menjaga ketenangan saat tetangga beribadah atau mengucapkan selamat pada hari besar agama lain, tanpa harus ikut menjalankan ibadahnya.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah toleransi: menghormati perbedaan agama, suku, budaya, dan pandangan, serta tidak melakukan diskriminasi dalam pelayanan maupun pergaulan. Indikator kedua adalah empati dan kepedulian: peka terhadap kesulitan orang lain, bersedia membantu sesuai kemampuan, dan ikut bergotong royong. Indikator ketiga adalah adaptasi: cepat menyesuaikan diri dengan lingkungan, bahasa, dan adat baru tanpa kehilangan prinsip yang baik.',
                            'Indikator keempat adalah penghormatan terhadap budaya lokal: mempelajari dan menghargai adat setempat, tidak mencela kebiasaan yang berbeda, dan ikut melestarikan budaya bangsa. Indikator kelima adalah kepedulian lingkungan: menjaga kebersihan, membuang sampah pada tempatnya, dan mengajak warga merawat lingkungan bersama. Indikator keenam adalah perilaku bersih dan jujur dalam bermasyarakat, termasuk tidak ikut-ikutan perbuatan yang merugikan orang lain meskipun dilakukan banyak orang.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi yang sering muncul antara lain: dipindahtugaskan ke daerah yang bahasa dan adatnya asing, rekan kerja menjalankan ibadah pada jam kerja, tetangga mengadakan acara adat yang ramai, warga sekitar tertimpa bencana atau kesulitan ekonomi, lingkungan kantor atau tempat tinggal kotor, serta perbedaan pendapat dalam musyawarah warga. Ada pula soal tentang kebijakan publik yang berdampak pada kelompok tertentu, yang menguji kepekaan peserta terhadap keadilan sosial.',
                            'Pola jawaban terbaiknya adalah menghargai, beradaptasi, dan berpartisipasi. Saat bertugas di daerah baru, misalnya, peserta terbaik mempelajari bahasa dan adat setempat, bergaul dengan warga, dan menyesuaikan cara melayani dengan kebiasaan lokal tanpa melanggar aturan. Saat ada warga tertimpa musibah, peserta terbaik membantu sesuai kemampuan dan menggerakkan kepedulian bersama, bukan sekadar menonton atau menunggu orang lain bergerak.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya memadukan penghormatan, partisipasi aktif, dan keteladanan. Opsi jebakan yang sering dipilih adalah opsi toleran tetapi pasif, misalnya membiarkan tetangga beribadah tetapi tidak peduli sama sekali; sikap ini tidak salah, tetapi skornya hanya menengah karena tidak menunjukkan kepedulian dan kerukunan yang aktif. Jebakan lain adalah bantuan yang berlebihan dan tidak proporsional, misalnya menyerahkan seluruh tabungan untuk membantu orang lain sampai keluarga sendiri terlantar; empati yang dinilai adalah empati yang terukur dan berkelanjutan.',
                            'Jebakan berikutnya adalah ikut-ikutan perilaku buruk lingkungan dengan alasan menyesuaikan diri, misalnya ikut membuang sampah sembarangan atau ikut pungutan liar karena semua orang melakukannya. Adaptasi yang benar adalah menyesuaikan diri pada hal yang baik dan tetap memegang prinsip pada hal yang salah. Waspadai pula opsi yang membantu hanya kepada kelompok sendiri, misalnya hanya peduli pada warga yang seagama atau sesuku; kepedulian sosial yang dinilai bersifat universal tanpa membeda-bedakan.',
                        ],
                    ],
                    [
                        'judul' => 'Adaptasi di Tempat Tugas Baru',
                        'isi' => [
                            'ASN harus siap ditempatkan di seluruh wilayah Indonesia, dan soal penempatan jauh dari kampung halaman sangat sering keluar. Jawaban berskor 5 menunjukkan kesediaan berangkat dengan semangat, mempelajari budaya setempat, membangun hubungan baik dengan warga dan rekan baru, serta melihat penempatan itu sebagai kesempatan belajar dan mengabdi. Menolak penempatan, mengeluh terus-menerus, atau hanya bergaul dengan sesama pendatang adalah pilihan berskor rendah.',
                            'Adaptasi juga berlaku pada perubahan kebijakan dan cara kerja baru. Peserta yang baik tidak menolak perubahan hanya karena berbeda dari kebiasaan lama, melainkan mempelajari maksudnya, menyesuaikan diri, dan membantu orang lain ikut menyesuaikan. Kemampuan belajar dari lingkungan dan pengalaman, yang sering disebut semangat organisasi pembelajar, membuat peserta dinilai siap menghadapi masyarakat yang terus berubah.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Sosial Budaya',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Toleransi', 'Menghormati perbedaan agama, suku, budaya, pandangan', 'Mengejek, mendiskriminasi, memaksakan keyakinan'],
                            ['Empati dan kepedulian', 'Membantu sesama sesuai kemampuan, gotong royong', 'Acuh terhadap musibah dan kesulitan warga'],
                            ['Adaptasi', 'Mempelajari bahasa dan adat daerah penempatan', 'Menolak penempatan, hanya bergaul dengan kelompok sendiri'],
                            ['Penghormatan budaya', 'Menghargai dan ikut melestarikan budaya lokal', 'Mencela kebiasaan daerah lain'],
                            ['Kepedulian lingkungan', 'Menjaga kebersihan, mengajak warga merawat lingkungan', 'Membuang sampah sembarangan, ikut-ikutan perilaku buruk'],
                            ['Perilaku bersih', 'Jujur dan adil dalam bermasyarakat', 'Ikut pungutan liar atau perbuatan merugikan orang lain'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Hormati perbedaan agama, suku, budaya, dan pandangan; jangan mendiskriminasi.',
                    'Bantu sesama secara tulus dan proporsional, tanpa membeda-bedakan kelompok.',
                    'Siap beradaptasi dan mempelajari adat serta bahasa daerah penempatan.',
                    'Jaga kebersihan dan kelestarian lingkungan, jadilah teladan.',
                    'Menyesuaikan diri pada hal yang baik, tetap berprinsip pada hal yang salah.',
                ],
                'jebakan' => [
                    'Toleran tetapi pasif, tidak menunjukkan kepedulian dan kerukunan yang aktif.',
                    'Membantu secara berlebihan sampai merugikan diri dan keluarga sendiri.',
                    'Ikut-ikutan perilaku buruk lingkungan dengan alasan adaptasi.',
                    'Hanya peduli kepada kelompok yang seagama atau sesuku.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Anda baru dipindahtugaskan ke daerah yang bahasa dan adatnya sangat berbeda dari daerah asal Anda. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Meminta dipindahkan kembali karena tidak cocok dengan budaya setempat',
                            'Bergaul hanya dengan sesama pendatang yang budayanya sama',
                            'Mempelajari bahasa dan adat setempat, bergaul dengan warga, dan menyesuaikan cara melayani dengan kebiasaan lokal tanpa melanggar aturan',
                            'Tetap memakai kebiasaan daerah asal dan mengabaikan adat setempat',
                            'Bekerja seperlunya saja sambil menunggu masa tugas berakhir',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena menunjukkan adaptasi aktif, penghormatan budaya, dan semangat mengabdi. Opsi D tidak mau menyesuaikan diri sehingga rawan gesekan dengan warga. Opsi B membatasi pergaulan pada kelompok sendiri. Opsi E pasif dan tidak berniat berkontribusi. Opsi A paling rendah karena menolak penempatan yang merupakan konsekuensi menjadi ASN.',
                    ],
                    [
                        'soal' => 'Tetangga Anda yang berbeda agama sedang mengadakan acara keagamaan di rumahnya dan tamunya cukup ramai. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Menegurnya agar acara segera dihentikan karena mengganggu ketenangan',
                            'Membiarkannya saja dan menutup pintu rapat-rapat',
                            'Menghormati acaranya, menjaga toleransi, dan bila diperlukan membantu kelancaran seperti mengatur parkir tamu agar tidak mengganggu jalan',
                            'Ikut menjalankan ritual ibadahnya agar terlihat toleran',
                            'Melaporkannya kepada ketua RT agar acara dibubarkan',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena menghormati perbedaan sekaligus aktif menjaga kerukunan lingkungan. Opsi B toleran tetapi pasif sehingga skornya menengah. Opsi D keliru memahami toleransi; menghormati tidak harus ikut menjalankan ibadah agama lain. Opsi A dan E intoleran dan berpotensi memicu konflik antarwarga, sehingga skornya paling rendah.',
                    ],
                ],
                'tips' => 'Pada soal sosial budaya, cari opsi yang paling toleran terhadap keberagaman, paling empatik, dan paling mau beradaptasi, tanpa ikut-ikutan perilaku yang salah.',
            ],
            [
                'judul' => 'Adaptasi TIK: Menyesuaikan Diri dengan Teknologi, Cakap Digital, dan Aman Data',
                'slug' => 'adaptasi-tik',
                'isi' => [
                    'Adaptasi teknologi informasi dan komunikasi, atau adaptasi TIK, adalah salah satu dari enam aspek resmi TKP. Aspek ini menilai kemampuan peserta menyesuaikan diri dengan perkembangan teknologi serta kecakapannya memanfaatkan perangkat digital dalam bekerja dan bermasyarakat. Layanan publik kini banyak berpindah ke aplikasi dan sistem daring, data dikelola secara elektronik, dan koordinasi dilakukan melalui grup percakapan serta surat elektronik. ASN yang gagap teknologi akan kesulitan melayani masyarakat, sedangkan ASN yang cakap digital dapat bekerja lebih cepat, rapi, dan transparan.',
                    'Namun, aspek ini tidak hanya menilai kemahiran memakai gawai. Yang dinilai juga adalah sikap kritis terhadap informasi: tidak mudah percaya pada berita yang beredar, memeriksa kebenaran sebelum menyebarkan, dan berani meluruskan kabar bohong. Selain itu dinilai pula kesadaran keamanan data: menjaga kata sandi, tidak membagikan data pribadi atau data warga sembarangan, dan melaporkan gangguan sistem kepada pihak yang berwenang menangani.',
                    'Soal-soal aspek ini sering bercerita tentang penerapan aplikasi baru di kantor, sistem layanan yang eror, rekan yang kesulitan memakai komputer, berita viral di grup percakapan, permintaan data warga melalui pesan singkat, atau godaan memakai fasilitas kantor untuk kepentingan pribadi. Opsi berskor 5 biasanya menunjukkan peserta yang antusias belajar teknologi baru, memanfaatkannya untuk mempercepat pekerjaan, memverifikasi informasi, dan tetap menjaga keamanan serta etika digital.',
                    'Sebaliknya, opsi yang menolak perubahan teknologi, menyebarkan berita tanpa memeriksa, membagikan kata sandi, atau memakai data kantor untuk kepentingan pribadi akan berskor rendah. Perlu diingat, kecakapan digital yang dinilai bukan sekadar bisa, melainkan mau belajar terus-menerus dan membantu rekan lain ikut cakap, karena transformasi digital di instansi hanya berhasil bila seluruh pegawai bergerak bersama.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah kemauan belajar teknologi baru: tidak menolak aplikasi atau sistem baru, bersedia mengikuti pelatihan, dan berlatih sampai mahir. Indikator kedua adalah pemanfaatan teknologi untuk efektivitas kerja: menggunakan aplikasi perkantoran, layanan daring, dan media komunikasi resmi untuk mempercepat dan merapikan pekerjaan, bukan sekadar untuk hiburan. Indikator ketiga adalah kemampuan membantu rekan dan warga yang kesulitan teknologi, misalnya membimbing warga lanjut usia memakai layanan daring.',
                            'Indikator keempat adalah verifikasi informasi: memeriksa sumber, membandingkan dengan keterangan resmi, dan tidak meneruskan pesan berantai yang belum jelas kebenarannya. Indikator kelima adalah keamanan data: menjaga kerahasiaan kata sandi dan data pribadi warga, berhati-hati terhadap tautan mencurigakan, dan tidak mengunduh atau menyebarkan berkas yang tidak jelas asal-usulnya. Indikator keenam adalah pelaporan gangguan: segera melaporkan sistem yang eror atau dugaan kebocoran data kepada petugas teknologi informasi agar ditangani.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi yang kerap muncul antara lain: kantor menerapkan aplikasi absensi atau layanan baru yang belum dikuasai semua pegawai, sistem layanan daring eror saat warga banyak yang mengakses, beredar pesan berantai tentang kebijakan pemerintah yang belum tentu benar, ada pihak yang meminta data pribadi warga melalui telepon atau pesan, rekan kerja meminta kata sandi Anda, dan warga kesulitan mengakses layanan daring sehingga datang langsung ke kantor.',
                            'Pola jawaban terbaiknya adalah belajar, memverifikasi, dan menjaga keamanan. Menghadapi aplikasi baru, peserta terbaik mempelajari panduan, berlatih, dan membantu rekan yang kesulitan. Menghadapi pesan berantai, peserta terbaik memeriksa kebenarannya ke sumber resmi dan tidak ikut menyebarkan sebelum yakin. Menghadapi permintaan data yang mencurigakan, peserta terbaik menolak memberi data dan melaporkannya melalui jalur resmi.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya memadukan kemahiran, kehati-hatian, dan kesediaan membantu orang lain. Opsi jebakan yang sering dipilih adalah opsi yang cepat tetapi ceroboh, misalnya langsung meneruskan informasi penting ke grup tanpa memeriksa kebenarannya dengan alasan agar semua cepat tahu; kecepatan tanpa verifikasi justru menyebarkan hoaks. Jebakan lain adalah opsi yang sangat berhati-hati sampai menolak semua teknologi, misalnya tetap memakai cara manual karena takut salah; sikap ini menghambat kemajuan layanan.',
                            'Jebakan berikutnya adalah membagikan kata sandi atau data warga dengan alasan kepercayaan dan kepraktisan, memakai komputer atau jaringan kantor untuk kepentingan pribadi secara berlebihan, serta mengakses situs yang tidak pantas pada jam kerja. Waspadai pula opsi yang memanfaatkan teknologi untuk jalan pintas yang melanggar aturan, misalnya memanipulasi data absensi atau mengedit dokumen resmi. Teknologi yang dinilai adalah teknologi yang membuat pekerjaan lebih baik dan lebih jujur, bukan yang memudahkan kecurangan.',
                        ],
                    ],
                    [
                        'judul' => 'Etika dan Keamanan Digital ASN',
                        'isi' => [
                            'Sebagai ASN, perilaku di ruang digital ikut mencerminkan instansi. Mengunggah ujaran kebencian, menyebarkan hoaks, atau membocorkan dokumen internal ke media sosial adalah pelanggaran etika yang serius. Sebaliknya, menggunakan media sosial untuk menyebarkan informasi layanan yang benar, mengedukasi masyarakat, dan menangkal kabar bohong adalah perilaku yang dihargai, termasuk dalam aspek anti radikalisme.',
                            'Keamanan digital dimulai dari hal sederhana: kata sandi yang kuat dan tidak dibagikan, waspada terhadap pesan yang meminta kode verifikasi, memeriksa alamat situs sebelum memasukkan data, dan mengunci layar komputer saat meninggalkan meja. Bila menemukan gangguan sistem atau dugaan peretasan, segera laporkan kepada petugas yang berwenang dan jangan mencoba memperbaikinya sendiri di luar kewenangan, apalagi menyembunyikannya karena takut disalahkan.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Adaptasi TIK',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Kemauan belajar', 'Mempelajari aplikasi baru, ikut pelatihan, berlatih', 'Menolak sistem baru, bertahan dengan cara lama'],
                            ['Efektivitas kerja', 'Memakai TIK untuk mempercepat dan merapikan layanan', 'Memakai fasilitas kantor untuk hiburan pribadi'],
                            ['Membantu orang lain', 'Membimbing rekan dan warga memakai layanan daring', 'Acuh terhadap rekan yang gagap teknologi'],
                            ['Verifikasi informasi', 'Memeriksa sumber resmi sebelum menyebarkan berita', 'Meneruskan pesan berantai tanpa memeriksa'],
                            ['Keamanan data', 'Menjaga kata sandi dan data pribadi warga', 'Membagikan kata sandi atau data sembarangan'],
                            ['Pelaporan gangguan', 'Melaporkan sistem eror ke petugas TIK', 'Membiarkan gangguan atau menyembunyikannya'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Mau belajar dan mahir memanfaatkan teknologi untuk mempercepat pekerjaan.',
                    'Periksa kebenaran informasi ke sumber resmi sebelum menyebarkan.',
                    'Jaga kata sandi dan data pribadi warga; waspada tautan dan permintaan data mencurigakan.',
                    'Bantu rekan dan warga yang kesulitan memakai layanan digital.',
                    'Laporkan gangguan sistem kepada petugas yang berwenang.',
                ],
                'jebakan' => [
                    'Cepat menyebarkan informasi tanpa verifikasi dengan alasan agar semua tahu.',
                    'Menolak teknologi baru dan bertahan dengan cara manual.',
                    'Membagikan kata sandi atau data warga demi kepraktisan.',
                    'Memanfaatkan teknologi untuk jalan pintas yang melanggar aturan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Di grup percakapan kantor beredar pesan berantai bahwa tunjangan pegawai akan dihapus mulai bulan depan, tanpa sumber yang jelas. Rekan-rekan mulai resah. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Segera meneruskan pesan itu ke grup lain agar semua pegawai waspada',
                            'Memeriksa kebenarannya melalui pengumuman resmi instansi, lalu menyampaikan hasil pemeriksaan dan menenangkan rekan-rekan',
                            'Diam saja karena bukan urusan Anda',
                            'Menambah komentar yang membuat rekan semakin panik',
                            'Mempercayainya begitu saja karena banyak yang menyebarkan',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena memverifikasi informasi ke sumber resmi dan aktif meluruskan kabar yang meresahkan. Opsi C pasif dan membiarkan keresahan menyebar. Opsi E mudah percaya tanpa memeriksa. Opsi A ikut menyebarkan hoaks ke lebih banyak orang. Opsi D paling rendah karena memperkeruh keadaan dengan kepanikan tambahan.',
                    ],
                    [
                        'soal' => 'Kantor Anda menerapkan aplikasi layanan baru. Sebagian rekan mengeluh karena belum terbiasa dan ingin kembali ke cara manual. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Ikut mengeluh dan mengajak rekan menolak aplikasi baru',
                            'Mempelajari aplikasi tersebut, berlatih sampai mahir, dan membantu rekan yang kesulitan sambil menyampaikan masukan perbaikan melalui jalur resmi',
                            'Memakai aplikasi hanya saat diawasi atasan',
                            'Menyerahkan pekerjaan yang memakai aplikasi kepada rekan yang lebih muda',
                            'Tetap memakai cara manual karena merasa lebih nyaman',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menunjukkan kemauan belajar, kepedulian membantu rekan, dan penyampaian masukan secara resmi. Opsi C tidak konsisten dan hanya berpura-pura. Opsi D dan E menghindar dari teknologi baru. Opsi A paling rendah karena mengajak rekan menolak kemajuan yang bertujuan memperbaiki layanan.',
                    ],
                ],
                'tips' => 'Pada soal adaptasi TIK, cari opsi yang paling mahir memanfaatkan TIK secara efektif, paling kritis memeriksa informasi, dan paling menjaga keamanan data.',
            ],
            [
                'judul' => 'Profesionalisme: Disiplin, Tanggung Jawab, dan Mengutamakan Tugas',
                'slug' => 'profesionalisme',
                'isi' => [
                    'Profesionalisme adalah aspek TKP yang menilai kesungguhan peserta menjalankan tugas dan fungsi sesuai tuntutan jabatan. ASN profesional adalah pegawai yang disiplin, bertanggung jawab, berorientasi pada hasil, kreatif mencari jalan keluar, dan mampu menjaga kepercayaan yang diberikan kepadanya, termasuk menjaga rahasia jabatan. Aspek ini sering dianggap inti dari keseluruhan TKP karena menyangkut etos kerja sehari-hari.',
                    'Ciri utama profesionalisme adalah mengutamakan kepentingan pekerjaan di atas kepentingan pribadi. Bukan berarti peserta tidak boleh punya kehidupan pribadi, melainkan ketika terjadi benturan, tugas yang menyangkut kepentingan masyarakat dan organisasi didahulukan, dan urusan pribadi diatur ulang dengan cara yang tidak merugikan pekerjaan. Pegawai profesional juga tetap fokus meskipun ada gangguan, menyelesaikan pekerjaan sampai tuntas, dan berani bertanggung jawab atas hasil kerjanya, termasuk mengakui kesalahan dan memperbaikinya.',
                    'Soal-soal aspek ini biasanya menghadirkan gangguan atau pilihan yang menggoda: diajak bersantai pada jam kerja, ada acara keluarga bersamaan dengan tugas penting, pekerjaan menumpuk menjelang tenggat, atasan memberi tugas tambahan, menemukan kesalahan pada pekerjaan sendiri, atau mendapat tawaran keuntungan pribadi dari pihak luar. Opsi berskor 5 menunjukkan peserta yang tetap fokus, mengatur prioritas, bekerja tuntas, dan jujur terhadap tanggung jawabnya.',
                    'Sebaliknya, opsi yang menunda pekerjaan, pulang lebih awal tanpa izin, mengerjakan tugas asal selesai, menyembunyikan kesalahan, atau membocorkan rahasia jabatan akan berskor rendah. Profesionalisme juga mencakup kepatuhan kepada atasan selama arahannya baik dan sesuai aturan; bila arahan atasan bertentangan dengan aturan, sikap profesional adalah menyampaikan keberatan secara sopan melalui jalur yang benar, bukan membangkang secara terbuka atau justru ikut melakukan pelanggaran.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah disiplin: datang tepat waktu, menaati jam kerja dan ketentuan, serta menyelesaikan tugas sesuai tenggat. Indikator kedua adalah tanggung jawab: berani mengakui kesalahan, memperbaikinya, dan tidak menyalahkan orang lain. Indikator ketiga adalah orientasi hasil: bekerja untuk mencapai target yang bermutu, bukan sekadar menggugurkan kewajiban. Indikator keempat adalah kreativitas dan inovasi: mencari cara yang lebih baik dan efisien dalam menyelesaikan pekerjaan.',
                            'Indikator kelima adalah ketahanan terhadap gangguan: tetap fokus dan tenang menghadapi tekanan, kritik, atau keadaan yang tidak menyenangkan. Indikator keenam adalah kesediaan belajar dan menerima tantangan baru, termasuk tugas yang belum pernah dikerjakan. Indikator ketujuh adalah menjaga rahasia jabatan dan nama baik instansi. Indikator kedelapan adalah semangat berprestasi yang sehat: ingin bekerja lebih baik dari sebelumnya tanpa menjatuhkan rekan lain.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi yang kerap muncul antara lain: pekerjaan belum selesai padahal jam pulang sudah tiba, ada undangan acara pribadi pada hari tugas penting, rekan mengajak mengobrol atau bermain gawai pada jam kerja, atasan memberi tugas mendadak di luar rencana, menyadari ada kesalahan data pada laporan yang sudah terkirim, mendapat kritik keras dari atasan atau masyarakat, serta ditawari hadiah oleh pihak yang sedang mengurus izin.',
                            'Pola jawaban terbaiknya adalah mendahulukan tugas, mengatur ulang urusan pribadi, dan menyelesaikan pekerjaan dengan mutu yang baik. Misalnya saat menyadari kesalahan laporan, peserta terbaik segera melapor dan memperbaikinya sebelum menimbulkan kerugian lebih besar, bukan menyembunyikannya. Saat menerima kritik, peserta terbaik mendengarkan, mengevaluasi diri, dan memperbaiki kinerja, bukan membalas dengan emosi atau berlarut dalam kekecewaan.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya menunjukkan fokus, ketuntasan, dan tanggung jawab sekaligus. Opsi jebakan yang sering dipilih adalah opsi yang terlihat rajin tetapi tidak bertanggung jawab, misalnya lembur terus-menerus tanpa mengatur prioritas sampai hasil kerjanya justru menurun; profesionalisme menilai hasil dan pengelolaan diri, bukan sekadar lamanya bekerja. Jebakan lain adalah opsi patuh membabi buta, misalnya menjalankan perintah atasan yang jelas melanggar aturan; kepatuhan profesional selalu dibatasi oleh hukum dan etika.',
                            'Jebakan berikutnya adalah menunda pekerjaan dengan alasan menunggu suasana hati, mengerjakan tugas seadanya karena merasa tidak diawasi, dan menyalahkan keadaan atau rekan saat hasil kerja buruk. Waspadai pula opsi yang mengutamakan kepentingan pribadi dengan bungkus alasan yang terdengar wajar, misalnya meninggalkan loket layanan untuk urusan pribadi yang sebenarnya bisa dijadwalkan di luar jam kerja. Selama urusan pribadi bisa diatur ulang, opsi yang mendahulukan tugas hampir selalu lebih tinggi skornya.',
                        ],
                    ],
                    [
                        'judul' => 'Mengendalikan Diri dan Semangat Berprestasi',
                        'isi' => [
                            'Profesionalisme berkaitan erat dengan pengendalian diri. Pegawai akan menghadapi situasi yang tidak sesuai harapan: tidak mendapat penghargaan yang diinginkan, dimutasi ke tempat yang kurang disukai, atau bekerja di bawah atasan yang keras. Sikap yang dihargai adalah tetap bekerja sebaik-baiknya, menjadikan kekecewaan sebagai bahan evaluasi, dan membuktikan kemampuan melalui kinerja, bukan melalui keluhan.',
                            'Semangat berprestasi yang sehat berarti ingin mencapai hasil terbaik dan terus meningkatkan kemampuan, termasuk mengikuti pelatihan dan belajar dari rekan yang lebih berpengalaman. Kegagalan dipandang sebagai pelajaran, bukan alasan berhenti berusaha. Peserta yang menunjukkan kombinasi disiplin, daya tahan, dan kemauan belajar berkelanjutan inilah yang digambarkan oleh opsi-opsi berskor 5 pada aspek profesionalisme.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Profesionalisme',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Disiplin', 'Tepat waktu, taat ketentuan, selesai sesuai tenggat', 'Sering terlambat, menunda pekerjaan'],
                            ['Tanggung jawab', 'Mengakui dan memperbaiki kesalahan sendiri', 'Menyembunyikan kesalahan, menyalahkan rekan'],
                            ['Orientasi hasil', 'Bekerja tuntas dengan mutu yang baik', 'Asal selesai, menggugurkan kewajiban'],
                            ['Kreativitas', 'Mencari cara kerja yang lebih efektif dan inovatif', 'Selalu memakai cara lama yang tidak efisien'],
                            ['Fokus dan pengendalian diri', 'Tetap tenang dan fokus meski ada gangguan atau kritik', 'Mudah emosi, meninggalkan tugas saat kesal'],
                            ['Menjaga rahasia jabatan', 'Tidak membocorkan dokumen dan informasi internal', 'Menyebarkan rahasia instansi ke pihak luar'],
                            ['Kemauan belajar', 'Mengikuti pelatihan, menerima tantangan baru', 'Menolak tugas baru karena merasa tidak mampu'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Utamakan kepentingan pekerjaan di atas kepentingan pribadi saat terjadi benturan.',
                    'Tetap fokus dan tuntas menyelesaikan tugas meskipun ada gangguan.',
                    'Berani mengakui dan memperbaiki kesalahan, jangan menyembunyikannya.',
                    'Patuhi atasan selama arahannya sesuai aturan; sampaikan keberatan secara sopan bila melanggar.',
                    'Jaga rahasia jabatan dan terus tingkatkan kemampuan diri.',
                ],
                'jebakan' => [
                    'Terlihat rajin tetapi tidak mengatur prioritas dan hasil kerja menurun.',
                    'Patuh membabi buta pada perintah yang melanggar aturan.',
                    'Menunda pekerjaan menunggu suasana hati atau mengerjakan asal selesai.',
                    'Mendahulukan urusan pribadi yang sebenarnya bisa dijadwalkan ulang.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Anda menyadari ada kesalahan angka pada laporan yang baru saja Anda kirim ke atasan. Kesalahan itu belum diketahui siapa pun. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Membiarkannya saja karena belum ada yang tahu',
                            'Segera memberi tahu atasan, meminta maaf, dan mengirim laporan perbaikan secepatnya',
                            'Menunggu sampai atasan menemukan kesalahan itu baru mengaku',
                            'Menyalahkan rekan yang memberi data kepada Anda',
                            'Mengubah arsip laporan Anda agar terlihat tidak pernah salah',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena berani bertanggung jawab dan memperbaiki kesalahan sebelum menimbulkan kerugian. Opsi C menunggu ditegur sehingga menunjukkan tanggung jawab yang setengah hati. Opsi A membiarkan kesalahan yang bisa merugikan organisasi. Opsi D melempar kesalahan kepada rekan. Opsi E paling rendah karena memalsukan arsip demi menutupi kesalahan.',
                    ],
                    [
                        'soal' => 'Menjelang tenggat penyelesaian program, Anda diundang menghadiri acara keluarga besar di luar kota pada hari yang sama dengan hari terakhir penyelesaian pekerjaan. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Meninggalkan pekerjaan dan menghadiri acara keluarga karena keluarga lebih penting',
                            'Menyelesaikan pekerjaan lebih awal dengan mengatur jadwal dan lembur seperlunya, berkoordinasi dengan tim, lalu menghadiri acara keluarga setelah tugas tuntas atau menitipkan salam bila tidak memungkinkan',
                            'Menyerahkan seluruh pekerjaan kepada rekan tanpa penjelasan',
                            'Menghadiri acara keluarga dan menyelesaikan pekerjaan setelah tenggat lewat',
                            'Meminta tenggat program diundur agar Anda bisa pergi dengan tenang',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena mengutamakan tugas sambil tetap berusaha menghormati keluarga melalui pengaturan jadwal dan koordinasi. Opsi C melempar tanggung jawab kepada rekan. Opsi E mengorbankan kepentingan program demi urusan pribadi. Opsi A dan D meninggalkan atau melewatkan tenggat pekerjaan, sehingga skornya paling rendah.',
                    ],
                ],
                'tips' => 'Pada soal profesionalisme, pilih opsi yang tetap fokus pada pekerjaan apa pun gangguannya, tuntas, dan bertanggung jawab. Kepentingan tugas hampir selalu di atas kepentingan pribadi.',
            ],
            [
                'judul' => 'Anti Radikalisme: Menolak Kekerasan dan Menjaga Persatuan',
                'slug' => 'anti-radikalisme',
                'isi' => [
                    'Anti radikalisme adalah aspek TKP yang menilai penolakan peserta terhadap paham dan tindakan radikal yang mengancam persatuan dan kesatuan bangsa. Radikalisme dalam konteks ini adalah paham yang ingin mengubah tatanan secara drastis dengan cara kekerasan, memaksakan kehendak, dan menganggap kelompok lain sebagai musuh yang boleh disakiti. ASN sebagai perekat bangsa diharapkan menjadi garda terdepan dalam menjaga kerukunan, bukan justru ikut menyebarkan paham yang memecah belah.',
                    'Inti penilaian aspek ini adalah sikap anti kekerasan dan keberpihakan pada persatuan. Peserta diharapkan menolak ajakan kekerasan dalam bentuk apa pun, tidak ikut menyebarkan ujaran kebencian dan hoaks yang memprovokasi, berani meluruskan informasi yang menyesatkan, serta melaporkan kegiatan mencurigakan yang mengarah pada kekerasan kepada pihak berwenang. Selain itu dinilai pula kedewasaan beragama dan berbangsa: memahami ajaran agama secara mendalam dan damai, menghormati perbedaan keyakinan, dan menempatkan kepentingan bangsa di atas kepentingan golongan.',
                    'Soal-soal aspek ini biasanya bercerita tentang rekan atau warga yang menyebarkan paham kebencian, ajakan bergabung dengan kelompok yang menghalalkan kekerasan, berita provokatif yang beredar di media sosial, perusakan tempat ibadah atau fasilitas umum, serta perdebatan panas soal perbedaan keyakinan. Opsi berskor 5 menunjukkan peserta yang menolak dengan tegas tetapi tetap tenang, tidak membalas kekerasan dengan kekerasan, mengajak berdialog, menyebarkan informasi yang benar dan menenangkan, serta melibatkan pihak berwenang bila ada ancaman nyata.',
                    'Sebaliknya, opsi yang membiarkan paham kekerasan berkembang, ikut menyebarkan provokasi, atau membalas dengan kekerasan serupa akan berskor rendah. Perlu dipahami, anti radikalisme bukan berarti anti terhadap agama atau kelompok tertentu; yang ditolak adalah kekerasan dan pemaksaan kehendak, dari pihak mana pun datangnya. Sikap yang dinilai justru melindungi semua warga, termasuk kelompok minoritas, agar dapat hidup aman dan beribadah dengan tenang.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah penolakan terhadap kekerasan: tidak membenarkan kekerasan atas nama apa pun, termasuk atas nama agama, suku, atau golongan. Indikator kedua adalah pengendalian diri: tetap tenang dan tidak terpancing emosi saat menghadapi provokasi atau perbedaan pandangan yang tajam. Indikator ketiga adalah menjaga persatuan: mengutamakan kerukunan dan keutuhan NKRI di atas kepentingan kelompok.',
                            'Indikator keempat adalah penyebaran informasi yang benar: tidak meneruskan hoaks dan ujaran kebencian, berani meluruskan kabar bohong, dan membagikan pesan yang menenangkan. Indikator kelima adalah keberanian melapor: menyampaikan kegiatan mencurigakan yang mengarah pada kekerasan kepada atasan atau aparat berwenang melalui jalur yang benar. Indikator keenam adalah pemahaman yang damai: memperdalam pemahaman agama dan kebangsaan yang mengajarkan kasih sayang, toleransi, dan penghormatan terhadap sesama.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi yang kerap muncul antara lain: rekan kerja mulai sering menyampaikan ceramah kebencian terhadap kelompok lain, ada ajakan mengikuti kegiatan yang mengajarkan kekerasan, beredar video provokatif yang menyudutkan kelompok tertentu, terjadi perusakan fasilitas umum saat demonstrasi, tetangga berbeda keyakinan mendapat intimidasi, dan anak atau remaja di lingkungan mulai terpapar konten kekerasan di internet.',
                            'Pola jawaban terbaiknya adalah menolak, menenangkan, dan melaporkan bila perlu. Menghadapi rekan yang menyebarkan kebencian, misalnya, peserta terbaik tidak ikut terpengaruh, mengajaknya berdialog dengan kepala dingin, mengingatkan nilai persatuan, dan bila perilakunya mengarah pada ancaman kekerasan, melaporkannya kepada atasan atau pihak berwenang. Menghadapi video provokatif, peserta terbaik tidak meneruskannya, memeriksa kebenarannya, dan menyebarkan klarifikasi yang menenangkan.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya tegas menolak kekerasan, aktif menjaga kerukunan, dan menggunakan jalur yang benar. Opsi jebakan yang sering dipilih adalah opsi pasif yang terlihat aman, misalnya menjauhi rekan yang berpaham radikal tanpa melakukan apa pun; sikap ini melindungi diri sendiri tetapi membiarkan paham berbahaya berkembang, sehingga skornya hanya menengah. Jebakan lain adalah opsi yang membalas provokasi dengan emosi, misalnya memarahi atau mengancam balik kelompok yang berbeda; niatnya melawan radikalisme, tetapi caranya justru menambah kekerasan.',
                            'Jebakan berikutnya adalah menyebarkan ulang konten provokatif dengan alasan mengingatkan orang lain, padahal tindakan itu ikut memperluas jangkauan kebencian. Waspadai pula opsi yang membenarkan kekerasan dengan syarat tertentu, misalnya kekerasan boleh dilakukan bila kelompok kita yang disakiti terlebih dahulu. Dalam penilaian aspek ini, kekerasan tidak pernah menjadi jawaban yang benar, dan jalan yang dihargai selalu dialog, hukum, dan kerukunan.',
                        ],
                    ],
                    [
                        'judul' => 'Peran ASN sebagai Perekat Bangsa',
                        'isi' => [
                            'ASN bekerja untuk seluruh rakyat Indonesia tanpa membedakan agama, suku, dan golongan. Karena itu ASN dituntut netral, adil, dan menjadi contoh kerukunan di tengah masyarakat. Di lingkungan kerja, ASN yang baik tidak membentuk kelompok eksklusif yang memusuhi kelompok lain, tidak memakai fasilitas negara untuk menyebarkan paham tertentu, dan berani menegur dengan cara yang baik bila ada rekan yang mulai menyebarkan kebencian.',
                            'Di lingkungan masyarakat, peran itu tampak dalam kesediaan ikut menjaga keamanan perayaan agama lain, membantu warga yang menjadi korban intimidasi, dan mengedukasi keluarga serta lingkungan tentang bahaya hoaks dan paham kekerasan, terutama bagi anak dan remaja yang rentan terpapar konten radikal di internet. Keteladanan seperti inilah yang digambarkan oleh opsi-opsi berskor 5 pada aspek anti radikalisme.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Anti Radikalisme',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Anti kekerasan', 'Menolak kekerasan atas nama apa pun', 'Membenarkan kekerasan terhadap kelompok lain'],
                            ['Pengendalian diri', 'Tenang menghadapi provokasi dan perbedaan', 'Terpancing emosi, membalas dengan ancaman'],
                            ['Menjaga persatuan', 'Mengutamakan kerukunan dan keutuhan NKRI', 'Memihak golongan dan memecah belah warga'],
                            ['Informasi yang benar', 'Meluruskan hoaks, menyebarkan pesan menenangkan', 'Meneruskan ujaran kebencian dan berita provokatif'],
                            ['Keberanian melapor', 'Melaporkan ancaman kekerasan ke pihak berwenang', 'Membiarkan kegiatan berbahaya berkembang'],
                            ['Pemahaman yang damai', 'Memperdalam ajaran agama yang toleran dan penuh kasih', 'Mengikuti ajaran yang menghalalkan kekerasan'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Tolak kekerasan dan pemaksaan kehendak atas nama apa pun.',
                    'Tetap tenang dan kendalikan diri menghadapi provokasi.',
                    'Jaga persatuan dan kerukunan; lindungi semua warga termasuk kelompok minoritas.',
                    'Jangan sebarkan hoaks dan ujaran kebencian; luruskan dengan informasi yang benar.',
                    'Laporkan ancaman kekerasan kepada pihak berwenang melalui jalur yang benar.',
                ],
                'jebakan' => [
                    'Pasif menjauhi paham radikal tanpa ikut mencegah penyebarannya.',
                    'Membalas provokasi dengan emosi dan ancaman balik.',
                    'Menyebarkan ulang konten provokatif dengan alasan mengingatkan.',
                    'Membenarkan kekerasan dengan syarat tertentu.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Seorang rekan kerja mulai sering mengajak Anda mengikuti pertemuan yang mengajarkan kebencian terhadap kelompok lain dan membenarkan kekerasan. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Mengikutinya sekali saja karena penasaran',
                            'Menolak ajakan tersebut, mengingatkannya tentang pentingnya persatuan, dan bila ajakannya mengarah pada rencana kekerasan, melaporkannya kepada atasan atau pihak berwenang',
                            'Menjauhinya tanpa berkata apa pun',
                            'Merekam pertemuan itu lalu menyebarkannya ke media sosial',
                            'Mendebatnya dengan emosi di depan rekan-rekan lain',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menolak dengan tegas, mengingatkan secara baik, dan menggunakan jalur pelaporan yang benar bila ada ancaman. Opsi C melindungi diri tetapi pasif membiarkan paham berbahaya berkembang. Opsi E melawan dengan emosi yang berpotensi memicu konflik. Opsi D menyebarkan konten kebencian lebih luas. Opsi A paling rendah karena ikut masuk ke kegiatan yang mengajarkan kekerasan.',
                    ],
                    [
                        'soal' => 'Beredar video provokatif di grup warga yang menyudutkan kelompok agama tertentu dan membuat warga resah. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Meneruskan video itu ke grup lain agar warga waspada',
                            'Tidak meneruskannya, memeriksa kebenarannya, menyampaikan klarifikasi dari sumber resmi, dan mengajak warga tetap tenang serta menjaga kerukunan',
                            'Diam saja karena takut ikut terlibat',
                            'Menambah komentar yang menyalahkan kelompok tersebut',
                            'Mengajak warga mendatangi kelompok yang disudutkan untuk meminta penjelasan dengan paksa',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menghentikan penyebaran provokasi, memverifikasi informasi, dan aktif menenangkan warga. Opsi C pasif membiarkan keresahan berkembang. Opsi A ikut memperluas jangkauan konten kebencian. Opsi D memperkeruh dengan ujaran menyalahkan. Opsi E paling rendah karena mengarah pada tindakan paksa yang berpotensi kekerasan.',
                    ],
                ],
                'tips' => 'Pada soal anti radikalisme, pilih opsi yang paling anti kekerasan, paling menjaga persatuan, dan paling aktif menyebarkan informasi yang benar dan menenangkan.',
            ],
            [
                'judul' => 'Integritas dan Anti Korupsi: Gratifikasi, Konflik Kepentingan, dan Kejujuran',
                'slug' => 'integritas-anti-korupsi',
                'isi' => [
                    'Integritas adalah kesesuaian antara ucapan, tindakan, dan nilai yang dipegang, terutama kejujuran dan keberanian menolak perbuatan yang melanggar aturan. Dalam TKP, integritas tidak berdiri sebagai aspek tersendiri, tetapi menyusup ke hampir semua aspek, terutama pelayanan publik dan profesionalisme. Soal-soal integritas menguji apakah peserta tetap jujur ketika ada kesempatan berbuat curang, ada tawaran keuntungan pribadi, atau ada tekanan dari atasan dan rekan untuk ikut melanggar aturan.',
                    'Dua bentuk godaan yang paling sering diuji adalah gratifikasi dan konflik kepentingan. Gratifikasi adalah pemberian dalam arti luas, berupa uang, barang, diskon, fasilitas, atau hadiah, yang diterima pegawai terkait jabatan atau pekerjaannya. Pemberian yang berhubungan dengan jabatan dan berlawanan dengan kewajiban pada dasarnya dilarang dan wajib dilaporkan. Konflik kepentingan terjadi ketika kepentingan pribadi, keluarga, atau kelompok peserta bertabrakan dengan tugasnya, misalnya ikut menilai pengadaan yang diikuti perusahaan milik keluarga.',
                    'Inti penilaian soal integritas sederhana: peserta yang berintegritas menolak keuntungan pribadi yang tidak sah, bersikap adil dan tidak memihak, berani melaporkan pelanggaran melalui jalur yang benar, dan tetap jujur meskipun tidak ada yang mengawasi. Sebaliknya, peserta yang menerima imbalan, mendahulukan keluarga, memanipulasi data, atau ikut-ikutan perbuatan curang karena semua orang melakukannya akan memperoleh skor rendah, seberapa pun sopan bungkus alasannya.',
                    'Banyak peserta terkecoh oleh opsi yang membungkus pelanggaran dengan niat baik, misalnya menerima uang terima kasih untuk disumbangkan, atau meloloskan berkas kerabat karena kasihan. Dalam kacamata integritas, cara yang salah tetap salah meskipun tujuannya terasa mulia. Opsi berskor 5 hampir selalu menunjukkan penolakan yang sopan dan tegas, disertai penjelasan aturan dan tawaran jalan yang benar, sehingga pihak lain tetap dihargai tanpa mengorbankan kejujuran.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Indikator Perilaku yang Dinilai',
                        'isi' => [
                            'Indikator pertama adalah kejujuran: berkata dan bertindak sesuai kenyataan, tidak memanipulasi data, laporan, atau tanda tangan. Indikator kedua adalah penolakan gratifikasi: tidak meminta dan tidak menerima pemberian terkait jabatan, serta melaporkan pemberian yang terpaksa diterima melalui jalur resmi. Indikator ketiga adalah keadilan dan ketidakberpihakan: melayani dan mengambil keputusan berdasarkan ketentuan, bukan kedekatan pribadi.',
                            'Indikator keempat adalah pengelolaan konflik kepentingan: menyadari benturan kepentingan pribadi dengan tugas, menyampaikannya secara terbuka, dan mengundurkan diri dari pengambilan keputusan yang terkait. Indikator kelima adalah keberanian melapor: menyampaikan dugaan pelanggaran, pungutan liar, atau kecurangan kepada atasan atau unit pengawas melalui jalur yang benar, bukan menyebarkannya sebagai gosip. Indikator keenam adalah konsistensi: tetap berpegang pada aturan meskipun lingkungan sekitar melanggarnya dan meskipun ada tekanan untuk ikut-ikutan.',
                        ],
                    ],
                    [
                        'judul' => 'Situasi yang Sering Keluar',
                        'isi' => [
                            'Situasi yang kerap muncul antara lain: warga atau rekanan memberi amplop setelah urusannya selesai, atasan meminta peserta menandatangani dokumen yang isinya tidak benar, keluarga meminta didahulukan dalam layanan atau seleksi, rekan mengajak memanipulasi data kehadiran atau anggaran, peserta menemukan kelebihan uang pada kas yang dikelolanya, dan peserta menjadi panitia seleksi yang diikuti oleh saudaranya sendiri.',
                            'Pola jawaban terbaiknya adalah menolak dengan sopan, menjelaskan aturan, dan menawarkan jalan yang benar. Misalnya menerima amplop dari warga ditolak sambil menjelaskan bahwa pelayanan memang sudah menjadi tugas dan tidak dipungut biaya di luar ketentuan. Bila pemberian ditinggalkan begitu saja dan tidak bisa dikembalikan, langkah yang benar adalah melaporkannya kepada atasan atau unit pengendali gratifikasi, bukan memakainya atau membagikannya diam-diam.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Opsi Terbaik versus Jebakan',
                        'isi' => [
                            'Opsi terbaik biasanya tegas menolak pelanggaran, sopan dalam penyampaian, dan aktif menawarkan jalan yang benar atau melaporkan melalui jalur resmi. Opsi jebakan yang paling sering dipilih adalah menerima pemberian tetapi untuk tujuan baik, misalnya disumbangkan ke masjid atau dibagikan ke rekan; pemberian terkait jabatan tetap tidak boleh diterima meskipun niat pemakaiannya baik. Jebakan lain adalah menolak untuk diri sendiri tetapi membiarkan rekan lain menerima, padahal integritas juga menuntut kepedulian terhadap lingkungan kerja yang bersih.',
                            'Jebakan berikutnya adalah ikut melanggar karena perintah atasan atau karena semua orang melakukannya. Perintah yang melanggar aturan tidak wajib ditaati; sikap yang benar adalah menyampaikan keberatan secara sopan, meminta perintah tertulis bila perlu, dan melapor melalui jalur pengaduan yang tersedia. Waspadai pula opsi yang melaporkan pelanggaran dengan cara menyebarkannya ke media sosial terlebih dahulu; pelaporan yang benar melalui jalur resmi lebih dihargai karena melindungi proses pemeriksaan dan nama baik semua pihak.',
                        ],
                    ],
                    [
                        'judul' => 'Konflik Kepentingan dan Cara Mengelolanya',
                        'isi' => [
                            'Konflik kepentingan tidak selalu berarti peserta sudah berbuat curang; ia adalah keadaan yang berpotensi membuat keputusan tidak objektif. Contohnya peserta menjadi panitia pengadaan dan salah satu perusahaan peserta lelang adalah milik keluarganya, atau peserta menilai kinerja bawahan yang juga kerabat dekatnya. Keadaan seperti ini wajib disampaikan secara terbuka kepada atasan agar dapat diatur ulang.',
                            'Pengelolaan yang benar adalah mengungkapkan benturan kepentingan tersebut dan mengundurkan diri dari proses pengambilan keputusan yang terkait, sehingga keputusan diambil pihak lain yang netral. Menyembunyikan hubungan keluarga dan tetap ikut memutuskan, apalagi sampai mengarahkan keputusan untuk menguntungkan keluarga, adalah pelanggaran integritas yang serius. Dalam soal TKP, opsi yang secara terbuka menyampaikan konflik kepentingan dan mundur dari keputusan hampir selalu berskor tertinggi.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Indikator Perilaku Integritas dan Anti Korupsi',
                        'kolom' => ['Indikator', 'Perilaku yang dicari', 'Perilaku yang dihindari'],
                        'baris' => [
                            ['Kejujuran', 'Data dan laporan sesuai kenyataan, tidak memalsukan tanda tangan', 'Manipulasi data, laporan fiktif, tanda tangan palsu'],
                            ['Penolakan gratifikasi', 'Menolak pemberian terkait jabatan, melapor bila terpaksa diterima', 'Menerima amplop, hadiah, atau fasilitas dari pihak yang dilayani'],
                            ['Keadilan', 'Keputusan berdasarkan ketentuan untuk semua pihak', 'Mendahulukan keluarga, kenalan, atau pemberi imbalan'],
                            ['Konflik kepentingan', 'Mengungkapkan benturan kepentingan dan mundur dari keputusan', 'Menyembunyikan hubungan keluarga dan tetap ikut memutuskan'],
                            ['Keberanian melapor', 'Melaporkan pelanggaran melalui jalur resmi', 'Diam saja atau menyebarkan dugaan pelanggaran sebagai gosip'],
                            ['Konsistensi', 'Tetap taat aturan meski lingkungan melanggar', 'Ikut-ikutan curang karena semua orang melakukannya'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Tolak gratifikasi terkait jabatan dengan sopan; laporkan bila pemberian terpaksa diterima.',
                    'Bersikap adil dan tidak memihak, termasuk kepada keluarga dan kenalan sendiri.',
                    'Ungkapkan konflik kepentingan dan mundur dari keputusan yang terkait.',
                    'Jangan manipulasi data atau laporan, meskipun diperintah atasan.',
                    'Laporkan pelanggaran melalui jalur resmi, bukan lewat gosip atau media sosial.',
                ],
                'jebakan' => [
                    'Menerima pemberian untuk tujuan baik seperti disumbangkan.',
                    'Menolak untuk diri sendiri tetapi membiarkan rekan menerima imbalan.',
                    'Ikut melanggar karena perintah atasan atau karena semua orang melakukannya.',
                    'Melaporkan pelanggaran dengan menyebarkannya ke media sosial terlebih dahulu.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Setelah urusan perizinannya selesai, seorang pengusaha meninggalkan amplop berisi uang di meja Anda sambil berkata itu sekadar tanda terima kasih. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Menerimanya karena urusannya sudah selesai dan tidak ada syarat apa pun',
                            'Menolak dan mengembalikannya dengan sopan sambil menjelaskan bahwa pelayanan adalah tugas Anda dan tidak dipungut biaya di luar ketentuan; bila ia tetap meninggalkan amplop itu, Anda melaporkannya kepada atasan atau unit pengendali gratifikasi',
                            'Menerimanya lalu menyumbangkannya ke panti asuhan',
                            'Membagikannya kepada rekan-rekan satu ruangan agar adil',
                            'Menyimpannya untuk keperluan kantor tanpa memberi tahu siapa pun',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menolak gratifikasi dengan sopan, menjelaskan aturan, dan melaporkan bila pemberian tidak bisa dikembalikan. Opsi C dan D tetap menerima pemberian terkait jabatan meskipun dipakai untuk tujuan baik atau dibagi rata. Opsi E memakai pemberian tanpa pelaporan sehingga tidak transparan. Opsi A paling rendah karena menerima imbalan pribadi dari pihak yang dilayani.',
                    ],
                    [
                        'soal' => 'Anda ditunjuk menjadi panitia seleksi penerimaan pegawai, dan ternyata adik kandung Anda ikut mendaftar sebagai peserta. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Tetap menjadi panitia dan membantu adik Anda agar lolos',
                            'Tetap menjadi panitia tetapi berjanji dalam hati akan bersikap adil',
                            'Menyampaikan keadaan tersebut kepada atasan dan mengundurkan diri dari panitia agar proses seleksi tetap objektif',
                            'Menyembunyikan hubungan keluarga itu agar tidak ada yang tahu',
                            'Meminta adik Anda mengundurkan diri dari seleksi',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena mengungkapkan konflik kepentingan secara terbuka dan mundur dari pengambilan keputusan. Opsi B berniat adil tetapi benturan kepentingannya tetap ada dan tidak diungkapkan. Opsi E merugikan adik yang berhak ikut seleksi, padahal yang harus mundur adalah panitianya. Opsi D menyembunyikan benturan kepentingan. Opsi A paling rendah karena menggunakan jabatan untuk menguntungkan keluarga.',
                    ],
                ],
                'tips' => 'Pada soal integritas, jawaban terbaik hampir selalu menolak keuntungan pribadi, bersikap adil, dan menggunakan jalur resmi. Niat baik tidak membenarkan cara yang melanggar aturan.',
            ],
            [
                'judul' => 'Strategi Skor 5 dan Membedakan Opsi yang Mirip',
                'slug' => 'strategi-skor-5',
                'isi' => [
                    'Kesulitan terbesar dalam TKP bukan menemukan opsi yang baik, melainkan membedakan dua atau tiga opsi yang sama-sama terlihat baik. Penyusun soal sengaja membuat opsi-opsi yang berdekatan nilainya: ada yang baik tetapi pasif, ada yang baik tetapi hanya untuk sebagian orang, ada yang baik tetapi tidak tuntas, dan ada yang paling lengkap. Peserta yang hanya mencari opsi yang tidak buruk akan berhenti di skor 3 atau 4, sedangkan peserta yang memahami ciri opsi skor 5 dapat mengumpulkan nilai jauh di atas passing grade.',
                    'Kunci membedakan opsi yang mirip adalah membandingkan kelengkapan unsur tindakannya. Opsi skor 5 biasanya memuat rangkaian lengkap: memahami masalah, bertindak aktif, melibatkan pihak yang tepat, mematuhi aturan, dan memastikan tindak lanjut sampai masalah benar-benar selesai. Opsi skor 4 biasanya kehilangan satu unsur, misalnya bertindak tetapi tidak ada tindak lanjut, atau membantu tetapi hanya sebagian. Opsi skor 3 umumnya netral: menunggu, membiarkan, atau melakukan hal yang tidak merugikan tetapi juga tidak menyelesaikan masalah.',
                    'Perbandingan juga dapat dilakukan dari sisi siapa yang diuntungkan. Opsi yang menguntungkan masyarakat banyak atau organisasi secara keseluruhan lebih tinggi nilainya daripada opsi yang hanya menguntungkan satu orang, apalagi hanya diri sendiri. Dari sisi waktu, opsi yang menyelesaikan masalah sampai ke akar dan mencegah masalah berulang lebih tinggi daripada opsi yang hanya meredakan gejala sesaat. Dari sisi cara, opsi yang sesuai aturan dan kewenangan lebih tinggi daripada opsi yang menabrak prosedur demi kecepatan.',
                    'Strategi praktisnya adalah membaca soal sampai selesai, mengenali aspek yang diuji, lalu membaca kelima opsi sebelum memilih. Banyak peserta gugur nilainya karena berhenti pada opsi baik pertama yang ditemui, padahal opsi yang lebih lengkap ada di bawahnya. Setelah menemukan dua opsi terbaik, bandingkan keduanya dengan pertanyaan sederhana: mana yang lebih aktif, lebih tuntas, lebih adil, dan lebih sesuai aturan. Jawaban dari perbandingan itu hampir selalu menunjuk opsi berskor 5.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Ciri Opsi Skor 5 sampai Skor 1',
                        'isi' => [
                            'Opsi skor 5 berciri aktif, tuntas, bermanfaat luas, adil, dan sesuai aturan. Tindakannya nyata dan dapat dibayangkan langkah-langkahnya, bukan sekadar niat. Opsi skor 4 berciri baik dan dapat diterima, tetapi kurang lengkap: misalnya membantu tetapi tidak sampai tuntas, atau menyelesaikan masalah tetapi hanya untuk sebagian pihak. Perbedaan skor 5 dan 4 sering hanya terletak pada satu unsur tambahan seperti tindak lanjut, pelibatan pihak berwenang, atau penjelasan kepada pihak yang terdampak.',
                            'Opsi skor 3 berciri netral atau pasif: menunggu instruksi, membiarkan keadaan berjalan, atau melakukan tindakan yang tidak merugikan tetapi juga tidak menyelesaikan masalah. Opsi skor 2 berciri menghindar atau mementingkan diri: menolak membantu, melempar tanggung jawab, atau mendahulukan kenyamanan pribadi. Opsi skor 1 berciri paling bertentangan dengan nilai yang diuji: diskriminatif, menerima imbalan, membenarkan kekerasan, atau membiarkan pelanggaran yang merugikan banyak orang.',
                        ],
                    ],
                    [
                        'judul' => 'Teknik Membandingkan Dua Opsi Terbaik',
                        'isi' => [
                            'Setelah menyisihkan opsi yang jelas buruk, biasanya tersisa dua opsi yang sama-sama baik. Bandingkan keduanya dengan empat pertanyaan. Pertama, mana yang lebih aktif mengambil inisiatif, bukan menunggu orang lain? Kedua, mana yang lebih tuntas sampai ada tindak lanjut dan kepastian bagi pihak yang terdampak? Ketiga, mana yang manfaatnya lebih luas dan lebih adil bagi semua pihak? Keempat, mana yang lebih sesuai aturan, prosedur, dan kewenangan?',
                            'Contohnya pada soal warga yang kebingungan di kantor: memberi petunjuk arah adalah tindakan baik, tetapi mengantar langsung sampai ke loket tujuan lebih tuntas, sehingga skornya lebih tinggi. Pada soal rekan yang bermasalah: melaporkan ke atasan adalah tindakan yang sah, tetapi mengajak bicara terlebih dahulu lalu melaporkan bila tidak berubah lebih lengkap unsur jejaring kerjanya. Pola yang sama berlaku di semua aspek: opsi yang lebih lengkap unsur baiknya adalah pemenangnya.',
                        ],
                    ],
                    [
                        'judul' => 'Kata Kunci yang Perlu Diwaspadai',
                        'isi' => [
                            'Beberapa kata dalam opsi hampir selalu menandakan skor rendah, antara lain membiarkan, menolak, menyuruh pulang, memarahi, menyalahkan, mengabaikan, dan menunggu saja. Kata-kata yang menandakan skor menengah antara lain meminta maaf tanpa solusi, menenangkan tanpa tindakan, dan menyerahkan sepenuhnya kepada pihak lain. Sebaliknya, kata-kata seperti menjelaskan, membantu sampai selesai, mencatat untuk ditindaklanjuti, mengajak berdiskusi, memeriksa kebenaran, dan melaporkan melalui jalur resmi sering menandakan skor tinggi.',
                            'Namun, kata kunci tidak boleh dipakai membabi buta. Opsi yang panjang tidak selalu berskor 5; ada opsi panjang yang isinya justru melanggar aturan. Opsi yang terdengar tegas juga belum tentu benar bila ketegasannya tidak disertai empati dan penjelasan. Gunakan kata kunci sebagai petunjuk awal, lalu tetap uji isi tindakannya dengan empat pertanyaan perbandingan tadi sebelum memutuskan jawaban.',
                        ],
                    ],
                    [
                        'judul' => 'Konsistensi Jawaban Antarsoal',
                        'isi' => [
                            'Dalam satu paket TKP sering ada beberapa soal yang menguji nilai yang sama dengan situasi berbeda. Jawaban peserta sebaiknya konsisten menunjukkan karakter yang sama: selalu mengutamakan masyarakat, selalu menolak imbalan, selalu toleran, dan selalu bertanggung jawab. Bila pada satu soal peserta memilih opsi yang sangat peduli, tetapi pada soal serupa memilih opsi yang acuh, nilai totalnya akan tertahan di tengah dan karakter yang tergambar menjadi tidak meyakinkan.',
                            'Konsistensi ini bukan berarti menghafal pola huruf jawaban, melainkan memegang prinsip yang sama pada setiap soal. Prinsipnya sederhana: bayangkan diri sebagai ASN ideal yang melayani, bekerja sama, toleran, cakap teknologi, profesional, dan anti kekerasan, lalu pilih tindakan yang akan dilakukan ASN ideal tersebut. Dengan pegangan yang sama, jawaban antarsoal akan konsisten dengan sendirinya.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Ciri Opsi pada Setiap Tingkat Skor',
                        'kolom' => ['Skor', 'Ciri utama', 'Contoh bunyi opsi'],
                        'baris' => [
                            ['5', 'Aktif, tuntas, bermanfaat luas, adil, sesuai aturan, ada tindak lanjut', 'Menjelaskan, membantu sampai selesai, mencatat dan menindaklanjuti'],
                            ['4', 'Baik dan dapat diterima, tetapi kurang lengkap atau manfaatnya lebih sempit', 'Membantu sebagian, memberi petunjuk tanpa memastikan tuntas'],
                            ['3', 'Netral atau pasif, tidak merugikan tetapi tidak menyelesaikan masalah', 'Menunggu instruksi, membiarkan, meminta maaf tanpa solusi'],
                            ['2', 'Menghindar atau mementingkan diri, melempar tanggung jawab', 'Menolak membantu, menyuruh bertanya ke petugas lain'],
                            ['1', 'Paling bertentangan dengan nilai yang diuji', 'Diskriminatif, menerima imbalan, membenarkan kekerasan'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Baca kelima opsi sebelum memilih; jangan berhenti pada opsi baik pertama.',
                    'Bandingkan dua opsi terbaik: lebih aktif, lebih tuntas, lebih luas manfaatnya, lebih sesuai aturan.',
                    'Opsi skor 5 biasanya paling lengkap unsur tindakannya, termasuk tindak lanjut.',
                    'Waspadai kata membiarkan, menolak, menyalahkan, dan menunggu saja.',
                    'Jaga konsistensi karakter antarsoal yang menguji nilai yang sama.',
                ],
                'jebakan' => [
                    'Berhenti pada opsi baik pertama tanpa membaca opsi di bawahnya.',
                    'Menganggap opsi terpanjang pasti berskor 5.',
                    'Memilih opsi tegas tanpa empati atau opsi ramah tanpa solusi.',
                    'Menjawab tidak konsisten pada soal-soal yang menguji nilai yang sama.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Seorang warga mengeluh karena pengurusan dokumennya sudah tiga kali bolak-balik dan belum selesai. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Meminta maaf atas ketidaknyamanannya dan memintanya bersabar menunggu',
                            'Mendengarkan keluhannya, memeriksa berkas dan penyebab keterlambatannya, menjelaskan keadaan sebenarnya, membantu melengkapi kekurangannya, dan memberi kepastian waktu selesai beserta kontak yang bisa dihubungi',
                            'Menyuruhnya mengadu ke unit pengaduan di gedung sebelah',
                            'Menjelaskan bahwa keterlambatan adalah hal biasa dan semua warga mengalaminya',
                            'Memintanya datang lagi minggu depan untuk memeriksa perkembangannya',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena lengkap: mendengarkan, memeriksa penyebab, menjelaskan, membantu, dan memberi kepastian tindak lanjut. Opsi A ramah tetapi hanya meminta maaf tanpa solusi sehingga skornya menengah. Opsi E menunda tanpa kepastian. Opsi C melempar warga ke unit lain. Opsi D paling rendah karena meremehkan keluhan warga dan menganggap keterlambatan sebagai hal wajar.',
                    ],
                    [
                        'soal' => 'Anda menemukan rekan kerja menggunakan komputer kantor untuk mengunduh film bajakan pada jam kerja. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Ikut menonton karena semua rekan juga melakukannya',
                            'Diam saja karena bukan urusan Anda',
                            'Mengingatkannya secara baik-baik bahwa perbuatan itu melanggar aturan dan mengganggu pekerjaan, mengajaknya kembali fokus bekerja, dan bila terus berulang menyampaikannya kepada atasan',
                            'Melaporkannya langsung kepada atasan agar segera diberi sanksi berat',
                            'Menyebarkan perbuatannya kepada rekan-rekan lain agar ia malu',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Opsi C berskor 5 karena menegur secara baik, mengajak kembali bekerja, dan menjadikan atasan sebagai langkah lanjutan. Opsi D sah tetapi melompat ke sanksi tanpa teguran personal sehingga unsur jejaring kerjanya kurang lengkap. Opsi B pasif membiarkan pelanggaran. Opsi E mempermalukan rekan dan merusak hubungan kerja. Opsi A paling rendah karena ikut melakukan pelanggaran.',
                    ],
                ],
                'tips' => 'Latih diri membandingkan dua opsi terbaik pada setiap soal latihan, dan sebutkan alasan mengapa satu opsi lebih lengkap dari yang lain. Kebiasaan ini yang membedakan nilai 160-an dengan nilai 190-an.',
            ],
            [
                'judul' => 'Manajemen Waktu dan Kesalahan Umum Peserta TKP',
                'slug' => 'manajemen-waktu-kesalahan-umum',
                'isi' => [
                    'TKP dikerjakan dalam satu rangkaian waktu Seleksi Kompetensi Dasar bersama TWK dan TIU, sehingga pengaturan waktu sangat menentukan. Total soal SKD adalah 110 soal yang terdiri atas 30 soal TWK, 35 soal TIU, dan 45 soal TKP, dengan waktu pengerjaan keseluruhan 100 menit. Artinya, rata-rata peserta hanya punya waktu kurang dari satu menit untuk setiap soal. TKP yang soalnya berupa cerita situasi dengan lima opsi panjang dapat menyita waktu bila peserta membaca berulang-ulang tanpa strategi.',
                    'Kabar baiknya, soal TKP tidak membutuhkan hitungan dan tidak menuntut hafalan, sehingga sebenarnya dapat dikerjakan relatif cepat bila peserta sudah memegang prinsip memilih opsi terbaik. Target yang masuk akal adalah menyelesaikan setiap soal TKP dalam waktu sekitar 30 sampai 45 detik: baca situasi, kenali aspeknya, baca kelima opsi, bandingkan dua yang terbaik, lalu pilih. Dengan ritme itu, 45 soal TKP selesai dalam waktu sekitar 25 sampai 35 menit, menyisakan waktu yang cukup untuk TWK dan TIU yang lebih menuntut ketelitian.',
                    'Kesalahan umum peserta dalam TKP sebenarnya bukan karena tidak tahu nilai yang benar, melainkan karena kebiasaan menjawab yang keliru: menjawab berdasarkan selera pribadi, memilih opsi yang paling nyaman, terlalu lama menimbang satu soal, mengubah jawaban yang sudah benar karena ragu, dan mengosongkan soal yang membingungkan. Padahal jawaban kosong bernilai 0, sedangkan opsi apa pun yang dipilih minimal bernilai 1 dan berpeluang bernilai lebih tinggi.',
                    'Bab ini membahas cara mengatur waktu pengerjaan, urutan mengerjakan soal, dan kesalahan-kesalahan umum yang membuat nilai TKP peserta tertahan di bawah passing grade, beserta cara menghindarinya melalui latihan yang terukur. Dengan strategi waktu yang baik dan kebiasaan menjawab yang benar, TKP justru dapat menjadi penyumbang nilai terbesar dalam SKD karena skor maksimalnya paling tinggi di antara ketiga tes.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Mengatur Waktu dan Urutan Pengerjaan',
                        'isi' => [
                            'Ada beberapa strategi urutan yang dapat dipilih sesuai kekuatan masing-masing peserta. Sebagian peserta mengerjakan TKP terlebih dahulu karena soalnya tidak membutuhkan hitungan, sehingga pikiran masih segar untuk membaca situasi dengan teliti dan nilai besar dapat diamankan lebih awal. Sebagian lain mengerjakan TWK dan TIU terlebih dahulu lalu menutup dengan TKP. Apa pun urutannya, yang penting peserta menetapkan batas waktu untuk setiap bagian dan tidak membiarkan satu bagian menghabiskan waktu bagian lain.',
                            'Di dalam TKP sendiri, jangan terpaku pada satu soal yang membingungkan. Bila dalam waktu sekitar satu menit belum menemukan opsi terbaik, tandai soal itu, pilih jawaban sementara yang paling masuk akal, lalu lanjut ke soal berikutnya. Soal yang ditandai dapat ditinjau kembali bila masih ada sisa waktu di akhir. Cara ini mencegah peserta kehilangan banyak soal mudah di belakang hanya karena satu soal sulit di depan.',
                        ],
                    ],
                    [
                        'judul' => 'Kesalahan Umum yang Membuat Nilai Tertahan',
                        'isi' => [
                            'Kesalahan pertama adalah menjawab sebagai pribadi biasa, bukan sebagai ASN ideal. Peserta memilih tindakan yang biasa ia lakukan sehari-hari, padahal yang dinilai adalah perilaku aparatur yang melayani masyarakat. Kesalahan kedua adalah memilih opsi yang paling nyaman dan aman untuk diri sendiri, misalnya menghindari konflik atau menolak tugas tambahan, yang umumnya berskor 2 atau 3. Kesalahan ketiga adalah memilih opsi yang terdengar paling mulia tetapi melanggar aturan atau tidak realistis.',
                            'Kesalahan keempat adalah membaca opsi secara tidak lengkap dan berhenti pada opsi baik pertama. Kesalahan kelima adalah terlalu sering memilih opsi netral yang pasif karena terasa aman, padahal kumpulan skor 3 tidak akan mencapai passing grade 166. Kesalahan keenam adalah mengubah jawaban berkali-kali karena ragu tanpa alasan baru. Kesalahan ketujuh adalah mengosongkan jawaban, yang pasti bernilai 0, padahal tidak ada pengurangan nilai untuk jawaban apa pun.',
                        ],
                    ],
                    [
                        'judul' => 'Cara Berlatih yang Efektif',
                        'isi' => [
                            'Latihan TKP yang efektif bukan sekadar mengerjakan soal sebanyak-banyaknya, melainkan membedah alasan di balik skor setiap opsi. Setelah mengerjakan satu paket soal, periksa soal-soal yang jawabannya belum berskor 5, lalu tanyakan unsur apa yang kurang dari opsi pilihan Anda: apakah kurang aktif, kurang tuntas, kurang adil, atau kurang sesuai aturan. Pola kekurangan yang berulang menunjukkan aspek atau kebiasaan yang perlu diperbaiki.',
                            'Latihan juga sebaiknya dilakukan dengan pengatur waktu agar ritme 30 sampai 45 detik per soal terbentuk. Catat waktu pengerjaan dan nilai setiap paket latihan untuk melihat perkembangan. Selain itu, biasakan membaca situasi soal dengan cepat tetapi teliti: perhatikan siapa yang terlibat, apa masalahnya, dan aspek apa yang diuji, karena tiga hal itu menentukan indikator perilaku yang dicari.',
                        ],
                    ],
                    [
                        'judul' => 'Menjaga Kondisi dan Ketenangan Saat Ujian',
                        'isi' => [
                            'Kondisi fisik dan ketenangan sangat memengaruhi kualitas jawaban TKP, karena soal-soalnya menuntut empati dan pertimbangan yang jernih. Peserta yang panik cenderung memilih opsi yang emosional atau menghindar. Tarik napas, baca soal dengan tenang, dan ingat pegangan utamanya: utamakan masyarakat, bertindak aktif dan tuntas, patuhi aturan, jaga kerukunan, dan tolak kekerasan serta imbalan.',
                            'Bila menemui soal yang situasinya terasa asing, jangan panik. Hampir semua soal TKP dapat dijawab dengan prinsip umum yang sama meskipun situasinya baru. Pilih opsi yang paling bermanfaat bagi banyak orang, paling menyelesaikan masalah, dan paling sesuai aturan. Di akhir waktu, pastikan tidak ada soal yang kosong, karena setiap jawaban kosong adalah poin yang terbuang percuma.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Kesalahan Umum Peserta TKP dan Cara Menghindarinya',
                        'kolom' => ['Kesalahan umum', 'Akibatnya', 'Cara menghindari'],
                        'baris' => [
                            ['Menjawab sebagai pribadi biasa', 'Pilihan tidak sesuai profil ASN yang dinilai', 'Bayangkan diri sebagai ASN ideal yang sedang bertugas'],
                            ['Memilih opsi paling nyaman untuk diri sendiri', 'Skor berhenti di 2 atau 3', 'Utamakan kepentingan masyarakat dan organisasi'],
                            ['Memilih opsi mulia yang melanggar aturan', 'Skor rendah meski niatnya baik', 'Pastikan tindakan tetap sesuai prosedur dan kewenangan'],
                            ['Berhenti pada opsi baik pertama', 'Kehilangan opsi yang lebih lengkap di bawahnya', 'Baca kelima opsi sebelum memilih'],
                            ['Terlalu sering memilih opsi pasif', 'Total nilai di bawah passing grade 166', 'Pilih tindakan aktif dan tuntas'],
                            ['Terpaku pada satu soal sulit', 'Soal mudah di belakang tidak terkerjakan', 'Tandai, jawab sementara, lanjut, tinjau di akhir'],
                            ['Mengosongkan jawaban', 'Skor 0 untuk soal tersebut', 'Selalu pilih opsi paling masuk akal, tidak ada minus'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'SKD berisi 110 soal dalam 100 menit; targetkan TKP selesai 30 sampai 45 detik per soal.',
                    'Tetapkan batas waktu tiap bagian dan jangan terpaku pada satu soal sulit.',
                    'Jawaban kosong bernilai 0 dan tidak ada pengurangan nilai, jadi jangan kosongkan soal.',
                    'Jawab sebagai ASN ideal, bukan berdasarkan selera atau kenyamanan pribadi.',
                    'Bedah alasan skor pada latihan untuk menemukan pola kekurangan diri.',
                ],
                'jebakan' => [
                    'Menghabiskan waktu terlalu lama menimbang satu soal TKP.',
                    'Mengubah jawaban yang sudah tepat hanya karena ragu tanpa alasan baru.',
                    'Memilih opsi pasif yang terasa aman secara berulang-ulang.',
                    'Mengosongkan soal yang membingungkan padahal tidak ada nilai minus.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Waktu ujian tinggal sedikit dan masih ada beberapa soal yang belum Anda kerjakan, termasuk satu soal TKP yang opsinya terasa sama-sama baik. Sikap Anda yang paling tepat adalah …',
                        'opsi' => [
                            'Mengosongkan soal itu karena ragu',
                            'Memilih opsi yang paling aktif, tuntas, dan sesuai aturan berdasarkan perbandingan cepat, lalu melanjutkan ke soal berikutnya',
                            'Menghabiskan sisa waktu untuk menimbang soal itu sampai yakin',
                            'Memilih opsi pertama yang terlihat baik tanpa membaca opsi lain',
                            'Menyerah dan berhenti mengerjakan soal yang tersisa',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena menggunakan prinsip perbandingan opsi secara cepat dan menjaga waktu untuk soal lain. Opsi D berisiko melewatkan opsi yang lebih lengkap. Opsi C mengorbankan banyak soal lain demi satu soal. Opsi A membuat soal bernilai 0 padahal tidak ada pengurangan nilai. Opsi E paling rendah karena menyerah sebelum waktu habis.',
                    ],
                    [
                        'soal' => 'Dalam latihan tryout, nilai TKP Anda selalu berada di kisaran 150-an. Langkah perbaikan yang paling tepat adalah …',
                        'opsi' => [
                            'Berhenti berlatih TKP karena merasa sudah maksimal',
                            'Membaca kembali soal-soal yang belum berskor 5, mencari unsur yang kurang dari pilihan Anda, lalu berlatih lagi dengan pengatur waktu',
                            'Menghafal huruf jawaban soal-soal latihan',
                            'Berlatih tanpa memperhatikan waktu agar lebih santai',
                            'Menyalahkan soal yang dianggap terlalu sulit',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Opsi B berskor 5 karena mengevaluasi pola kekurangan dan berlatih secara terukur, yang merupakan cara paling efektif menaikkan nilai. Opsi D tidak melatih ritme waktu ujian. Opsi C menghafal huruf tidak membantu menghadapi soal baru. Opsi A dan E menyerah serta menyalahkan keadaan, sehingga tidak ada perbaikan yang terjadi.',
                    ],
                ],
                'tips' => 'Jadikan TKP penyumbang nilai terbesar: kerjakan dengan ritme cepat dan konsisten, jangan kosongkan soal, dan selalu pilih tindakan ASN ideal yang aktif, tuntas, adil, dan sesuai aturan.',
            ],
        ];
    }
}
