<?php

namespace App\Support\Materi;

/**
 * Data materi belajar TIU (Tes Intelegensia Umum) CATCPNS.
 *
 * Setiap bab berisi: judul, slug, isi (paragraf pembuka), subbab
 * (judul + paragraf), tabel rumus ringkas, gambar pendukung,
 * poin_penting, jebakan, contoh_soal_list (soal, lima opsi,
 * kunci A-E, pembahasan langkah demi langkah), dan tips.
 *
 * Seluruh penjelasan dan contoh soal ditulis dengan bahasa dan
 * angka sendiri untuk keperluan belajar.
 */
class TiuMateri
{
    public static function bab(): array
    {
        return [
            [
                'judul' => 'Sinonim dan Antonim: Strategi Menguasai Kosakata',
                'slug' => 'sinonim-antonim',
                'isi' => [
                    'Bagian verbal TIU membuka tes dengan soal yang tampak sederhana: mencari persamaan arti (sinonim) atau lawan arti (antonim) dari sebuah kata. Kata yang diuji umumnya bukan kata percakapan sehari-hari, melainkan kata serapan dari bahasa asing, kata baku yang jarang dipakai, atau kata lama yang masih hidup dalam tulisan resmi. Contohnya mumpuni yang berarti mampu atau ahli, kendala yang berarti hambatan, dan lugas yang berarti jelas serta tegas. Karena jawabannya bergantung pada penguasaan kosakata, bab ini tidak bisa dikerjakan hanya dengan logika; ia menuntut perbendaharaan kata yang dibangun sedikit demi sedikit lewat membaca dan mencatat.',
                    'Kabar baiknya, kosakata yang diuji berputar pada kelompok kata yang itu-itu saja. Kata seperti cermat, saksama, ringkas, padat, kendala, upaya, dampak, dan cakap muncul berulang dalam berbagai variasi soal latihan. Artinya, menghafal daftar kata yang paling sering keluar memberi hasil yang jauh lebih besar daripada membaca kamus dari A sampai Z. Strategi yang efektif adalah mempelajari daftar tersebut beserta lawan katanya sekaligus, karena satu kata yang sama bisa ditanyakan sebagai sinonim pada satu soal dan sebagai antonim pada soal lain.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Cara Menjawab Saat Arti Kata Tidak Diketahui',
                        'isi' => [
                            'Tidak semua kata akan dikenal, dan itu wajar. Langkah pertama adalah membedah kata dari imbuhan dan akar katanya. Kata berimbuhan pe-...-an biasanya menunjukkan proses atau hal, sedangkan awalan anti-, non-, dan tidak membalik makna. Kata dwifungsi dapat ditebak dari dwi yang berarti dua dan fungsi yang berarti kegunaan, sehingga artinya memiliki dua kegunaan. Kata prabayar ditebak dari pra yang berarti sebelum, sehingga artinya dibayar sebelum dipakai. Pecahan kata serapan seperti auto (sendiri), tele (jauh), dan mikro (kecil) juga sangat membantu menebak arti kata majemuk yang belum pernah ditemui.',
                            'Langkah kedua adalah eliminasi. Dari lima opsi, biasanya dua atau tiga opsi jelas tidak berhubungan dengan kata soal, misalnya kata sifat dipasangkan dengan kata benda yang tidak sekelas. Buang opsi yang kelas katanya berbeda atau yang maknanya bertolak belakang dengan dugaan awal. Setelah tersisa dua opsi yang mirip, pilih yang maknanya paling dekat, karena dalam soal sinonim sering kali tidak ada kata yang artinya persis sama seratus persen; yang dicari adalah padanan terdekat. Jangan terpaku terlalu lama: soal verbal idealnya selesai dalam waktu kurang dari setengah menit.',
                        ],
                    ],
                    [
                        'judul' => 'Kata Bermakna Ganda dan Konteks',
                        'isi' => [
                            'Sebagian kata memiliki lebih dari satu arti, dan pembuat soal senang memanfaatkan hal ini. Kata bisa dapat berarti dapat atau mampu, tetapi juga berarti racun ular. Kata bulan dapat berarti satelit bumi atau satuan waktu. Kata kepala dapat berarti bagian tubuh atau pemimpin. Bila kata soal berdiri sendiri tanpa kalimat, arti yang dipakai adalah arti yang paling umum atau arti pertama dalam kamus. Bila kata itu berada di dalam kalimat, konteks kalimatlah yang menentukan arti mana yang dimaksud, jadi bacalah kalimatnya secara utuh sebelum melihat opsi.',
                            'Jebakan lain adalah kata yang bunyi atau tulisannya mirip tetapi artinya jauh berbeda. Contohnya efektif yang berarti berhasil guna dan efisien yang berarti hemat sumber daya; keduanya sering tertukar. Contoh lain adalah formal dan format, atau massa dan masa. Membaca opsi dengan tergesa-gesa membuat mata mudah tertipu kemiripan huruf. Karena itu, biasakan membaca kata soal dan kelima opsi satu per satu secara perlahan, walau hanya beberapa detik, sebelum menentukan jawaban.',
                        ],
                    ],
                    [
                        'judul' => 'Antonim: Lawan Kata yang Sebenarnya',
                        'isi' => [
                            'Soal antonim menuntut lawan kata yang benar-benar berlawanan, bukan sekadar kata yang berbeda. Lawan kata tinggi untuk bangunan adalah rendah, sedangkan lawan kata tinggi untuk orang adalah pendek. Lawan kata naik adalah turun, lawan kata masuk adalah keluar, dan lawan kata ekspansi atau perluasan adalah penyusutan. Perhatikan konteks benda atau hal yang dibicarakan, karena satu kata sifat dapat memiliki lawan yang berbeda tergantung pasangannya.',
                            'Kesalahan yang sering terjadi adalah memilih sinonim padahal soal menanyakan antonim, terutama karena terburu-buru dan mata hanya menangkap kata yang terasa akrab. Biasakan melingkari atau menegaskan dalam hati kata perintah soal: persamaan atau lawan. Kesalahan lain adalah memilih kata yang hanya berlawanan sebagian, misalnya lawan kata rajin dipilih santai, padahal lawan yang tepat adalah malas. Santai adalah keadaan, sedangkan malas adalah sifat yang berlawanan langsung dengan rajin.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Kata yang Sering Keluar Beserta Sinonim dan Antonimnya',
                        'kolom' => ['Kata', 'Sinonim', 'Antonim'],
                        'baris' => [
                            ['Mumpuni', 'Mampu, ahli, cakap', 'Tidak mampu'],
                            ['Kendala', 'Hambatan, halangan', 'Kemudahan, kelancaran'],
                            ['Cermat', 'Teliti, saksama', 'Ceroboh, lalai'],
                            ['Lugas', 'Jelas dan tegas', 'Bertele-tele, samar'],
                            ['Ringkas', 'Singkat, padat', 'Panjang lebar'],
                            ['Ekspansi', 'Perluasan, pengembangan', 'Penyusutan, pengurangan'],
                            ['Upaya', 'Usaha, ikhtiar', 'Pengabaian'],
                            ['Dampak', 'Akibat, pengaruh', 'Penyebab, pemicu'],
                            ['Cakap', 'Pandai, terampil', 'Bodoh, tidak terampil'],
                            ['Saksama', 'Teliti, cermat', 'Sembarangan'],
                            ['Giat', 'Rajin, bersemangat', 'Malas, lesu'],
                            ['Kokoh', 'Kuat, teguh', 'Rapuh, goyah'],
                            ['Luwes', 'Fleksibel, mudah menyesuaikan', 'Kaku'],
                            ['Tenggat', 'Batas waktu', 'Tanpa batas'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Sinonim berarti persamaan arti; antonim berarti lawan arti. Pastikan membaca perintah soal.',
                    'Kata yang diuji berputar pada kelompok yang sama, jadi hafalkan daftar kata yang sering keluar.',
                    'Bila arti kata tidak diketahui, bedah imbuhan dan akar katanya, lalu eliminasi opsi yang tidak sekelas.',
                    'Pilih padanan terdekat; sinonim tidak selalu berarti sama persis.',
                ],
                'jebakan' => [
                    'Memilih sinonim padahal soal meminta antonim karena terburu-buru.',
                    'Tertipu kata yang bunyinya mirip, misalnya efektif dan efisien.',
                    'Memilih lawan kata yang hanya berbeda, bukan benar-benar berlawanan.',
                    'Mengabaikan konteks kalimat pada kata yang bermakna ganda.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Sinonim kata mumpuni adalah …',
                        'opsi' => ['Lemah', 'Mampu atau ahli', 'Ragu-ragu', 'Lambat', 'Biasa saja'],
                        'kunci' => 'B',
                        'pembahasan' => 'Mumpuni berarti mampu melaksanakan tugas dengan baik atau ahli di bidangnya. Jadi sinonim terdekatnya adalah mampu atau ahli (B). Opsi lain berlawanan atau tidak berhubungan dengan kemampuan.',
                    ],
                    [
                        'soal' => 'Antonim kata ekspansi adalah …',
                        'opsi' => ['Perluasan', 'Perkembangan', 'Penyusutan', 'Kemajuan', 'Pertumbuhan'],
                        'kunci' => 'C',
                        'pembahasan' => 'Ekspansi berarti perluasan atau pengembangan. Lawan katanya adalah penyusutan (C). Perluasan, perkembangan, kemajuan, dan pertumbuhan semuanya searah makna dengan ekspansi, sehingga merupakan sinonim, bukan antonim.',
                    ],
                    [
                        'soal' => 'Sinonim kata kendala adalah …',
                        'opsi' => ['Kemudahan', 'Keuntungan', 'Kesempatan', 'Kecepatan', 'Hambatan'],
                        'kunci' => 'E',
                        'pembahasan' => 'Kendala adalah hal yang menghalangi atau menghambat tercapainya sesuatu, sehingga sinonimnya adalah hambatan (E). Kemudahan justru lawan katanya.',
                    ],
                ],
                'tips' => 'Kerjakan soal verbal secepat mungkin untuk menabung waktu bagi soal hitungan. Bila sebuah kata benar-benar asing, eliminasi dua opsi yang paling tidak masuk akal, tebak dari yang tersisa, lalu lanjut. Satu soal verbal tidak layak menghabiskan lebih dari 30 detik.',
            ],
            [
                'judul' => 'Analogi Kata: Menemukan Hubungan yang Sama',
                'slug' => 'analogi-kata',
                'isi' => [
                    'Analogi kata menguji kemampuan melihat hubungan antara dua kata, lalu menemukan pasangan lain yang hubungannya sama persis. Bentuk soalnya biasanya A berbanding B sama dengan C berbanding titik-titik, atau dua pasangan kata yang harus sejajar. Banyak peserta langsung menebak kata yang terasa berhubungan dengan kata ketiga, padahal kunci soal ini bukan kedekatan topik, melainkan kesamaan jenis hubungan. Pasangan nelayan dan jaring berhubungan sebagai pekerja dan alat kerjanya; jawaban untuk petani adalah cangkul, bukan sawah, walaupun sawah jelas berhubungan dengan petani.',
                    'Langkah yang paling aman adalah menyebutkan hubungan pasangan pertama dalam satu kalimat pendek sebelum melihat opsi. Misalnya kaki berbanding sepatu dibaca sebagai anggota tubuh dan penutup atau pelindungnya. Api berbanding panas dibaca sebagai sumber dan sifat yang ditimbulkannya. Setelah kalimat hubungan itu terbentuk, uji setiap opsi dengan kalimat yang sama persis. Opsi yang membuat kalimatnya terdengar janggal atau berubah jenis hubungannya dapat langsung dibuang.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Jenis Hubungan yang Paling Sering Muncul',
                        'isi' => [
                            'Hubungan yang paling sering diuji dapat dikelompokkan menjadi beberapa jenis. Pertama, pekerja dan alat kerjanya, seperti dokter dan stetoskop atau petani dan cangkul. Kedua, pekerja dan tempat kerjanya, seperti guru dan sekolah atau hakim dan pengadilan. Ketiga, benda dan fungsinya, seperti pisau dan memotong atau payung dan melindungi dari hujan. Keempat, sebab dan akibat, seperti hujan dan basah atau api dan panas. Kelima, bagian dan keseluruhan, seperti roda dan mobil atau halaman dan buku.',
                            'Jenis berikutnya adalah benda dan sifatnya, seperti es dan dingin atau gula dan manis; bahan dan hasil olahannya, seperti kayu dan meja atau susu dan keju; induk dan anaknya, seperti sapi dan pedet atau kuda dan anak kuda; serta lawan kata, seperti besar dan kecil atau naik dan turun. Ada pula hubungan satuan dan alat ukurnya, seperti suhu dan termometer atau berat dan timbangan. Menghafal kelompok-kelompok ini membuat otak langsung mengenali pola begitu melihat pasangan kata pertama.',
                        ],
                    ],
                    [
                        'judul' => 'Urutan Hubungan Tidak Boleh Terbalik',
                        'isi' => [
                            'Kesalahan paling umum dalam analogi adalah mengabaikan urutan. Bila pasangan pertama tersusun alat lalu pengguna, pasangan kedua juga harus alat lalu pengguna. Contohnya jaring berbanding nelayan sama dengan cangkul berbanding petani; bila opsi yang tersedia adalah petani berbanding cangkul, urutannya terbalik dan opsi itu salah walaupun kata-katanya sama. Pembuat soal sengaja menyediakan opsi terbalik seperti ini untuk menjebak peserta yang hanya mencocokkan kata tanpa memperhatikan susunan.',
                            'Cara memeriksanya sederhana: bacalah kedua pasangan dengan kalimat yang sama dan arah yang sama. Kalimat jaring adalah alat yang digunakan nelayan harus sejajar dengan cangkul adalah alat yang digunakan petani. Bila kalimat kedua harus dibalik agar masuk akal, berarti hubungannya tidak sama. Prinsip yang sama berlaku untuk hubungan bagian dan keseluruhan: roda adalah bagian dari mobil, sehingga jawaban untuk halaman adalah buku, bukan sebaliknya.',
                        ],
                    ],
                    [
                        'judul' => 'Contoh Pengerjaan Langkah demi Langkah',
                        'isi' => [
                            'Misalkan soal berbunyi: GURU berbanding SEKOLAH sama dengan HAKIM berbanding titik-titik, dengan opsi palu, pengadilan, terdakwa, undang-undang, dan penjara. Langkah pertama, rumuskan hubungan pasangan pertama: guru adalah profesi yang tempat kerjanya di sekolah. Langkah kedua, terapkan pada hakim: hakim adalah profesi yang tempat kerjanya di pengadilan. Langkah ketiga, cocokkan dengan opsi: palu adalah alat, terdakwa adalah orang yang diadili, undang-undang adalah aturan, dan penjara adalah tempat menjalani hukuman. Jawaban yang tepat adalah pengadilan.',
                            'Contoh lain: API berbanding PANAS sama dengan ES berbanding titik-titik. Hubungan pasangan pertama adalah benda dan sifat khas yang ditimbulkannya, sehingga es dipasangkan dengan dingin, bukan dengan air, kulkas, atau mencair. Air adalah hasil perubahan wujud, kulkas adalah tempat menyimpan, dan mencair adalah proses. Ketiganya berhubungan dengan es, tetapi jenis hubungannya berbeda. Di sinilah letak jebakan analogi: opsi pengecoh hampir selalu berhubungan dengan kata soal, hanya saja hubungannya tidak sama.',
                            'Strategi terakhir yang mempercepat pengerjaan adalah eliminasi berdasarkan kelas kata dan arah hubungan. Bila pasangan pertama tersusun kata benda berbanding kata kerja, jawaban yang benar juga harus kata benda berbanding kata kerja; opsi yang tersusun sebaliknya dapat dibuang tanpa dipikirkan lebih jauh. Bila dua opsi masih tersisa dan sama-sama masuk akal, pilih yang hubungannya paling spesifik dan paling sejajar, karena pembuat soal merancang satu jawaban yang hubungannya persis sama dan pengecoh yang hubungannya hanya mirip. Dengan cara ini, soal analogi yang semula terasa seperti tebakan berubah menjadi penyaringan bertahap yang terkendali.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Jenis Hubungan Analogi yang Sering Keluar',
                        'kolom' => ['Jenis Hubungan', 'Contoh Pasangan'],
                        'baris' => [
                            ['Pekerja dan alat kerja', 'Nelayan : jaring, petani : cangkul'],
                            ['Pekerja dan tempat kerja', 'Guru : sekolah, hakim : pengadilan'],
                            ['Benda dan fungsi', 'Pisau : memotong, payung : melindungi'],
                            ['Sebab dan akibat', 'Api : panas, hujan : basah'],
                            ['Bagian dan keseluruhan', 'Roda : mobil, halaman : buku'],
                            ['Benda dan sifat', 'Es : dingin, gula : manis'],
                            ['Bahan dan hasil olahan', 'Kayu : meja, susu : keju'],
                            ['Alat ukur dan yang diukur', 'Termometer : suhu, timbangan : berat'],
                            ['Lawan kata', 'Besar : kecil, naik : turun'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Rumuskan hubungan pasangan pertama dalam satu kalimat sebelum melihat opsi.',
                    'Uji setiap opsi dengan kalimat hubungan yang sama dan arah yang sama.',
                    'Urutan tidak boleh terbalik: alat : pengguna harus dijawab alat : pengguna.',
                    'Opsi pengecoh biasanya berhubungan dengan kata soal tetapi jenis hubungannya berbeda.',
                ],
                'jebakan' => [
                    'Memilih kata yang sekadar berkaitan topik, bukan yang hubungannya sama.',
                    'Mengabaikan urutan sehingga memilih pasangan yang terbalik.',
                    'Mencampur hubungan tempat kerja dengan alat kerja.',
                    'Menebak dari kata ketiga tanpa merumuskan hubungan pasangan pertama.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'KAKI : SEPATU = TANGAN : …',
                        'opsi' => ['Jari', 'Sarung tangan', 'Gelang', 'Lengan', 'Kuku'],
                        'kunci' => 'B',
                        'pembahasan' => 'Hubungan pasangan pertama adalah anggota tubuh dan penutup atau pelindungnya: kaki dilindungi sepatu. Dengan kalimat yang sama, tangan dilindungi sarung tangan (B). Jari dan kuku adalah bagian tangan, gelang adalah perhiasan, dan lengan adalah bagian tubuh lain.',
                    ],
                    [
                        'soal' => 'API : PANAS = ES : …',
                        'opsi' => ['Air', 'Kulkas', 'Mencair', 'Dingin', 'Putih'],
                        'kunci' => 'D',
                        'pembahasan' => 'Hubungannya adalah benda dan sifat khas yang ditimbulkannya: api menimbulkan panas. Es menimbulkan rasa dingin (D). Air adalah hasil lelehan, kulkas tempat menyimpan, dan mencair adalah proses, sehingga jenis hubungannya berbeda.',
                    ],
                    [
                        'soal' => 'GURU : SEKOLAH = HAKIM : …',
                        'opsi' => ['Palu', 'Terdakwa', 'Pengadilan', 'Undang-undang', 'Penjara'],
                        'kunci' => 'C',
                        'pembahasan' => 'Hubungannya adalah profesi dan tempat kerjanya: guru bekerja di sekolah. Hakim bekerja di pengadilan (C). Palu adalah alat, terdakwa adalah pihak yang diadili, dan penjara adalah tempat menjalani hukuman.',
                    ],
                ],
                'tips' => 'Selalu buat kalimat hubungan terlebih dahulu, baru lihat opsi. Cara ini mengubah soal analogi dari tebakan menjadi pencocokan pola yang hampir selalu menghasilkan satu jawaban yang jelas.',
            ],
            [
                'judul' => 'Aritmetika Dasar dan Operasi Hitung Cepat',
                'slug' => 'aritmetika-dasar',
                'isi' => [
                    'Soal berhitung TIU tidak menuntut matematika tingkat tinggi, tetapi menuntut kecepatan dan ketepatan tanpa kalkulator. Materinya meliputi operasi campuran tambah, kurang, kali, bagi, pangkat, akar, pecahan, dan desimal. Peserta yang lambat biasanya bukan tidak bisa, melainkan mengerjakan dengan cara panjang seperti di sekolah dasar, padahal hampir semua soal dapat dipersingkat dengan sifat operasi, pembatalan faktor, atau pengenalan pola angka yang istimewa.',
                    'Fondasi yang wajib dikuasai adalah perkalian satu sampai sepuluh di luar kepala, kuadrat bilangan satu sampai tiga puluh, serta pecahan istimewa yang setara dengan persen dan desimal. Mengetahui bahwa 1/4 sama dengan 0,25, 1/8 sama dengan 0,125, dan 3/8 sama dengan 0,375 membuat banyak soal pecahan dan persen selesai dalam hitungan detik. Fondasi ini dilatih dengan pengulangan singkat setiap hari, bukan dengan menghafal semalam sebelum tes.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Urutan Pengerjaan Operasi Campuran',
                        'isi' => [
                            'Aturan urutan pengerjaan adalah: tanda kurung terlebih dahulu, lalu pangkat dan akar, kemudian perkalian dan pembagian dari kiri ke kanan, terakhir penjumlahan dan pengurangan dari kiri ke kanan. Contohnya 8 + 4 x 3 hasilnya 20, bukan 36, karena perkalian dikerjakan sebelum penjumlahan. Contoh lain, (8 + 4) x 3 hasilnya 36 karena tanda kurung mengubah urutan. Soal TIU sering menyelipkan operasi campuran sederhana untuk menguji ketelitian urutan ini, dan opsi pengecohnya adalah hasil dari urutan yang salah.',
                            'Perhatikan juga tanda negatif. Hasil kali atau bagi dua bilangan bertanda sama adalah positif, sedangkan berbeda tanda adalah negatif. Mengurangkan bilangan negatif sama dengan menambahkan lawannya, misalnya 10 - (-5) = 15. Pada soal yang memuat banyak tanda minus, kesalahan tanda adalah penyebab jawaban meleset yang paling sering, jadi kerjakan perlahan pada bagian bertanda dan cepat pada bagian lainnya.',
                        ],
                    ],
                    [
                        'judul' => 'Trik Perkalian dan Pembagian Cepat',
                        'isi' => [
                            'Beberapa trik yang sangat berguna antara lain: mengalikan dengan 5 sama dengan mengalikan dengan 10 lalu membagi 2; mengalikan dengan 25 sama dengan mengalikan dengan 100 lalu membagi 4; mengalikan dengan 9 sama dengan mengalikan dengan 10 lalu mengurangkan bilangan itu sendiri. Contohnya 48 x 25 = 4.800 : 4 = 1.200. Contoh lain, 37 x 9 = 370 - 37 = 333. Trik ini mengubah perkalian dua digit menjadi operasi yang jauh lebih ringan.',
                            'Sifat distributif juga mempercepat hitungan: 7 x 98 dapat dihitung sebagai 7 x (100 - 2) = 700 - 14 = 686. Untuk pembagian, sederhanakan dengan membagi pembilang dan penyebut oleh faktor yang sama, misalnya 144 : 16 disederhanakan menjadi 72 : 8 = 9. Pada perkalian pecahan, coret faktor yang sama antara pembilang dan penyebut sebelum mengalikan, agar angka yang diolah tetap kecil.',
                            'Keterampilan pendamping yang tidak kalah penting adalah estimasi atau perkiraan kasar untuk memeriksa kewajaran jawaban. Sebelum menghitung dengan teliti, bulatkan angka-angkanya: 49 x 21 kira-kira 50 x 20 = 1.000, sehingga jawaban yang jauh dari 1.000 pasti salah. Sifat genap dan ganjil juga dapat menyaring opsi dengan cepat: hasil kali dua bilangan ganjil selalu ganjil, sedangkan jumlah bilangan genap dan ganjil selalu ganjil. Bila hasil hitungan yang diperoleh berbeda sifat genap-ganjilnya dari yang seharusnya, berarti ada kesalahan hitung yang harus dicari sebelum memilih jawaban.',
                        ],
                    ],
                    [
                        'judul' => 'Pecahan, Desimal, Pangkat, dan Akar',
                        'isi' => [
                            'Menjumlahkan pecahan memerlukan penyebut yang sama. Contohnya 3/4 + 5/6 - 1/3 diubah menjadi penyebut 12 sehingga menjadi 9/12 + 10/12 - 4/12 = 15/12 = 1 1/4. Mengalikan pecahan cukup dengan mengalikan pembilang dengan pembilang dan penyebut dengan penyebut, sedangkan membagi pecahan sama dengan mengalikan dengan kebalikannya. Pecahan campuran seperti 2 1/2 sebaiknya diubah menjadi pecahan biasa 5/2 sebelum dikalikan atau dibagi.',
                            'Kuadrat dan akar yang sering muncul sebaiknya dihafal: 11 kuadrat 121, 12 kuadrat 144, 13 kuadrat 169, 15 kuadrat 225, 16 kuadrat 256, 20 kuadrat 400, dan 25 kuadrat 625. Akar dari bilangan yang bukan kuadrat sempurna dapat diperkirakan dengan mengapitnya di antara dua kuadrat terdekat; misalnya akar 50 terletak di antara 7 dan 8 karena 49 dan 64 mengapit 50. Perkiraan seperti ini cukup untuk memilih opsi yang benar pada soal perbandingan nilai.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Pecahan Istimewa yang Wajib Dihafal',
                        'kolom' => ['Pecahan', 'Desimal', 'Persen'],
                        'baris' => [
                            ['1/2', '0,5', '50%'],
                            ['1/3', '0,333...', '33,33%'],
                            ['1/4', '0,25', '25%'],
                            ['1/5', '0,2', '20%'],
                            ['1/8', '0,125', '12,5%'],
                            ['3/8', '0,375', '37,5%'],
                            ['1/6', '0,166...', '16,67%'],
                            ['1/10', '0,1', '10%'],
                            ['1/20', '0,05', '5%'],
                            ['1/25', '0,04', '4%'],
                        ],
                    ],
                    [
                        'judul' => 'Kuadrat Bilangan yang Sering Muncul',
                        'kolom' => ['Bilangan', 'Kuadrat', 'Bilangan', 'Kuadrat'],
                        'baris' => [
                            ['11', '121', '16', '256'],
                            ['12', '144', '18', '324'],
                            ['13', '169', '20', '400'],
                            ['14', '196', '25', '625'],
                            ['15', '225', '30', '900'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Urutan operasi: kurung, pangkat dan akar, kali dan bagi, tambah dan kurang.',
                    'Kali 5 sama dengan kali 10 bagi 2; kali 25 sama dengan kali 100 bagi 4.',
                    'Coret faktor yang sama sebelum mengalikan pecahan agar angka tetap kecil.',
                    'Hafalkan pecahan istimewa dan kuadrat 11 sampai 30.',
                ],
                'jebakan' => [
                    'Mengerjakan tambah sebelum kali pada operasi campuran tanpa kurung.',
                    'Salah tanda pada bilangan negatif.',
                    'Menjumlahkan pecahan dengan menjumlahkan penyebutnya.',
                    'Mengalikan angka besar padahal faktornya bisa dicoret lebih dulu.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Hasil dari (48 : 6 + 7) x 3 - 15 adalah …',
                        'opsi' => ['25', '30', '35', '40', '45'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, kerjakan dalam kurung: 48 : 6 = 8, lalu 8 + 7 = 15. Langkah 2, kalikan: 15 x 3 = 45. Langkah 3, kurangkan: 45 - 15 = 30. Jadi jawabannya 30 (B).',
                    ],
                    [
                        'soal' => 'Hasil dari 3/4 + 5/6 - 1/3 adalah …',
                        'opsi' => ['3/4', '5/6', '1', '1 1/4', '1 1/2'],
                        'kunci' => 'D',
                        'pembahasan' => 'Langkah 1, samakan penyebut menjadi 12: 3/4 = 9/12, 5/6 = 10/12, 1/3 = 4/12. Langkah 2, jumlahkan pembilang: 9 + 10 - 4 = 15, sehingga hasilnya 15/12. Langkah 3, sederhanakan: 15/12 = 5/4 = 1 1/4 (D).',
                    ],
                    [
                        'soal' => 'Hasil dari akar 144 + 7 kuadrat adalah …',
                        'opsi' => ['41', '51', '61', '71', '81'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, akar 144 = 12 karena 12 x 12 = 144. Langkah 2, 7 kuadrat = 7 x 7 = 49. Langkah 3, jumlahkan: 12 + 49 = 61. Jadi jawabannya 61 (C).',
                    ],
                ],
                'tips' => 'Latih kecepatan hitung dengan target waktu, misalnya dua puluh soal operasi campuran dalam sepuluh menit. Kecepatan berhitung adalah keterampilan otot: semakin sering dilatih dalam waktu singkat, semakin otomatis.',
            ],
            [
                'judul' => 'Persen, Untung-Rugi, Diskon, dan Bunga',
                'slug' => 'persen-untung-rugi-diskon-bunga',
                'isi' => [
                    'Persen berarti per seratus, sehingga 25 persen sama dengan 25/100 atau 0,25. Hampir semua soal persen dalam TIU berputar pada tiga pertanyaan: berapa persen suatu nilai dari nilai lain, berapa nilai setelah naik atau turun sekian persen, dan berapa nilai awal sebelum perubahan. Kunci yang menentukan benar atau salah adalah menentukan nilai yang menjadi patokan seratus persen. Persentase kenaikan selalu dihitung terhadap nilai awal, bukan nilai akhir, dan persentase untung selalu dihitung terhadap harga beli, bukan harga jual.',
                    'Cara tercepat mengerjakan soal persen adalah mengubahnya menjadi pengali desimal. Naik 20 persen berarti dikali 1,20; turun atau diskon 20 persen berarti dikali 0,80. Dengan cara ini, soal bertingkat yang tampak rumit berubah menjadi perkalian sederhana. Misalnya harga naik 10 persen lalu turun 10 persen tidak kembali ke harga semula, karena pengalinya 1,10 x 0,90 = 0,99, artinya harga akhir justru turun 1 persen dari harga awal.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Persen Dasar dan Persentase Perubahan',
                        'isi' => [
                            'Untuk mencari berapa persen A dari B, hitung A dibagi B lalu dikali 100 persen. Contohnya 45 adalah berapa persen dari 180: 45/180 = 0,25, jadi 25 persen. Untuk mencari nilai setelah perubahan, kalikan nilai awal dengan faktor pengalinya. Contohnya gaji Rp4.000.000 naik 15 persen menjadi 4.000.000 x 1,15 = Rp4.600.000. Sebaliknya, bila diketahui nilai akhir setelah naik 15 persen adalah Rp4.600.000, nilai awalnya adalah 4.600.000 : 1,15 = Rp4.000.000. Membagi dengan faktor pengali adalah cara yang benar, bukan mengurangkan 15 persen dari nilai akhir.',
                            'Persentase perubahan dihitung dengan rumus selisih dibagi nilai awal dikali 100 persen. Contohnya harga naik dari Rp80.000 menjadi Rp100.000; kenaikannya 20.000/80.000 = 25 persen, bukan 20 persen. Kesalahan memakai nilai akhir sebagai penyebut adalah jebakan yang paling sering muncul, dan opsi pengecohnya selalu disediakan. Biasakan bertanya: persen dari apa? Jawabannya hampir selalu nilai awal atau harga beli.',
                        ],
                    ],
                    [
                        'judul' => 'Untung, Rugi, Bruto, Tara, dan Neto',
                        'isi' => [
                            'Untung terjadi bila harga jual lebih besar daripada harga beli, besarnya harga jual dikurangi harga beli. Rugi adalah kebalikannya. Persentase untung atau rugi selalu dihitung terhadap harga beli. Contohnya sebuah barang dibeli Rp250.000 dan dijual Rp300.000; untungnya Rp50.000, dan persentase untungnya 50.000/250.000 = 20 persen. Bila diketahui persentase untung dan harga jual, harga beli dicari dengan membagi harga jual dengan satu ditambah persentase untungnya.',
                            'Pada soal timbangan, bruto adalah berat kotor termasuk kemasan, tara adalah berat kemasannya, dan neto adalah berat bersih isinya, dengan hubungan neto sama dengan bruto dikurangi tara. Persentase tara dihitung terhadap bruto. Contohnya sekarung beras bruto 50 kg dengan tara 2 persen; tara-nya 1 kg sehingga neto-nya 49 kg. Bila beras itu dibeli berdasarkan bruto lalu dijual berdasarkan neto, selisih berat ini ikut menentukan untung atau rugi pedagang.',
                        ],
                    ],
                    [
                        'judul' => 'Diskon Tunggal dan Diskon Bertingkat',
                        'isi' => [
                            'Diskon adalah potongan harga dari harga awal. Diskon 30 persen berarti pembeli membayar 70 persen dari harga awal, atau dikali 0,70. Diskon bertingkat, misalnya diskon 50 persen ditambah 20 persen, tidak sama dengan diskon 70 persen. Potongan kedua dihitung dari harga setelah potongan pertama, sehingga harga akhirnya adalah harga awal x 0,50 x 0,80 = 0,40 dari harga awal, yang berarti total diskonnya 60 persen. Mengalikan faktor-faktor sisa harga adalah cara yang selalu benar untuk diskon bertingkat berapa pun tingkatnya.',
                            'Contoh bertingkat: sebuah jaket seharga Rp500.000 didiskon 40 persen, lalu anggota mendapat potongan lagi 10 persen. Harga setelah diskon pertama adalah 500.000 x 0,60 = Rp300.000. Setelah potongan kedua menjadi 300.000 x 0,90 = Rp270.000. Perhatikan bahwa urutan diskon tidak memengaruhi hasil akhir karena perkalian bersifat komutatif; diskon 10 persen dulu baru 40 persen juga menghasilkan Rp270.000. Yang tidak boleh dilakukan adalah menjumlahkan persennya menjadi 50 persen lalu menghitung 500.000 x 0,50 = Rp250.000.',
                        ],
                    ],
                    [
                        'judul' => 'Bunga Tunggal',
                        'isi' => [
                            'Bunga tunggal adalah bunga yang dihitung dari pokok simpanan atau pinjaman awal dan tidak berbunga lagi. Rumusnya: bunga sama dengan pokok dikali persen bunga per tahun dikali lama waktu dalam tahun. Contohnya modal Rp2.000.000 disimpan dengan bunga 6 persen per tahun selama 8 bulan. Bunganya adalah 2.000.000 x 6/100 x 8/12 = Rp80.000, sehingga total uang setelah 8 bulan adalah Rp2.080.000. Perhatikan lama waktu harus diubah menjadi tahun: 8 bulan sama dengan 8/12 tahun.',
                            'Variasi soalnya bisa menanyakan pokok, persen bunga, atau lama waktu, dan semuanya diselesaikan dengan membalik rumus yang sama. Bila bunga yang diterima Rp80.000 dari pokok Rp2.000.000 dengan bunga 6 persen per tahun, lama simpanan adalah 80.000 dibagi (2.000.000 x 0,06) = 80.000/120.000 = 2/3 tahun atau 8 bulan. Bedakan bunga tunggal dengan bunga majemuk yang bunganya ikut berbunga; soal TIU umumnya memakai bunga tunggal kecuali dinyatakan lain.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Rumus Ringkas Persen dan Turunannya',
                        'kolom' => ['Kebutuhan', 'Rumus'],
                        'baris' => [
                            ['Persen A dari B', 'A : B x 100%'],
                            ['Nilai setelah naik p%', 'Nilai awal x (1 + p/100)'],
                            ['Nilai setelah turun p%', 'Nilai awal x (1 - p/100)'],
                            ['Persentase perubahan', 'Selisih : nilai awal x 100%'],
                            ['Persentase untung/rugi', 'Untung atau rugi : harga beli x 100%'],
                            ['Harga setelah diskon bertingkat', 'Harga awal x faktor sisa 1 x faktor sisa 2'],
                            ['Neto', 'Bruto - tara'],
                            ['Bunga tunggal', 'Pokok x persen bunga x lama waktu (tahun)'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Persen perubahan dan persen untung selalu dihitung dari nilai awal atau harga beli.',
                    'Ubah persen menjadi pengali desimal: naik 20 persen kali 1,20; diskon 20 persen kali 0,80.',
                    'Diskon bertingkat dikalikan faktor sisanya, tidak pernah dijumlahkan persennya.',
                    'Mencari nilai awal dilakukan dengan membagi nilai akhir oleh faktor pengalinya.',
                ],
                'jebakan' => [
                    'Menjumlahkan diskon bertingkat, misalnya 50 persen tambah 20 persen dianggap 70 persen.',
                    'Menghitung persen untung terhadap harga jual.',
                    'Mengurangkan persen dari nilai akhir untuk mencari nilai awal.',
                    'Lupa mengubah bulan menjadi tahun pada soal bunga.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Sebuah barang dibeli seharga Rp250.000 dan dijual seharga Rp300.000. Persentase keuntungan yang diperoleh adalah …',
                        'opsi' => ['15%', '16,67%', '20%', '25%', '50%'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, besar keuntungan = 300.000 - 250.000 = Rp50.000. Langkah 2, persentase untung dihitung terhadap harga beli: 50.000 : 250.000 = 0,20. Langkah 3, ubah ke persen: 0,20 x 100% = 20% (C). Opsi 16,67% adalah hasil bila keliru membagi dengan harga jual.',
                    ],
                    [
                        'soal' => 'Sebuah jaket seharga Rp500.000 mendapat diskon 40%, kemudian pembeli mendapat potongan lagi 10% dari harga setelah diskon. Harga yang harus dibayar adalah …',
                        'opsi' => ['Rp250.000', 'Rp260.000', 'Rp270.000', 'Rp280.000', 'Rp300.000'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, setelah diskon 40% harga menjadi 500.000 x 0,60 = Rp300.000. Langkah 2, potongan 10% berikutnya membuat harga menjadi 300.000 x 0,90 = Rp270.000 (C). Menjumlahkan diskon menjadi 50% akan menghasilkan Rp250.000, dan itu keliru karena potongan kedua dihitung dari harga yang sudah turun.',
                    ],
                    [
                        'soal' => 'Modal Rp2.000.000 disimpan di bank dengan bunga tunggal 6% per tahun. Jumlah uang setelah 8 bulan adalah …',
                        'opsi' => ['Rp2.040.000', 'Rp2.060.000', 'Rp2.080.000', 'Rp2.120.000', 'Rp2.160.000'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, ubah waktu menjadi tahun: 8 bulan = 8/12 tahun. Langkah 2, bunga = 2.000.000 x 6/100 x 8/12 = 2.000.000 x 0,04 = Rp80.000. Langkah 3, jumlah uang = 2.000.000 + 80.000 = Rp2.080.000 (C).',
                    ],
                ],
                'tips' => 'Setiap melihat kata persen, tanyakan dulu persen dari apa. Sembilan dari sepuluh kesalahan soal persen berasal dari patokan yang salah, bukan dari hitungannya.',
            ],
            [
                'judul' => 'Perbandingan dan Skala',
                'slug' => 'perbandingan-skala',
                'isi' => [
                    'Perbandingan menyatakan hubungan ukuran antara dua besaran atau lebih. Dalam TIU, soal perbandingan muncul dalam banyak bungkus: perbandingan umur, perbandingan uang, campuran bahan, pekerjaan yang dikerjakan bersama, sampai skala pada peta. Langkah pertama yang menentukan adalah mengenali jenis hubungannya. Pada perbandingan senilai, kedua besaran naik dan turun bersama-sama; pada perbandingan berbalik nilai, satu besaran naik sedangkan besaran lain turun. Salah mengenali jenisnya membuat seluruh hitungan terbalik.',
                    'Teknik dasar yang dipakai berulang-ulang adalah menuliskan perbandingan sebagai kelipatan suatu bilangan x. Perbandingan 4 berbanding 7 ditulis sebagai 4x dan 7x, lalu keterangan tambahan seperti jumlah, selisih, atau salah satu nilai dipakai untuk menentukan x. Teknik ini sederhana tetapi menyelesaikan hampir semua soal perbandingan, termasuk perbandingan tiga besaran seperti 2 berbanding 3 berbanding 5 yang ditulis 2x, 3x, dan 5x.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Perbandingan Senilai',
                        'isi' => [
                            'Perbandingan senilai terjadi bila pertambahan satu besaran diikuti pertambahan besaran lain dengan faktor yang sama. Contohnya harga barang: 3 kg gula harganya Rp45.000, maka 5 kg gula harganya 5/3 x 45.000 = Rp75.000. Contoh lain adalah jarak dan bahan bakar, jumlah barang dan total harga, serta banyaknya pekerja dan hasil pekerjaan dalam waktu yang sama. Ciri matematisnya, hasil bagi kedua besaran selalu tetap.',
                            'Cara mengerjakannya dapat memakai perkalian silang. Bila 4 liter bensin menempuh 60 km, maka jarak yang ditempuh 7 liter bensin memenuhi 4/60 = 7/jarak, sehingga jarak sama dengan 7 x 60 : 4 = 105 km. Pastikan besaran yang sejenis berada pada posisi yang sejajar sebelum mengalikan silang, karena tertukarnya posisi adalah sumber kesalahan yang paling umum pada cara ini.',
                        ],
                    ],
                    [
                        'judul' => 'Perbandingan Berbalik Nilai',
                        'isi' => [
                            'Perbandingan berbalik nilai terjadi bila pertambahan satu besaran menyebabkan pengurangan besaran lain, sedangkan hasil kali keduanya tetap. Contoh klasiknya adalah pekerja dan waktu: pekerjaan yang selesai dalam 10 hari oleh 6 pekerja akan selesai dalam 60 : 15 = 4 hari bila dikerjakan 15 pekerja, karena total beban pekerjaannya tetap 60 satuan hari-pekerja. Contoh lain adalah kecepatan dan waktu tempuh untuk jarak yang sama, serta persediaan makanan dan lama waktu menghabiskannya.',
                            'Kata kunci yang menandakan berbalik nilai adalah pekerjaan yang sama, jarak yang sama, atau persediaan yang sama. Bila jumlah pekerja bertambah tetapi pekerjaannya juga berubah, hubungannya bukan lagi berbalik nilai murni. Contoh pengerjaan: persediaan pakan cukup untuk 12 ekor sapi selama 15 hari. Bila sapinya menjadi 18 ekor, persediaan cukup selama 12 x 15 : 18 = 10 hari. Hasil kali jumlah sapi dan hari selalu tetap, yaitu 180.',
                        ],
                    ],
                    [
                        'judul' => 'Perbandingan Umur dan Skala Peta',
                        'isi' => [
                            'Soal perbandingan umur memiliki sifat khusus: selisih umur dua orang tidak pernah berubah, sedangkan perbandingannya berubah setiap tahun. Contohnya perbandingan umur A dan B sekarang 4 berbanding 7 dengan selisih 12 tahun. Tulis umur mereka 4x dan 7x; selisihnya 3x = 12 sehingga x = 4, dan umur B adalah 28 tahun. Bila soal menanyakan perbandingan beberapa tahun yang akan datang, tambahkan tahun tersebut ke masing-masing umur hasil hitungan, bukan ke perbandingannya.',
                            'Skala adalah perbandingan jarak pada peta dengan jarak sebenarnya, ditulis misalnya 1 berbanding 500.000, artinya 1 cm di peta mewakili 500.000 cm atau 5 km sebenarnya. Bila jarak dua kota di peta 7 cm, jarak sebenarnya adalah 7 x 500.000 = 3.500.000 cm = 35 km. Kesalahan yang sering terjadi adalah lupa mengubah satuan: 1 km sama dengan 100.000 cm, bukan 1.000 cm. Samakan satuan terlebih dahulu sebelum mengalikan atau membagi.',
                        ],
                    ],
                    [
                        'judul' => 'Perbandingan Kuantitatif: Membandingkan Dua Kuantitas P dan Q',
                        'isi' => [
                            'Perbandingan kuantitatif adalah jenis soal numerik yang menyajikan dua kuantitas, biasanya disebut P dan Q, lalu menanyakan hubungan keduanya: apakah P lebih besar dari Q, Q lebih besar dari P, keduanya sama, atau hubungannya tidak dapat ditentukan dari keterangan yang ada. Kuantitas itu dapat berupa hasil hitungan sederhana, misalnya P adalah 3/4 dari 120 dan Q adalah 2/3 dari 144. Cara menyelesaikannya adalah menghitung nilai masing-masing secara terpisah, lalu membandingkannya. P sama dengan 90 dan Q sama dengan 96, sehingga Q lebih besar dari P. Jangan membandingkan pecahannya saja, karena 3/4 memang lebih besar dari 2/3, tetapi bilangan yang menjadi patokannya berbeda.',
                            'Bentuk yang lebih menantang menyajikan P dan Q sebagai besaran dalam cerita atau sebagai variabel dengan syarat tertentu. Bila syaratnya memungkinkan P dan Q bertukar posisi besar-kecilnya, jawaban yang benar adalah hubungan tidak dapat ditentukan. Contohnya diketahui x lebih besar dari 2, P sama dengan x, dan Q sama dengan 5; x dapat bernilai 3 sehingga P lebih kecil, tetapi juga dapat bernilai 7 sehingga P lebih besar. Menguji dua nilai contoh yang memenuhi syarat adalah cara tercepat membuktikan bahwa hubungannya tidak dapat ditentukan. Sebaliknya, bila untuk semua nilai yang memenuhi syarat urutannya selalu sama, hubungan itu dapat ditentukan dan harus dipilih.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Membedakan Jenis Perbandingan',
                        'kolom' => ['Jenis', 'Ciri', 'Contoh'],
                        'baris' => [
                            ['Senilai', 'Keduanya naik atau turun bersama; hasil bagi tetap', 'Barang dan harga, jarak dan bensin'],
                            ['Berbalik nilai', 'Satu naik, satu turun; hasil kali tetap', 'Pekerja dan waktu, kecepatan dan waktu'],
                            ['Umur', 'Selisih tetap, perbandingan berubah', 'Umur ayah dan anak'],
                            ['Skala', 'Jarak peta berbanding jarak sebenarnya', '1 : 500.000 berarti 1 cm = 5 km'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Tentukan dulu jenisnya: senilai hasil bagi tetap, berbalik nilai hasil kali tetap.',
                    'Tulis perbandingan sebagai kelipatan x, lalu pakai keterangan jumlah atau selisih.',
                    'Selisih umur tidak berubah; tambahkan tahun ke umur, bukan ke perbandingan.',
                    'Pada skala, samakan satuan: 1 km = 100.000 cm.',
                    'Perbandingan kuantitatif: hitung nilai P dan Q masing-masing, jangan hanya membandingkan bentuknya.',
                ],
                'jebakan' => [
                    'Memakai cara senilai untuk soal pekerja dan waktu yang seharusnya berbalik nilai.',
                    'Menambahkan tahun langsung ke angka perbandingan umur.',
                    'Salah mengubah cm ke km pada soal skala.',
                    'Tertukar posisi besaran saat perkalian silang.',
                    'Memilih hubungan pasti padahal dua nilai contoh yang sah memberi urutan yang berlawanan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Perbandingan umur Ani dan Budi sekarang 4 : 7. Selisih umur mereka 12 tahun. Umur Budi sekarang adalah …',
                        'opsi' => ['16 tahun', '20 tahun', '24 tahun', '28 tahun', '32 tahun'],
                        'kunci' => 'D',
                        'pembahasan' => 'Langkah 1, misalkan umur Ani 4x dan Budi 7x. Langkah 2, selisihnya 7x - 4x = 3x = 12, sehingga x = 4. Langkah 3, umur Budi = 7 x 4 = 28 tahun (D). Sebagai pemeriksaan, umur Ani 16 tahun dan selisihnya memang 12 tahun.',
                    ],
                    [
                        'soal' => 'Suatu pekerjaan dapat diselesaikan oleh 6 pekerja dalam 10 hari. Jika pekerjaan yang sama dikerjakan oleh 15 pekerja, pekerjaan akan selesai dalam …',
                        'opsi' => ['3 hari', '4 hari', '5 hari', '6 hari', '25 hari'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, soal ini berbalik nilai karena pekerja bertambah, waktu berkurang. Langkah 2, total beban pekerjaan = 6 x 10 = 60 hari-pekerja. Langkah 3, waktu dengan 15 pekerja = 60 : 15 = 4 hari (B).',
                    ],
                    [
                        'soal' => 'Jarak dua kota pada peta adalah 7 cm. Jika skala peta 1 : 500.000, jarak sebenarnya kedua kota adalah …',
                        'opsi' => ['3,5 km', '7 km', '35 km', '70 km', '350 km'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, jarak sebenarnya = 7 x 500.000 = 3.500.000 cm. Langkah 2, ubah ke km dengan membagi 100.000: 3.500.000 : 100.000 = 35 km (C).',
                    ],
                    [
                        'soal' => 'Diketahui P = 3/4 dari 120 dan Q = 2/3 dari 144. Hubungan yang benar antara P dan Q adalah …',
                        'opsi' => [
                            'P lebih besar dari Q',
                            'Q lebih besar dari P',
                            'P sama dengan Q',
                            'Hubungan P dan Q tidak dapat ditentukan',
                            'P sama dengan dua kali Q',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, hitung P = 3/4 x 120 = 90. Langkah 2, hitung Q = 2/3 x 144 = 96. Langkah 3, karena 96 lebih besar dari 90, maka Q lebih besar dari P (B). Perhatikan bahwa pecahan 3/4 memang lebih besar dari 2/3, tetapi patokan bilangannya berbeda sehingga hasil akhirnya berbalik.',
                    ],
                ],
                'tips' => 'Sebelum menghitung, ucapkan dalam hati: kalau yang satu naik, yang lain naik atau turun? Jawaban pertanyaan itu menentukan seluruh cara pengerjaan.',
            ],
            [
                'judul' => 'Persamaan, Pertidaksamaan, dan Soal Cerita',
                'slug' => 'persamaan-pertidaksamaan-soal-cerita',
                'isi' => [
                    'Soal cerita numerik pada dasarnya adalah persamaan yang dibungkus kata-kata. Ceritanya bisa tentang umur, uang, campuran bahan, pekerjaan bersama, atau nilai ujian, tetapi rangka penyelesaiannya selalu sama: misalkan besaran yang ditanyakan sebagai x, terjemahkan setiap kalimat cerita menjadi hubungan matematika, selesaikan persamaannya, lalu periksa apakah hasilnya masuk akal terhadap cerita. Peserta yang terbiasa menuliskan pemisalan secara eksplisit jauh lebih jarang tersesat dibandingkan yang mencoba menebak-nebak di kepala.',
                    'Ada pula jalan pintas yang sah: mencoba opsi jawaban. Bila opsi berupa bilangan bulat yang mudah disubstitusikan, memasukkan opsi tengah ke dalam cerita sering lebih cepat daripada menyusun persamaan. Bila hasilnya terlalu besar, coba opsi yang lebih kecil, dan sebaliknya. Cara ini sangat berguna untuk soal umur dan soal uang, tetapi kurang cocok bila opsinya berupa pecahan atau bilangan besar yang rumit.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Persamaan Linear Satu dan Dua Variabel',
                        'isi' => [
                            'Persamaan linear satu variabel berbentuk ax + b = c dan diselesaikan dengan memindahkan suku: kurangi kedua ruas dengan b, lalu bagi dengan a. Contohnya 3x + 7 = 25 menghasilkan 3x = 18 sehingga x = 6. Aturan pindah ruas yang aman adalah setiap suku yang berpindah melewati tanda sama dengan berubah tandanya, dan setiap faktor yang berpindah berubah menjadi pembagi atau sebaliknya.',
                            'Persamaan dua variabel muncul bila ada dua besaran yang tidak diketahui, misalnya harga buku dan harga pensil. Dua keterangan menghasilkan dua persamaan yang diselesaikan dengan eliminasi atau substitusi. Contohnya harga 2 buku dan 3 pensil adalah Rp19.000, sedangkan 1 buku dan 1 pensil adalah Rp7.000. Dari persamaan kedua, harga buku sama dengan 7.000 dikurangi harga pensil; substitusi ke persamaan pertama menghasilkan harga pensil Rp5.000 dan harga buku Rp2.000. Periksa kembali: 2 x 2.000 + 3 x 5.000 = 19.000, cocok.',
                        ],
                    ],
                    [
                        'judul' => 'Soal Cerita Umur dan Campuran',
                        'isi' => [
                            'Soal umur selalu berpegang pada dua hal: umur semua orang bertambah dengan jumlah tahun yang sama, dan selisih umur tidak berubah. Contohnya umur ibu sekarang tiga kali umur anaknya, dan sepuluh tahun lagi jumlah umur mereka 76 tahun. Misalkan umur anak x, maka umur ibu 3x. Sepuluh tahun lagi umur mereka x + 10 dan 3x + 10, jumlahnya 4x + 20 = 76, sehingga 4x = 56 dan x = 14. Jadi umur anak sekarang 14 tahun dan umur ibu 42 tahun.',
                            'Soal campuran memakai prinsip rata-rata tertimbang: total nilai campuran sama dengan jumlah nilai masing-masing bahan. Contohnya kopi seharga Rp60.000 per kg dicampur kopi Rp90.000 per kg menghasilkan campuran Rp75.000 per kg sebanyak 20 kg. Karena harga campuran tepat di tengah kedua harga, jumlah kedua kopi sama banyak, yaitu masing-masing 10 kg. Bila harga campuran lebih dekat ke salah satu harga, bahan yang harganya lebih dekat itulah yang jumlahnya lebih banyak; perbandingan jumlahnya berbanding terbalik dengan selisih harganya.',
                        ],
                    ],
                    [
                        'judul' => 'Pekerjaan Bersama dan Pertidaksamaan Nilai',
                        'isi' => [
                            'Untuk pekerjaan bersama, yang dijumlahkan adalah kecepatan kerja, bukan waktu. Bila A menyelesaikan pekerjaan dalam 6 jam, kecepatan A adalah 1/6 pekerjaan per jam. Bila B menyelesaikannya dalam 3 jam, kecepatan B adalah 1/3 pekerjaan per jam. Bekerja bersama, kecepatan gabungannya 1/6 + 1/3 = 1/2 pekerjaan per jam, sehingga pekerjaan selesai dalam 2 jam. Menjumlahkan waktunya menjadi 9 jam atau merata-ratakannya menjadi 4,5 jam adalah kesalahan klasik yang opsi pengecohnya selalu disediakan.',
                            'Pertidaksamaan muncul pada soal batas, misalnya nilai minimal agar rata-rata mencapai target. Contohnya nilai empat ulangan adalah 72, 78, 80, dan 74, dan rata-rata lima ulangan harus minimal 78. Total nilai yang dibutuhkan adalah 5 x 78 = 390, sedangkan total yang sudah terkumpul 304, sehingga nilai ulangan kelima minimal 390 - 304 = 86. Perhatikan arah tanda pertidaksamaan: mengalikan atau membagi kedua ruas dengan bilangan negatif membalik arah tandanya.',
                        ],
                    ],
                    [
                        'judul' => 'Kecukupan Data: Menilai Cukup atau Tidaknya Keterangan',
                        'isi' => [
                            'Soal kecukupan data tidak menanyakan nilai jawabannya, melainkan apakah keterangan yang diberikan cukup untuk menentukan jawaban itu. Soalnya terdiri atas sebuah pertanyaan dan dua pernyataan bernomor. Pilihan jawabannya berpola tetap: pernyataan pertama saja cukup, pernyataan kedua saja cukup, keduanya bersama-sama cukup tetapi masing-masing sendiri tidak cukup, masing-masing pernyataan cukup, atau keduanya bersama-sama pun tidak cukup. Karena yang dinilai adalah kecukupan, peserta tidak perlu menyelesaikan hitungan sampai tuntas; cukup periksa apakah jawabannya dapat ditentukan secara tunggal.',
                            'Cara memeriksanya adalah menguji pernyataan pertama sendirian, lalu pernyataan kedua sendirian, dan hanya menggabungkannya bila keduanya sendiri-sendiri tidak cukup. Contohnya pertanyaan berapa umur Dina sekarang, dengan pernyataan pertama lima tahun lagi umur Dina 25 tahun dan pernyataan kedua Dina tiga tahun lebih tua dari adiknya. Pernyataan pertama saja sudah cukup karena umur Dina sekarang 20 tahun. Pernyataan kedua saja tidak cukup karena umur adiknya tidak diketahui. Jadi jawabannya adalah pernyataan pertama saja cukup. Jebakan yang sering terjadi adalah menggabungkan kedua pernyataan padahal satu pernyataan sudah cukup, atau menganggap cukup padahal masih ada lebih dari satu nilai yang memenuhi.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Pola Soal Cerita dan Cara Menyelesaikannya',
                        'kolom' => ['Jenis Soal', 'Kunci Penyelesaian'],
                        'baris' => [
                            ['Umur', 'Semua umur bertambah sama; selisih tetap'],
                            ['Campuran', 'Total nilai campuran = jumlah nilai bahan'],
                            ['Pekerjaan bersama', 'Jumlahkan kecepatan 1/waktu, bukan waktunya'],
                            ['Harga dua barang', 'Dua persamaan, eliminasi atau substitusi'],
                            ['Nilai minimal', 'Total target dikurangi total yang sudah ada'],
                            ['Uang dan kembalian', 'Misalkan harga satuan sebagai x'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Misalkan yang ditanyakan sebagai x, terjemahkan cerita, selesaikan, lalu periksa kewajaran.',
                    'Pekerjaan bersama: jumlahkan kecepatan kerja 1/waktu.',
                    'Campuran memakai rata-rata tertimbang berdasarkan jumlah masing-masing bahan.',
                    'Mencoba opsi tengah sering lebih cepat untuk soal umur dan uang.',
                    'Kecukupan data menilai cukup tidaknya keterangan, bukan nilai jawabannya.',
                ],
                'jebakan' => [
                    'Menjumlahkan waktu pengerjaan pada soal pekerjaan bersama.',
                    'Menambah tahun hanya ke satu orang pada soal umur.',
                    'Lupa membalik tanda pertidaksamaan saat dikali bilangan negatif.',
                    'Tidak memeriksa apakah jawaban masuk akal terhadap cerita.',
                    'Menggabungkan dua pernyataan padahal satu pernyataan saja sudah cukup menentukan jawaban.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Umur ibu sekarang tiga kali umur anaknya. Sepuluh tahun lagi, jumlah umur ibu dan anak adalah 76 tahun. Umur anak sekarang adalah …',
                        'opsi' => ['12 tahun', '14 tahun', '16 tahun', '18 tahun', '21 tahun'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, misalkan umur anak x, maka umur ibu 3x. Langkah 2, sepuluh tahun lagi umur mereka x + 10 dan 3x + 10, jumlahnya 4x + 20 = 76. Langkah 3, 4x = 56 sehingga x = 14. Jadi umur anak sekarang 14 tahun (B), dan umur ibu 42 tahun. Pemeriksaan: sepuluh tahun lagi 24 + 52 = 76, cocok.',
                    ],
                    [
                        'soal' => 'Kopi seharga Rp60.000 per kg dicampur dengan kopi seharga Rp90.000 per kg sehingga diperoleh 20 kg campuran seharga Rp75.000 per kg. Banyak kopi seharga Rp60.000 yang digunakan adalah …',
                        'opsi' => ['5 kg', '8 kg', '10 kg', '12 kg', '15 kg'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, misalkan kopi murah sebanyak x kg, maka kopi mahal sebanyak 20 - x kg. Langkah 2, total nilai campuran: 60.000x + 90.000(20 - x) = 75.000 x 20 = 1.500.000. Langkah 3, sederhanakan: 1.800.000 - 30.000x = 1.500.000, sehingga 30.000x = 300.000 dan x = 10 kg (C). Hasil ini masuk akal karena harga campuran tepat di tengah kedua harga.',
                    ],
                    [
                        'soal' => 'Nilai empat kali ulangan seorang siswa adalah 72, 78, 80, dan 74. Agar rata-rata lima ulangan minimal 78, nilai ulangan kelima minimal adalah …',
                        'opsi' => ['80', '82', '84', '86', '88'],
                        'kunci' => 'D',
                        'pembahasan' => 'Langkah 1, total nilai yang dibutuhkan untuk rata-rata 78 dari lima ulangan adalah 5 x 78 = 390. Langkah 2, total nilai yang sudah ada adalah 72 + 78 + 80 + 74 = 304. Langkah 3, nilai kelima minimal = 390 - 304 = 86 (D).',
                    ],
                    [
                        'soal' => 'Berapa umur Dina sekarang? Pernyataan (1): Lima tahun lagi umur Dina 25 tahun. Pernyataan (2): Dina tiga tahun lebih tua dari adiknya. Penilaian yang tepat adalah …',
                        'opsi' => [
                            'Pernyataan (1) saja cukup, pernyataan (2) saja tidak cukup',
                            'Pernyataan (2) saja cukup, pernyataan (1) saja tidak cukup',
                            'Kedua pernyataan bersama-sama cukup, tetapi masing-masing sendiri tidak cukup',
                            'Masing-masing pernyataan saja cukup',
                            'Kedua pernyataan bersama-sama pun tidak cukup',
                        ],
                        'kunci' => 'A',
                        'pembahasan' => 'Langkah 1, uji pernyataan (1) sendirian: lima tahun lagi Dina 25 tahun, sehingga sekarang Dina berumur 20 tahun; jawaban ditentukan secara tunggal, jadi pernyataan (1) cukup. Langkah 2, uji pernyataan (2) sendirian: Dina tiga tahun lebih tua dari adiknya, tetapi umur adik tidak diketahui, sehingga umur Dina belum dapat ditentukan. Langkah 3, kesimpulannya pernyataan (1) saja cukup dan pernyataan (2) saja tidak cukup (A).',
                    ],
                ],
                'tips' => 'Tuliskan pemisalan x di kertas coretan, jangan hanya di kepala. Soal cerita yang dituliskan rangkanya hampir selalu selesai dalam satu persamaan pendek.',
            ],
            [
                'judul' => 'Statistika Dasar: Mean, Median, dan Modus',
                'slug' => 'statistika-mean-median-modus',
                'isi' => [
                    'Statistika dasar dalam TIU berputar pada tiga ukuran pemusatan data: mean atau rata-rata, median atau nilai tengah, dan modus atau nilai yang paling sering muncul. Rumusnya sederhana, tetapi soalnya sering dibungkus dalam tabel, diagram batang, atau cerita tentang nilai kelas sehingga peserta harus membaca data dengan teliti terlebih dahulu. Kesalahan terbanyak pada bab ini bukan pada rumus, melainkan pada pembacaan angka dan pada tertukarnya ketiga istilah tersebut.',
                    'Mean adalah jumlah semua data dibagi banyaknya data. Median adalah nilai yang berada tepat di tengah setelah data diurutkan dari yang terkecil. Modus adalah nilai dengan frekuensi terbanyak. Ketiganya dapat bernilai sama pada data yang simetris, tetapi umumnya berbeda, dan perbedaan itulah yang diuji. Bila soal menanyakan ketiganya sekaligus, kerjakan dengan urutan yang tetap: urutkan data, cari median, cari modus, terakhir hitung mean.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Mean dan Rata-Rata Gabungan',
                        'isi' => [
                            'Mean dihitung dari total nilai dibagi banyaknya data. Contohnya nilai 70, 75, 80, 85, dan 90 berjumlah 400, dibagi 5 menghasilkan mean 80. Untuk data yang memiliki frekuensi, kalikan setiap nilai dengan frekuensinya, jumlahkan, lalu bagi dengan total frekuensi. Cara ini dipakai pada tabel nilai ulangan, misalnya nilai 60 muncul 2 kali, 70 muncul 5 kali, dan 80 muncul 3 kali; totalnya 120 + 350 + 240 = 710, dibagi 10 siswa menghasilkan mean 71.',
                            'Rata-rata gabungan dua kelompok tidak boleh dihitung dengan merata-ratakan kedua rata-ratanya, kecuali jumlah anggota kedua kelompok sama. Cara yang benar adalah kembali ke total. Contohnya kelas A berisi 15 siswa dengan rata-rata 72 dan kelas B berisi 25 siswa dengan rata-rata 80. Total nilai A adalah 15 x 72 = 1.080 dan total nilai B adalah 25 x 80 = 2.000. Rata-rata gabungannya adalah (1.080 + 2.000) : 40 = 3.080 : 40 = 77. Perhatikan hasilnya lebih dekat ke 80 karena kelas B lebih besar.',
                        ],
                    ],
                    [
                        'judul' => 'Median untuk Data Ganjil dan Genap',
                        'isi' => [
                            'Median mensyaratkan data terurut. Bila banyaknya data ganjil, median adalah nilai yang tepat di tengah; untuk 7 data, median adalah data ke-4. Contohnya data 4, 6, 9, 11, 14, 18, 20 memiliki median 11. Bila banyaknya data genap, median adalah rata-rata dua nilai tengah; untuk 6 data, median adalah rata-rata data ke-3 dan ke-4. Contohnya data 4, 6, 9, 11, 14, 18 memiliki median (9 + 11) : 2 = 10.',
                            'Dua kesalahan yang sering terjadi adalah lupa mengurutkan data dan salah menentukan posisi tengah. Data yang diberikan dalam soal hampir selalu acak, jadi mengurutkan adalah langkah wajib, bukan pilihan. Untuk data dalam tabel frekuensi, tentukan posisi tengah dari total frekuensi, lalu telusuri frekuensi kumulatif sampai posisi itu tercapai. Nilai pada baris itulah mediannya.',
                        ],
                    ],
                    [
                        'judul' => 'Modus dan Membaca Tabel serta Diagram',
                        'isi' => [
                            'Modus adalah nilai yang frekuensinya paling besar. Data dapat memiliki satu modus, dua modus bila ada dua nilai dengan frekuensi tertinggi yang sama, atau tidak memiliki modus bila semua nilai muncul sama banyak. Contohnya data 5, 7, 7, 9, 12 memiliki modus 7 karena muncul dua kali, sedangkan nilai lain muncul sekali. Pada diagram batang, modus adalah batang yang paling tinggi, dan tingginya menunjukkan frekuensi, bukan nilai datanya.',
                            'Soal yang memakai diagram menuntut kehati-hatian membaca sumbu. Perhatikan apakah sumbu tegak menunjukkan frekuensi atau nilai, dan apakah skalanya meloncat dua-dua atau lima-lima. Bacalah setiap batang dan tuliskan pasangan nilai dan frekuensinya di kertas coretan sebelum menghitung. Menyalin data menjadi daftar kecil seperti ini menghilangkan sebagian besar kesalahan baca yang menjadi jebakan utama soal statistika bergambar.',
                            'Ukuran penyebaran yang paling sederhana adalah jangkauan, yaitu selisih nilai terbesar dan nilai terkecil. Data 5, 7, 7, 9, 12 memiliki jangkauan 12 - 5 = 7. Jangkauan memberi gambaran seberapa menyebar data, tetapi sangat peka terhadap satu nilai ekstrem. Karena itu, bila sebuah data memiliki satu nilai yang jauh lebih besar atau lebih kecil dari yang lain, mean akan tertarik ke arah nilai ekstrem itu, sedangkan median hampir tidak berubah. Memahami perilaku ini membantu memilih ukuran pemusatan yang paling mewakili data pada soal yang menanyakan hal tersebut.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Tiga Ukuran Pemusatan Data',
                        'kolom' => ['Ukuran', 'Cara Mencari', 'Catatan'],
                        'baris' => [
                            ['Mean', 'Jumlah data : banyak data', 'Peka terhadap nilai ekstrem'],
                            ['Median', 'Nilai tengah data terurut', 'Genap: rata-rata dua nilai tengah'],
                            ['Modus', 'Nilai berfrekuensi terbanyak', 'Bisa lebih dari satu atau tidak ada'],
                            ['Mean gabungan', 'Total nilai semua kelompok : total anggota', 'Jangan merata-ratakan rata-rata'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Urutkan data dulu sebelum mencari median.',
                    'Mean gabungan dihitung dari total nilai dan total anggota.',
                    'Modus dilihat dari frekuensi, bukan dari besar nilainya.',
                    'Pada diagram, salin nilai dan frekuensi ke coretan sebelum menghitung.',
                ],
                'jebakan' => [
                    'Mencari median tanpa mengurutkan data.',
                    'Merata-ratakan dua rata-rata kelompok yang jumlah anggotanya berbeda.',
                    'Menyebut nilai terbesar sebagai modus.',
                    'Salah membaca skala sumbu pada diagram batang.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Data nilai lima siswa adalah 5, 7, 7, 9, dan 12. Mean, median, dan modus data tersebut berturut-turut adalah …',
                        'opsi' => ['8, 7, dan 7', '7, 7, dan 8', '8, 8, dan 7', '7, 8, dan 7', '8, 7, dan 9'],
                        'kunci' => 'A',
                        'pembahasan' => 'Langkah 1, mean = (5 + 7 + 7 + 9 + 12) : 5 = 40 : 5 = 8. Langkah 2, data sudah terurut dan nilai tengahnya adalah data ke-3, yaitu 7, jadi median 7. Langkah 3, nilai yang paling sering muncul adalah 7, jadi modus 7. Urutannya 8, 7, dan 7 (A).',
                    ],
                    [
                        'soal' => 'Kelas A berisi 15 siswa dengan rata-rata nilai 72. Kelas B berisi 25 siswa dengan rata-rata nilai 80. Rata-rata gabungan kedua kelas adalah …',
                        'opsi' => ['75', '76', '77', '78', '79'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, total nilai kelas A = 15 x 72 = 1.080. Langkah 2, total nilai kelas B = 25 x 80 = 2.000. Langkah 3, rata-rata gabungan = (1.080 + 2.000) : (15 + 25) = 3.080 : 40 = 77 (C). Merata-ratakan 72 dan 80 menjadi 76 adalah cara yang keliru karena jumlah siswa kedua kelas berbeda.',
                    ],
                    [
                        'soal' => 'Median dari data 14, 4, 18, 9, 6, dan 11 adalah …',
                        'opsi' => ['9', '10', '11', '12', '13'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, urutkan data: 4, 6, 9, 11, 14, 18. Langkah 2, banyak data genap, yaitu 6, sehingga median adalah rata-rata data ke-3 dan ke-4. Langkah 3, median = (9 + 11) : 2 = 10 (B).',
                    ],
                ],
                'tips' => 'Untuk soal statistika, tulis tiga kata di coretan: mean, median, modus, lalu isi satu per satu. Urutan tetap ini mencegah tertukarnya jawaban.',
            ],
            [
                'judul' => 'Jarak, Waktu, Kecepatan, dan Debit',
                'slug' => 'jarak-waktu-kecepatan',
                'isi' => [
                    'Hubungan dasar bab ini hanya satu: jarak sama dengan kecepatan dikali waktu. Dari hubungan itu diperoleh kecepatan sama dengan jarak dibagi waktu, dan waktu sama dengan jarak dibagi kecepatan. Kesulitan soal TIU bukan pada rumusnya, melainkan pada variasi ceritanya: dua kendaraan yang berpapasan, kendaraan yang menyusul, perjalanan pulang-pergi, keterlambatan, sampai debit air yang mengisi bak. Semua variasi itu dapat diurai kembali ke hubungan dasar yang sama.',
                    'Hal kedua yang menentukan adalah satuan. Kecepatan dapat dinyatakan dalam km per jam atau m per detik, dan mengubahnya dilakukan dengan faktor 3,6: membagi km per jam dengan 3,6 menghasilkan m per detik, mengalikan m per detik dengan 3,6 menghasilkan km per jam. Contohnya 72 km per jam sama dengan 20 m per detik. Samakan satuan jarak dan waktu sebelum menghitung, karena mencampur km dengan menit adalah sumber jawaban yang meleset jauh.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Berpapasan dan Menyusul',
                        'isi' => [
                            'Bila dua kendaraan bergerak saling mendekat, jarak di antara mereka berkurang dengan kecepatan gabungan yang merupakan jumlah kecepatan keduanya. Waktu berpapasan sama dengan jarak awal dibagi jumlah kecepatan. Contohnya dua kota berjarak 300 km; mobil dari kota pertama berkecepatan 50 km per jam dan mobil dari kota kedua 70 km per jam, bergerak saling mendekat. Waktu berpapasan adalah 300 : (50 + 70) = 300 : 120 = 2,5 jam. Titik papasnya dapat dicari dari jarak yang ditempuh masing-masing: mobil pertama menempuh 50 x 2,5 = 125 km dari kota pertama.',
                            'Bila kendaraan di belakang menyusul kendaraan di depan yang bergerak searah, jarak di antara mereka berkurang dengan selisih kecepatan. Waktu menyusul sama dengan jarak awal dibagi selisih kecepatan pengejar dan yang dikejar. Contohnya sepeda motor berkecepatan 40 km per jam berangkat lebih dulu, dan satu jam kemudian mobil berkecepatan 60 km per jam menyusul dari tempat yang sama. Jarak awal saat mobil berangkat adalah 40 km, selisih kecepatannya 20 km per jam, sehingga mobil menyusul setelah 40 : 20 = 2 jam. Ingatannya sederhana: berpapasan ditambah, menyusul dikurang.',
                        ],
                    ],
                    [
                        'judul' => 'Kecepatan Rata-Rata dan Perjalanan Bertahap',
                        'isi' => [
                            'Kecepatan rata-rata selalu berarti total jarak dibagi total waktu, bukan rata-rata dari kecepatan-kecepatan yang ada. Contohnya seseorang berangkat menempuh 120 km dengan kecepatan 60 km per jam sehingga memakan 2 jam, lalu pulang menempuh 120 km dengan kecepatan 40 km per jam sehingga memakan 3 jam. Total jarak 240 km ditempuh dalam total 5 jam, jadi kecepatan rata-ratanya 48 km per jam, bukan 50 km per jam. Untuk jarak pergi dan pulang yang sama, kecepatan rata-rata selalu lebih dekat ke kecepatan yang lebih lambat karena waktu yang dihabiskan pada kecepatan lambat lebih lama.',
                            'Pada perjalanan bertahap, hitung jarak dan waktu setiap tahap secara terpisah, lalu jumlahkan. Kesalahan yang sering terjadi adalah merata-ratakan kecepatan tahap tanpa menimbang lamanya. Bila soal memberikan waktu tiba dan menanyakan kecepatan yang dibutuhkan agar tidak terlambat, hitung sisa jarak dibagi sisa waktu. Gambarlah garis waktu sederhana berisi jam berangkat, lama perjalanan, dan jam tiba untuk menghindari kekeliruan selisih jam.',
                        ],
                    ],
                    [
                        'judul' => 'Debit Air',
                        'isi' => [
                            'Debit adalah volume air yang mengalir dalam satuan waktu, dengan hubungan volume sama dengan debit dikali waktu. Hubungan ini persis sejajar dengan jarak, kecepatan, dan waktu, hanya besaran yang diganti. Contohnya keran berdebit 15 liter per menit mengisi bak bervolume 600 liter; waktu yang dibutuhkan adalah 600 : 15 = 40 menit. Satuan debit yang sering muncul adalah liter per detik, liter per menit, dan meter kubik per jam; ingat 1 meter kubik sama dengan 1.000 liter.',
                            'Bila dua keran mengisi bak yang sama, debitnya dijumlahkan, sama seperti kecepatan gabungan pada soal berpapasan. Bila satu keran mengisi dan lubang membuang air, debit bersihnya adalah selisih keduanya, sama seperti soal menyusul. Contohnya keran mengisi 20 liter per menit dan lubang membuang 5 liter per menit, maka debit bersihnya 15 liter per menit. Mengenali kesamaan pola ini membuat soal debit terasa seperti soal kecepatan yang sudah dikenal.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Rumus Ringkas Jarak, Waktu, Kecepatan, dan Debit',
                        'kolom' => ['Kebutuhan', 'Rumus'],
                        'baris' => [
                            ['Jarak', 'Kecepatan x waktu'],
                            ['Waktu berpapasan', 'Jarak awal : (kecepatan A + kecepatan B)'],
                            ['Waktu menyusul', 'Jarak awal : (kecepatan pengejar - kecepatan dikejar)'],
                            ['Kecepatan rata-rata', 'Total jarak : total waktu'],
                            ['Volume air', 'Debit x waktu'],
                            ['Ubah km/jam ke m/detik', 'Bagi 3,6'],
                            ['Ubah m/detik ke km/jam', 'Kali 3,6'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Berpapasan kecepatan dijumlah; menyusul kecepatan dikurang.',
                    'Kecepatan rata-rata adalah total jarak dibagi total waktu.',
                    'Debit sejajar dengan kecepatan: volume sama dengan debit dikali waktu.',
                    'Samakan satuan sebelum menghitung; 1 m kubik = 1.000 liter.',
                ],
                'jebakan' => [
                    'Merata-ratakan kecepatan pergi dan pulang secara langsung.',
                    'Mengurangkan kecepatan pada soal berpapasan.',
                    'Mencampur satuan km, menit, dan detik tanpa mengubahnya.',
                    'Lupa bahwa kendaraan yang berangkat lebih dulu sudah memiliki jarak awal.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Dua kota berjarak 300 km. Mobil A berangkat dari kota pertama dengan kecepatan 50 km/jam dan mobil B dari kota kedua berlawanan arah dengan kecepatan 70 km/jam. Keduanya berangkat pada waktu yang sama dan akan berpapasan setelah …',
                        'opsi' => ['2 jam', '2,5 jam', '3 jam', '3,5 jam', '5 jam'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, karena bergerak saling mendekat, kecepatan gabungannya adalah 50 + 70 = 120 km/jam. Langkah 2, waktu berpapasan = jarak : kecepatan gabungan = 300 : 120 = 2,5 jam (B).',
                    ],
                    [
                        'soal' => 'Sepeda motor berangkat dengan kecepatan 40 km/jam. Satu jam kemudian, mobil berangkat dari tempat yang sama dengan kecepatan 60 km/jam untuk menyusul. Mobil akan menyusul sepeda motor setelah mobil berjalan selama …',
                        'opsi' => ['1 jam', '1,5 jam', '2 jam', '2,5 jam', '3 jam'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, saat mobil berangkat, sepeda motor sudah menempuh 40 x 1 = 40 km, jadi jarak awalnya 40 km. Langkah 2, selisih kecepatan = 60 - 40 = 20 km/jam. Langkah 3, waktu menyusul = 40 : 20 = 2 jam (C).',
                    ],
                    [
                        'soal' => 'Sebuah bak bervolume 600 liter diisi air melalui keran dengan debit 15 liter per menit. Bak akan penuh dalam waktu …',
                        'opsi' => ['30 menit', '35 menit', '40 menit', '45 menit', '50 menit'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, hubungan debit adalah volume = debit x waktu, sehingga waktu = volume : debit. Langkah 2, waktu = 600 : 15 = 40 menit (C).',
                    ],
                ],
                'tips' => 'Gambar garis sederhana dan tandai arah gerak setiap kendaraan. Gambar kecil itu langsung menunjukkan apakah kecepatannya ditambah atau dikurang.',
            ],
            [
                'judul' => 'Himpunan dan Diagram Venn',
                'slug' => 'himpunan-diagram-venn',
                'isi' => [
                    'Himpunan adalah kumpulan objek yang terdefinisi dengan jelas, dan objek di dalamnya disebut anggota. Soal himpunan dalam TIU biasanya bercerita tentang kegemaran, kegiatan, atau kepemilikan sekelompok orang: yang suka matematika, yang suka bahasa, yang suka keduanya, dan yang tidak suka keduanya. Alat bantu utamanya adalah diagram Venn, yaitu gambar lingkaran-lingkaran yang saling beririsan di dalam persegi panjang himpunan semesta. Menggambar diagram ini, walau hanya sketsa kasar di coretan, mengubah soal kata-kata menjadi hitungan daerah yang jelas.',
                    'Prinsip yang paling penting adalah jangan menghitung orang yang sama dua kali. Bila 28 siswa suka matematika dan 22 siswa suka bahasa Inggris, menjumlahkannya menjadi 50 akan menghitung siswa yang suka keduanya sebanyak dua kali. Karena itu banyaknya siswa yang suka minimal satu mata pelajaran adalah 28 + 22 dikurangi banyaknya yang suka keduanya. Pengurangan irisan ini adalah inti dari hampir semua soal himpunan dua kelompok.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Istilah Dasar: Semesta, Irisan, Gabungan, Komplemen',
                        'isi' => [
                            'Himpunan semesta adalah himpunan yang memuat semua anggota yang dibicarakan, misalnya seluruh siswa di sebuah kelas. Irisan dua himpunan adalah anggota yang termasuk keduanya sekaligus. Gabungan adalah anggota yang termasuk minimal satu dari keduanya. Komplemen suatu himpunan adalah anggota semesta yang tidak termasuk himpunan itu; dalam cerita kegemaran, komplemen gabungan adalah yang tidak suka keduanya. Selisih A dikurangi B adalah anggota yang hanya termasuk A dan tidak termasuk B.',
                            'Banyaknya anggota gabungan dua himpunan dirumuskan sebagai anggota A ditambah anggota B dikurangi anggota irisan. Contohnya dari 50 siswa, 28 suka matematika, 22 suka bahasa Inggris, dan 12 suka keduanya. Yang suka minimal satu adalah 28 + 22 - 12 = 38 siswa. Yang tidak suka keduanya adalah komplemennya, yaitu 50 - 38 = 12 siswa. Perhatikan bahwa soal sering menanyakan komplemen ini, dan peserta yang berhenti pada angka gabungan akan memilih jawaban yang salah.',
                        ],
                    ],
                    [
                        'judul' => 'Mengisi Diagram Venn dari Dalam ke Luar',
                        'isi' => [
                            'Cara mengisi diagram Venn yang paling aman adalah mulai dari daerah irisan paling dalam, lalu bergerak keluar. Untuk dua lingkaran, tuliskan dulu banyaknya yang suka keduanya di daerah tumpang tindih. Kemudian daerah hanya A diperoleh dari total A dikurangi irisan, dan daerah hanya B dari total B dikurangi irisan. Terakhir, daerah di luar kedua lingkaran tetapi di dalam persegi adalah sisanya dari himpunan semesta. Contohnya 35 siswa suka sepak bola, 25 suka basket, dan 15 suka keduanya; yang hanya suka sepak bola adalah 35 - 15 = 20 siswa.',
                            'Untuk tiga lingkaran, urutannya sama: isi irisan ketiganya terlebih dahulu, lalu irisan tiap pasangan dikurangi irisan tiga, kemudian daerah yang hanya satu himpunan, dan terakhir daerah luar. Soal tiga himpunan tampak menakutkan, tetapi dengan pengisian dari dalam ke luar setiap daerah diperoleh dari satu pengurangan sederhana. Kesalahan terbesar adalah mengisi daerah hanya satu himpunan langsung dari angka total yang diberikan soal, padahal angka total itu masih memuat irisan-irisan di dalamnya.',
                            'Sebagai contoh tiga himpunan, misalkan dari 60 siswa terdapat 30 siswa suka matematika, 25 suka bahasa Inggris, 20 suka IPA, 10 suka matematika dan bahasa Inggris, 8 suka matematika dan IPA, 7 suka bahasa Inggris dan IPA, serta 4 suka ketiganya. Banyaknya yang suka minimal satu mata pelajaran adalah 30 + 25 + 20 - 10 - 8 - 7 + 4 = 54 siswa. Perhatikan irisan ketiganya ditambahkan kembali di akhir karena sebelumnya terkurang terlalu banyak. Yang tidak suka ketiganya adalah 60 - 54 = 6 siswa.',
                        ],
                    ],
                    [
                        'judul' => 'Himpunan Bagian dan Banyaknya Anggota',
                        'isi' => [
                            'Himpunan A disebut himpunan bagian dari B bila setiap anggota A juga merupakan anggota B. Banyaknya himpunan bagian dari himpunan beranggotakan n adalah 2 pangkat n; misalnya himpunan dengan 4 anggota memiliki 16 himpunan bagian, termasuk himpunan kosong dan himpunan itu sendiri. Himpunan kosong adalah himpunan yang tidak memiliki anggota sama sekali. Dua himpunan disebut saling lepas bila tidak memiliki anggota bersama, sehingga irisannya kosong.',
                            'Soal yang menanyakan banyaknya anggota suatu himpunan yang didefinisikan dengan syarat, misalnya bilangan genap antara 1 dan 20, diselesaikan dengan mendaftar anggotanya secara sistematis atau memakai pola. Bilangan genap antara 1 dan 20 adalah 2, 4, 6, sampai 20, sebanyak 10 bilangan. Mendaftar dengan rapi dan menghitung sambil menandai mencegah ada anggota yang terlewat atau terhitung ganda, terutama untuk syarat gabungan seperti kelipatan 3 atau kelipatan 5 yang kembali memakai prinsip irisan.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Rumus Ringkas Himpunan',
                        'kolom' => ['Kebutuhan', 'Rumus'],
                        'baris' => [
                            ['Anggota gabungan A dan B', 'n(A) + n(B) - n(irisan A dan B)'],
                            ['Hanya A', 'n(A) - n(irisan A dan B)'],
                            ['Tidak keduanya', 'n(semesta) - n(gabungan A dan B)'],
                            ['Banyak himpunan bagian', '2 pangkat n, dengan n banyak anggota'],
                            ['Gabungan tiga himpunan', 'Jumlah ketiganya - jumlah irisan pasangan + irisan ketiganya'],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/venn-himpunan.svg',
                        'alt' => 'Diagram Venn dua lingkaran beririsan di dalam persegi himpunan semesta',
                        'caption' => 'Diagram Venn dua himpunan: daerah tengah adalah irisan, daerah di luar lingkaran adalah yang tidak termasuk keduanya. Isi diagram selalu dari irisan paling dalam.',
                    ],
                ],
                'poin_penting' => [
                    'Gabungan sama dengan jumlah kedua himpunan dikurangi irisannya.',
                    'Isi diagram Venn dari irisan paling dalam bergerak ke luar.',
                    'Jangan lupa kelompok yang tidak termasuk keduanya.',
                    'Banyak himpunan bagian dari n anggota adalah 2 pangkat n.',
                ],
                'jebakan' => [
                    'Menjumlahkan dua kelompok tanpa mengurangkan yang ikut keduanya.',
                    'Mengisi daerah hanya satu himpunan langsung dari angka total soal.',
                    'Berhenti pada angka gabungan padahal soal menanyakan yang tidak keduanya.',
                    'Lupa bahwa himpunan kosong dan himpunan itu sendiri termasuk himpunan bagian.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Dari 50 siswa, 28 siswa suka matematika, 22 siswa suka bahasa Inggris, dan 12 siswa suka keduanya. Siswa yang tidak suka keduanya ada …',
                        'opsi' => ['8 orang', '10 orang', '12 orang', '14 orang', '38 orang'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, siswa yang suka minimal satu mata pelajaran = 28 + 22 - 12 = 38 orang. Langkah 2, siswa yang tidak suka keduanya = 50 - 38 = 12 orang (C). Opsi 38 adalah jebakan bagi yang berhenti pada langkah pertama.',
                    ],
                    [
                        'soal' => 'Dalam sebuah kelas, 35 siswa suka sepak bola, 25 siswa suka basket, dan 15 siswa suka keduanya. Siswa yang hanya suka sepak bola ada …',
                        'opsi' => ['10 orang', '15 orang', '20 orang', '25 orang', '45 orang'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, daerah hanya sepak bola diperoleh dari total penyuka sepak bola dikurangi irisan. Langkah 2, hanya sepak bola = 35 - 15 = 20 orang (C).',
                    ],
                ],
                'tips' => 'Selalu gambar diagram Venn, sekecil apa pun soalnya. Tiga puluh detik menggambar menyelamatkan dari kesalahan hitung ganda yang paling sering terjadi di bab ini.',
            ],
            [
                'judul' => 'Barisan dan Deret Angka serta Huruf',
                'slug' => 'barisan-deret-angka-huruf',
                'isi' => [
                    'Soal barisan menanyakan suku berikutnya atau suku ke-n dari deretan angka atau huruf yang mengikuti pola tertentu. Barisan adalah urutan suku-sukunya, sedangkan deret adalah jumlah suku-suku tersebut. Pola yang diuji berkisar dari yang sederhana seperti selisih tetap, sampai pola bertingkat, pola berselang-seling dua larik, dan pola yang melibatkan bilangan prima atau kuadrat. Keterampilan utamanya adalah mengenali pola dengan cepat, dan keterampilan itu tumbuh dari kebiasaan memeriksa selisih antar suku terlebih dahulu.',
                    'Langkah pemeriksaan yang sistematis adalah: pertama lihat selisih antar suku; bila selisihnya tetap, itu barisan aritmetika. Bila selisihnya berubah teratur, periksa selisih tingkat kedua. Bila suku-sukunya membesar dengan faktor tetap, itu barisan geometri. Bila tidak ada pola tunggal yang cocok, curigai pola dua larik, yaitu suku ganjil dan suku genap membentuk barisan masing-masing. Urutan pemeriksaan ini menyelesaikan sebagian besar soal deret tanpa menebak-nebak.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Barisan dan Deret Aritmetika',
                        'isi' => [
                            'Barisan aritmetika memiliki selisih tetap yang disebut beda. Suku ke-n dirumuskan sebagai suku pertama ditambah (n - 1) dikali beda. Contohnya barisan 4, 9, 14, 19, dan seterusnya memiliki beda 5, sehingga suku ke-10 adalah 4 + 9 x 5 = 49. Jumlah n suku pertama deret aritmetika adalah n/2 dikali jumlah suku pertama dan suku ke-n. Contohnya jumlah 10 suku pertama barisan tersebut adalah 10/2 x (4 + 49) = 5 x 53 = 265.',
                            'Pola bertingkat adalah pengembangan aritmetika di mana selisihnya sendiri membentuk barisan. Contohnya 3, 7, 13, 21, 31 memiliki selisih 4, 6, 8, 10 yang naik dua-dua, sehingga selisih berikutnya 12 dan suku berikutnya 31 + 12 = 43. Bila selisih tingkat pertama belum teratur, tuliskan selisih tingkat keduanya di bawah deretan; pola yang tadinya tersembunyi biasanya langsung terlihat.',
                        ],
                    ],
                    [
                        'judul' => 'Barisan dan Deret Geometri',
                        'isi' => [
                            'Barisan geometri memiliki rasio tetap, yaitu setiap suku diperoleh dengan mengalikan suku sebelumnya dengan bilangan yang sama. Suku ke-n dirumuskan sebagai suku pertama dikali rasio pangkat (n - 1). Contohnya barisan 5, 10, 20, 40 memiliki rasio 2, sehingga suku ke-7 adalah 5 x 2 pangkat 6 = 5 x 64 = 320. Rasio dapat pula berupa pecahan, misalnya barisan 81, 27, 9, 3 memiliki rasio 1/3 dan suku berikutnya 1.',
                            'Jumlah n suku pertama deret geometri dirumuskan sebagai suku pertama dikali (rasio pangkat n dikurangi 1) dibagi (rasio dikurangi 1), untuk rasio lebih besar dari satu. Contohnya jumlah 5 suku pertama barisan 2, 6, 18, 54, 162 adalah 2 + 6 + 18 + 54 + 162 = 242. Untuk n yang kecil, menjumlahkan langsung sering lebih cepat dan lebih aman daripada memakai rumus; rumus dipakai bila n besar atau sukunya tidak diberikan semua.',
                        ],
                    ],
                    [
                        'judul' => 'Pola Dua Larik, Bilangan Istimewa, dan Deret Huruf',
                        'isi' => [
                            'Pola dua larik membagi deretan menjadi suku posisi ganjil dan suku posisi genap yang masing-masing berpola sendiri. Contohnya 2, 5, 4, 8, 8, 11, 16, 14: suku ganjilnya 2, 4, 8, 16 berasio 2, sedangkan suku genapnya 5, 8, 11, 14 berbeda 3. Suku berikutnya adalah suku ganjil berikutnya, yaitu 32. Bila deretan tampak kacau padahal angkanya sederhana, pola dua larik adalah dugaan pertama yang harus diperiksa.',
                            'Pola lain melibatkan bilangan istimewa: bilangan prima 2, 3, 5, 7, 11, 13; bilangan kuadrat 1, 4, 9, 16, 25; dan bilangan segitiga 1, 3, 6, 10, 15. Deret huruf diselesaikan dengan mengubah huruf menjadi nomor urutnya dalam alfabet, A sama dengan 1 sampai Z sama dengan 26, lalu memperlakukannya seperti deret angka. Contohnya B, E, H, K adalah 2, 5, 8, 11 yang berbeda 3, sehingga huruf berikutnya adalah nomor 14, yaitu N. Perhatikan huruf yang melompati akhir alfabet akan kembali ke A.',
                        ],
                    ],
                    [
                        'judul' => 'Deret Tabel: Pola dalam Baris dan Kolom',
                        'isi' => [
                            'Deret tabel menyajikan angka-angka dalam susunan baris dan kolom dengan satu sel kosong yang harus diisi. Polanya dapat berjalan mendatar mengikuti baris, menurun mengikuti kolom, atau menghubungkan sel-sel dalam satu baris dengan operasi tertentu, misalnya sel ketiga sama dengan jumlah atau hasil kali dua sel sebelumnya. Cara memeriksanya adalah menguji dugaan pola pada baris yang lengkap terlebih dahulu; pola yang benar harus berlaku pada semua baris lengkap, bukan hanya satu baris. Contohnya tabel dengan baris 2, 4, 6 dan 3, 6, 9 serta 4, 8, titik-titik: pada dua baris pertama sel ketiga adalah tiga kali sel pertama dan sel kedua adalah dua kali sel pertama, sehingga sel kosongnya adalah 3 x 4 = 12.',
                            'Pola tabel lain yang sering muncul adalah jumlah setiap baris atau kolom selalu sama, sel tengah merupakan rata-rata sel di sekitarnya, atau angka pada kolom terakhir adalah selisih dua angka sebelumnya. Bila pola mendatar tidak ditemukan, periksa pola menurun, lalu pola diagonal. Kesalahan yang umum adalah memaksakan pola dari satu baris tanpa mengujinya pada baris lain, padahal pembuat soal menyediakan baris lengkap justru sebagai alat pengujian. Anggaplah setiap baris lengkap sebagai contoh yang harus dipenuhi dugaan pola sebelum pola itu dipakai mengisi sel kosong.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Rumus Ringkas Barisan dan Deret',
                        'kolom' => ['Jenis', 'Suku ke-n', 'Jumlah n Suku Pertama'],
                        'baris' => [
                            ['Aritmetika, beda b', 'a + (n - 1) x b', 'n/2 x (a + suku ke-n)'],
                            ['Geometri, rasio r', 'a x r pangkat (n - 1)', 'a x (r pangkat n - 1) : (r - 1)'],
                            ['Bertingkat', 'Periksa selisih tingkat kedua', 'Jumlahkan suku demi suku'],
                            ['Dua larik', 'Pisahkan suku ganjil dan genap', 'Jumlahkan kedua larik'],
                            ['Huruf', 'Ubah ke nomor urut A=1 sampai Z=26', 'Perlakukan seperti angka'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Periksa selisih antar suku terlebih dahulu, lalu selisih tingkat kedua.',
                    'Rasio tetap menandakan geometri; beda tetap menandakan aritmetika.',
                    'Deretan yang tampak kacau sering merupakan dua larik berselang-seling.',
                    'Deret huruf diubah menjadi nomor urut alfabet.',
                    'Deret tabel: uji dugaan pola pada semua baris atau kolom yang lengkap sebelum mengisi sel kosong.',
                ],
                'jebakan' => [
                    'Memaksakan satu pola padahal deretnya dua larik.',
                    'Salah menghitung pangkat pada suku ke-n geometri, lupa dikurangi satu.',
                    'Tidak mengenali bilangan prima dan kuadrat yang menyamar sebagai pola.',
                    'Lupa bahwa deret huruf kembali ke A setelah Z.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Suku berikutnya dari barisan 3, 7, 13, 21, 31, … adalah …',
                        'opsi' => ['39', '41', '43', '45', '47'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, selisih antar suku adalah 4, 6, 8, dan 10. Langkah 2, selisih itu naik dua-dua, sehingga selisih berikutnya adalah 12. Langkah 3, suku berikutnya = 31 + 12 = 43 (C).',
                    ],
                    [
                        'soal' => 'Suku ke-7 dari barisan geometri 5, 10, 20, 40, … adalah …',
                        'opsi' => ['160', '240', '320', '640', '1.280'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, rasio barisan adalah 10 : 5 = 2. Langkah 2, suku ke-7 = suku pertama x rasio pangkat 6 = 5 x 64. Langkah 3, hasilnya 320 (C). Pemeriksaan manual: 5, 10, 20, 40, 80, 160, 320.',
                    ],
                    [
                        'soal' => 'Huruf berikutnya dari deret B, E, H, K, … adalah …',
                        'opsi' => ['L', 'M', 'N', 'O', 'P'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, ubah huruf menjadi nomor urut: B=2, E=5, H=8, K=11. Langkah 2, selisihnya tetap 3, sehingga nomor berikutnya 14. Langkah 3, huruf ke-14 adalah N (C).',
                    ],
                    [
                        'soal' => 'Perhatikan deret tabel berikut. Baris pertama: 2, 4, 6. Baris kedua: 3, 6, 9. Baris ketiga: 4, 8, …. Angka yang tepat untuk mengisi sel kosong adalah …',
                        'opsi' => ['10', '11', '12', '14', '16'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, periksa baris lengkap: pada baris pertama sel kedua adalah 2 x 2 = 4 dan sel ketiga 3 x 2 = 6; pada baris kedua sel kedua 2 x 3 = 6 dan sel ketiga 3 x 3 = 9. Langkah 2, pola yang sama berlaku pada kedua baris, sehingga sel ketiga adalah tiga kali sel pertama. Langkah 3, untuk baris ketiga sel kosongnya adalah 3 x 4 = 12 (C).',
                    ],
                ],
                'tips' => 'Tuliskan selisih antar suku kecil-kecil di bawah deretan. Hampir semua pola deret terlihat jelas begitu selisihnya tertulis.',
            ],
            [
                'judul' => 'Logika: Silogisme, Negasi, dan Penarikan Kesimpulan',
                'slug' => 'logika-silogisme-negasi',
                'isi' => [
                    'Soal logika menguji kemampuan menarik kesimpulan yang pasti benar dari premis-premis yang diberikan, tanpa menambahkan pengetahuan dari luar. Premisnya dapat terdengar tidak masuk akal di dunia nyata, misalnya semua kucing bisa terbang, tetapi di dalam soal premis itu harus diterima sebagai kebenaran. Kesimpulan yang benar adalah kesimpulan yang tidak mungkin salah bila premisnya benar. Opsi yang hanya mungkin benar, atau yang terdengar wajar tetapi tidak dipaksa oleh premis, adalah jawaban yang salah.',
                    'Tiga bentuk yang paling sering keluar adalah silogisme dengan kata semua, sebagian, dan tidak ada; implikasi jika-maka beserta negasinya; serta penarikan kesimpulan modus ponens dan modus tollens. Menguasai tabel kebenaran sederhana dari bentuk-bentuk ini membuat soal logika menjadi soal yang paling dapat diprediksi jawabannya, karena aturannya tetap dan tidak bergantung pada hafalan.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Silogisme: Semua, Sebagian, dan Tidak Ada',
                        'isi' => [
                            'Silogisme menggabungkan dua premis yang memiliki unsur tengah yang sama. Contohnya premis pertama: semua peserta yang lulus administrasi mengikuti SKD. Premis kedua: Rina lulus administrasi. Kesimpulannya: Rina mengikuti SKD. Unsur tengahnya adalah lulus administrasi, yang menghubungkan Rina dengan mengikuti SKD. Bila premis kedua berbunyi sebagian peserta lulus administrasi, kesimpulan tentang orang tertentu tidak dapat ditarik, karena orang itu belum tentu termasuk yang sebagian.',
                            'Aturan penting lainnya: dari semua A adalah B, tidak dapat disimpulkan semua B adalah A. Semua dokter adalah sarjana tidak berarti semua sarjana adalah dokter. Dari sebagian A adalah B, dapat disimpulkan sebagian B adalah A, karena irisan keduanya sama. Dari tidak ada A yang B, dapat disimpulkan tidak ada B yang A. Menggambar lingkaran himpunan untuk setiap premis membantu melihat kesimpulan mana yang dipaksa dan mana yang hanya mungkin.',
                        ],
                    ],
                    [
                        'judul' => 'Implikasi, Konvers, Invers, dan Kontraposisi',
                        'isi' => [
                            'Pernyataan jika P maka Q disebut implikasi, dengan P sebagai syarat cukup dan Q sebagai syarat perlu. Dari implikasi ini dibentuk tiga pernyataan terkait: konversnya jika Q maka P, inversnya jika tidak P maka tidak Q, dan kontraposisinya jika tidak Q maka tidak P. Hanya kontraposisi yang selalu bernilai sama dengan implikasi asal. Contohnya dari jika hujan deras maka jalanan banjir, kontraposisi yang pasti benar adalah jika jalanan tidak banjir maka tidak hujan deras. Konvers dan inversnya tidak dapat dipastikan.',
                            'Negasi atau ingkaran membalik nilai kebenaran pernyataan. Negasi dari semua siswa hadir adalah ada siswa yang tidak hadir, bukan semua siswa tidak hadir. Negasi dari sebagian siswa hadir adalah semua siswa tidak hadir. Negasi dari pernyataan jika P maka Q adalah P dan tidak Q; contohnya negasi dari jika belajar maka lulus adalah belajar tetapi tidak lulus. Negasi dari P dan Q adalah tidak P atau tidak Q, sedangkan negasi dari P atau Q adalah tidak P dan tidak Q.',
                        ],
                    ],
                    [
                        'judul' => 'Modus Ponens dan Modus Tollens',
                        'isi' => [
                            'Modus ponens adalah pola: jika P maka Q, dan P terjadi, maka kesimpulannya Q terjadi. Contohnya jika Dina belajar sungguh-sungguh maka ia lulus; Dina belajar sungguh-sungguh; kesimpulannya Dina lulus. Modus tollens adalah pola: jika P maka Q, dan Q tidak terjadi, maka kesimpulannya P tidak terjadi. Contohnya jika hujan deras maka jalanan banjir; jalanan tidak banjir; kesimpulannya tidak hujan deras. Kedua pola ini sah dan selalu menghasilkan kesimpulan yang pasti.',
                            'Dua pola yang tidak sah dan sering dijadikan pengecoh adalah: jika P maka Q, dan Q terjadi, lalu disimpulkan P terjadi; serta jika P maka Q, dan P tidak terjadi, lalu disimpulkan Q tidak terjadi. Jalanan banjir tidak membuktikan hujan deras, karena banjir bisa disebabkan hal lain. Dina tidak belajar juga tidak membuktikan ia tidak lulus. Mengenali dua pola keliru ini adalah separuh keberhasilan mengerjakan soal penarikan kesimpulan.',
                        ],
                    ],
                    [
                        'judul' => 'Penalaran Induktif: Dari Contoh ke Kesimpulan Umum',
                        'isi' => [
                            'Penalaran induktif bergerak dari pengamatan khusus menuju kesimpulan umum. Bila besi, tembaga, dan aluminium yang dipanaskan ternyata memuai, kesimpulan induktifnya adalah logam pada umumnya memuai bila dipanaskan. Kesimpulan seperti ini bersifat mungkin dan dapat diperkuat oleh semakin banyak contoh yang sejalan, tetapi tidak pernah mencapai kepastian mutlak seperti silogisme, karena satu contoh penyangkal saja dapat meruntuhkannya. Inilah perbedaan mendasarnya dengan penalaran deduktif yang bergerak dari aturan umum ke kasus khusus dan menghasilkan kesimpulan yang pasti selama premisnya benar.',
                            'Dalam soal TIU, penalaran induktif juga muncul sebagai pola pada deretan contoh: mengamati beberapa kasus, menemukan keteraturannya, lalu menerapkannya pada kasus berikutnya. Kunci menjawabnya adalah memilih kesimpulan umum yang paling didukung contoh tanpa melompat terlalu jauh. Opsi yang memakai kata pasti, selalu, atau semua secara mutlak biasanya terlalu kuat untuk kesimpulan induktif, sedangkan opsi yang memakai kata umumnya, cenderung, atau kemungkinan besar lebih tepat. Sebaliknya, kesimpulan yang hanya mengulang satu contoh tanpa menggeneralisasi juga bukan kesimpulan induktif yang diminta.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Pola Penarikan Kesimpulan yang Sah dan Tidak Sah',
                        'kolom' => ['Pola', 'Bentuk', 'Status'],
                        'baris' => [
                            ['Modus ponens', 'Jika P maka Q; P; jadi Q', 'Sah'],
                            ['Modus tollens', 'Jika P maka Q; tidak Q; jadi tidak P', 'Sah'],
                            ['Kontraposisi', 'Jika P maka Q setara jika tidak Q maka tidak P', 'Sah'],
                            ['Menegaskan akibat', 'Jika P maka Q; Q; jadi P', 'Tidak sah'],
                            ['Menyangkal sebab', 'Jika P maka Q; tidak P; jadi tidak Q', 'Tidak sah'],
                            ['Negasi semua', 'Negasi semua A adalah B: ada A yang bukan B', 'Sah'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Kesimpulan yang benar adalah yang dipaksa premis, bukan yang sekadar mungkin.',
                    'Hanya kontraposisi yang setara dengan implikasi asal.',
                    'Modus ponens dan modus tollens sah; dua pola kebalikannya tidak sah.',
                    'Negasi semua adalah ada yang tidak, bukan semua tidak.',
                    'Penalaran induktif: dari contoh khusus ke kesimpulan umum yang bersifat mungkin, bukan pasti.',
                ],
                'jebakan' => [
                    'Menarik kesimpulan semua B adalah A dari premis semua A adalah B.',
                    'Menganggap konvers dan invers sama benarnya dengan implikasi asal.',
                    'Memakai pengetahuan dunia nyata untuk menolak premis soal.',
                    'Memilih kesimpulan yang mungkin benar padahal ada yang pasti benar.',
                    'Memilih kesimpulan induktif yang memakai kata pasti atau selalu padahal buktinya hanya beberapa contoh.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Semua peserta yang lulus seleksi administrasi mengikuti SKD. Rina lulus seleksi administrasi. Kesimpulan yang pasti benar adalah …',
                        'opsi' => [
                            'Rina pasti lulus SKD',
                            'Rina mengikuti SKD',
                            'Semua peserta SKD lulus administrasi',
                            'Rina tidak mengikuti SKD',
                            'Sebagian peserta SKD adalah Rina',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, premis pertama menyatakan semua yang lulus administrasi mengikuti SKD. Langkah 2, Rina termasuk kelompok yang lulus administrasi. Langkah 3, maka Rina pasti mengikuti SKD (B). Opsi A melompat terlalu jauh karena mengikuti SKD tidak berarti lulus SKD, dan opsi C membalik hubungan semua secara tidak sah.',
                    ],
                    [
                        'soal' => 'Jika hujan deras, maka jalanan banjir. Ternyata jalanan tidak banjir. Kesimpulan yang pasti benar adalah …',
                        'opsi' => ['Hujan deras', 'Tidak hujan deras', 'Hujan gerimis', 'Jalanan akan banjir', 'Tidak dapat disimpulkan'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, pola soal ini adalah modus tollens: jika P maka Q, dan tidak Q. Langkah 2, kesimpulannya adalah tidak P. Langkah 3, karena jalanan tidak banjir, maka tidak hujan deras (B).',
                    ],
                    [
                        'soal' => 'Negasi dari pernyataan Semua siswa hadir dalam upacara adalah …',
                        'opsi' => [
                            'Semua siswa tidak hadir dalam upacara',
                            'Ada siswa yang tidak hadir dalam upacara',
                            'Sebagian siswa hadir dalam upacara',
                            'Tidak ada siswa yang hadir dalam upacara',
                            'Semua siswa hadir terlambat',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, negasi pernyataan semua cukup dibuktikan oleh satu pengecualian. Langkah 2, ingkaran dari semua siswa hadir adalah ada siswa yang tidak hadir (B). Opsi A dan D terlalu kuat karena menyatakan tidak seorang pun hadir.',
                    ],
                    [
                        'soal' => 'Dalam percobaan, besi, tembaga, dan aluminium yang dipanaskan ternyata memuai. Kesimpulan induktif yang paling tepat dari pengamatan tersebut adalah …',
                        'opsi' => [
                            'Pasti semua logam memuai bila dipanaskan',
                            'Logam pada umumnya memuai bila dipanaskan',
                            'Hanya besi yang memuai bila dipanaskan',
                            'Logam tidak berubah bila dipanaskan',
                            'Semua benda memuai bila dipanaskan',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, pengamatan khusus pada tiga logam menunjukkan pola yang sama, yaitu memuai saat dipanaskan. Langkah 2, kesimpulan induktif menggeneralisasi pola itu secara hati-hati: logam pada umumnya memuai bila dipanaskan (B). Langkah 3, opsi A terlalu mutlak karena induksi tidak memberi kepastian, sedangkan opsi E melompat terlalu jauh dari logam ke semua benda.',
                    ],
                ],
                'tips' => 'Terima premis apa adanya, lalu tanyakan kesimpulan mana yang tidak mungkin salah. Kata pasti dan harus dalam soal adalah petunjuk bahwa hanya kesimpulan yang dipaksa premis yang diterima.',
            ],
            [
                'judul' => 'Penalaran Analitis: Urutan, Jadwal, dan Posisi',
                'slug' => 'penalaran-analitis',
                'isi' => [
                    'Penalaran analitis menyajikan sejumlah keterangan atau syarat, lalu menanyakan susunan yang memenuhi semuanya: urutan tinggi atau nilai, jadwal kegiatan, posisi duduk, urutan finis lomba, atau penempatan orang pada hari tertentu. Berbeda dengan silogisme yang selesai dengan satu aturan, soal analitis menuntut pengelolaan banyak syarat sekaligus. Kuncinya bukan kecepatan menebak, melainkan membuat tabel atau sketsa susunan, lalu menempatkan syarat yang paling pasti terlebih dahulu.',
                    'Strategi umum yang selalu bekerja adalah: pertama, tentukan bentuk susunannya, apakah berurutan lurus, melingkar, atau berupa tabel hari. Kedua, tempatkan keterangan yang menyebut posisi mutlak, misalnya paling kiri, hari Rabu, atau urutan ketiga. Ketiga, gunakan keterangan relatif seperti sebelum, sesudah, di antara, dan bersebelahan untuk mempersempit kemungkinan. Keempat, uji opsi jawaban terhadap seluruh syarat; opsi yang melanggar satu syarat saja langsung gugur.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Soal Urutan: Tinggi, Nilai, dan Peringkat',
                        'isi' => [
                            'Soal urutan biasanya memberikan perbandingan berpasangan, misalnya A lebih tinggi dari B, C lebih tinggi dari A, dan D paling pendek. Cara menyelesaikannya adalah menyusun rantai perbandingan dari yang terbesar ke yang terkecil. Dari contoh itu, C lebih tinggi dari A dan A lebih tinggi dari B, sehingga rantainya C, A, B, dan D berada paling akhir sebagai yang terpendek. Bila rantai belum menyambung semua unsur, cari unsur yang menjadi penghubung di antara dua keterangan.',
                            'Perhatikan kata-kata yang membalik arah, seperti lebih rendah, lebih lambat, kalah dari, dan berada di bawah. Pada soal lomba lari, yang waktunya paling kecil adalah yang tercepat dan menjadi juara pertama, berlawanan dengan soal nilai di mana angka terbesar adalah yang terbaik. Menyamakan arah rantai sejak awal, misalnya selalu dari yang terbesar, mencegah kesimpulan terbalik di akhir.',
                            'Teknik pendamping yang sangat menghemat waktu adalah eliminasi opsi berdasarkan satu syarat yang paling mudah diperiksa. Pada soal yang menanyakan susunan yang mungkin, uji setiap opsi terhadap syarat yang paling tegas terlebih dahulu, misalnya posisi mutlak atau larangan tertentu; opsi yang melanggarnya langsung gugur tanpa perlu memeriksa syarat lain. Sering kali empat dari lima opsi gugur oleh satu atau dua syarat saja, sehingga susunan lengkapnya tidak perlu disusun sama sekali. Cara ini terutama berguna bila waktu hampir habis dan soal analitis yang panjang masih tersisa.',
                        ],
                    ],
                    [
                        'judul' => 'Soal Jadwal dan Hari',
                        'isi' => [
                            'Soal jadwal menempatkan orang atau kegiatan pada hari atau jam tertentu dengan syarat seperti tidak boleh pada hari Senin, harus sebelum kegiatan lain, atau berselang satu hari. Buatlah tabel hari dari Senin sampai Jumat atau sesuai soal, lalu tandai sel yang pasti dan coret sel yang dilarang syarat. Contohnya Rani bertugas hari Rabu, dan Sari bertugas sebelum Rani tetapi bukan hari Senin; satu-satunya hari yang memenuhi adalah Selasa, sehingga Sari pasti bertugas hari Selasa.',
                            'Syarat bersebelahan dan berjarak perlu dibaca teliti. Tepat sebelum berarti langsung mendahului tanpa selang, sedangkan sebelum saja berarti di mana pun lebih awal. Di antara A dan B dapat berarti tepat di tengah keduanya atau sekadar berada di sela-selanya, tergantung redaksi soal. Menandai kemungkinan dengan tanda silang pada tabel jauh lebih aman daripada mengingat semuanya di kepala, karena satu syarat yang terlewat membuat seluruh susunan runtuh.',
                        ],
                    ],
                    [
                        'judul' => 'Soal Posisi Duduk dan Letak',
                        'isi' => [
                            'Soal posisi duduk dapat berbentuk baris lurus atau lingkaran. Pada baris lurus, keterangan ujung, tengah, sebelah kiri, dan sebelah kanan menjadi penentu. Contohnya lima orang duduk sebaris, P di tengah, Q di ujung kiri, dan R tepat di sebelah kanan P; maka posisi ketiga ditempati P, posisi keempat R, dan posisi pertama Q, menyisakan posisi kedua dan kelima untuk dua orang lain. Pada lingkaran, tidak ada ujung, dan setiap orang memiliki dua tetangga; berhadapan berarti tepat di seberang lingkaran.',
                            'Untuk soal posisi, gambarlah kursi sebagai kotak-kotak kosong dan isilah nama yang pasti. Bila ada dua kemungkinan susunan, gambarlah keduanya secara terpisah dan periksa syarat mana yang gugur. Soal analitis sering menanyakan pernyataan yang pasti benar di antara beberapa opsi; pernyataan itu adalah yang berlaku pada semua susunan yang memenuhi syarat, bukan hanya pada satu susunan yang kebetulan ditemukan.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Langkah Baku Mengerjakan Penalaran Analitis',
                        'kolom' => ['Langkah', 'Yang Dilakukan'],
                        'baris' => [
                            ['1. Kenali bentuk', 'Urutan lurus, lingkaran, atau tabel hari'],
                            ['2. Tempatkan yang mutlak', 'Posisi pasti seperti ujung, tengah, hari tertentu'],
                            ['3. Terapkan syarat relatif', 'Sebelum, sesudah, di antara, bersebelahan'],
                            ['4. Coret yang dilarang', 'Tandai sel yang melanggar syarat'],
                            ['5. Uji opsi', 'Opsi yang melanggar satu syarat langsung gugur'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Buat tabel atau sketsa susunan; jangan mengelola syarat hanya di kepala.',
                    'Tempatkan keterangan posisi mutlak terlebih dahulu.',
                    'Bedakan tepat sebelum dan sebelum; keduanya berbeda jauh.',
                    'Pernyataan pasti benar harus berlaku pada semua susunan yang sah.',
                ],
                'jebakan' => [
                    'Menebak susunan tanpa memeriksa seluruh syarat.',
                    'Tertukar arah pada soal waktu lomba dan soal nilai.',
                    'Menganggap di antara berarti tepat di tengah padahal belum tentu.',
                    'Berhenti pada satu susunan padahal ada susunan sah lain.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Empat siswa dibandingkan tingginya. Andi lebih tinggi dari Budi. Citra lebih tinggi dari Andi. Dodi adalah yang paling pendek. Siswa yang paling tinggi adalah …',
                        'opsi' => ['Andi', 'Budi', 'Citra', 'Dodi', 'Tidak dapat ditentukan'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, susun rantai dari keterangan: Citra lebih tinggi dari Andi, dan Andi lebih tinggi dari Budi, sehingga urutannya Citra, Andi, Budi. Langkah 2, Dodi paling pendek sehingga berada paling akhir. Langkah 3, yang paling tinggi adalah Citra (C).',
                    ],
                    [
                        'soal' => 'Lima petugas piket bertugas Senin sampai Jumat, masing-masing satu hari. Rani bertugas hari Rabu. Sari bertugas sebelum Rani, tetapi bukan hari Senin. Sari bertugas pada hari …',
                        'opsi' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, hari sebelum Rabu adalah Senin dan Selasa. Langkah 2, Sari bukan bertugas hari Senin, sehingga Senin gugur. Langkah 3, satu-satunya hari yang tersisa adalah Selasa (B).',
                    ],
                    [
                        'soal' => 'Lima orang duduk sebaris menghadap ke depan. P duduk tepat di tengah. Q duduk di ujung kiri. R duduk tepat di sebelah kanan P. Posisi R dari kiri adalah urutan ke-…',
                        'opsi' => ['Pertama', 'Kedua', 'Ketiga', 'Keempat', 'Kelima'],
                        'kunci' => 'D',
                        'pembahasan' => 'Langkah 1, dari lima kursi, posisi tengah adalah urutan ketiga, ditempati P. Langkah 2, Q menempati urutan pertama di ujung kiri. Langkah 3, R tepat di sebelah kanan P, sehingga R berada pada urutan keempat (D).',
                    ],
                ],
                'tips' => 'Gambar tabel atau kotak posisinya di coretan sebelum membaca opsi. Pada soal analitis, sketsa tiga puluh detik mengalahkan ingatan yang paling kuat sekalipun.',
            ],
            [
                'judul' => 'Figural: Pola Gambar, Rotasi, dan Analogi Gambar',
                'slug' => 'figural-pola-gambar',
                'isi' => [
                    'Soal figural menguji penalaran melalui gambar, bukan kata atau angka. Bentuknya meliputi seri gambar yang berurutan, gambar yang berbeda dari kelompoknya, analogi dua pasang gambar, dan pencerminan atau rotasi bangun. Karena tidak ada rumus hafalan, yang dilatih adalah kebiasaan mengamati unsur gambar secara sistematis: jumlah unsur, ukuran, arah hadap, posisi, arsiran, dan hubungan antar unsur. Peserta yang memandang gambar secara keseluruhan biasanya terkecoh; peserta yang membedah unsurnya satu per satu menemukan polanya.',
                    'Cara membedah yang efektif adalah memeriksa satu sifat pada satu waktu di seluruh seri. Pertama hitung jumlah unsurnya dari gambar pertama sampai terakhir, apakah bertambah, berkurang, atau tetap. Lalu periksa arah dan posisinya, apakah berputar, berpindah, atau bercermin. Terakhir periksa arsiran dan ukurannya. Pola figural hampir selalu hanya mengubah satu atau dua sifat secara teratur, sedangkan sifat lain tetap, sehingga menemukan sifat yang berubah teratur adalah menemukan jawabannya.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Arsiran dan Pola pada Grid',
                        'isi' => [
                            'Soal arsiran menyajikan kotak-kotak kecil dalam grid, sebagian di antaranya dihitamkan, dan pola perpindahan atau penambahan kotak hitam itulah yang diuji. Perhatikan seri gambar arsiran pada gambar di bawah: kotak hitam bertambah satu setiap langkah dan bergerak mengikuti urutan yang teratur. Langkah memeriksanya adalah menghitung jumlah kotak hitam pada setiap gambar terlebih dahulu. Bila jumlahnya 1, 2, 3, 4, maka gambar berikutnya hampir pasti memiliki 5 kotak hitam, dan opsi dengan jumlah lain langsung gugur.',
                            'Setelah jumlahnya diketahui, periksa posisinya. Kotak hitam dapat bergerak searah jarum jam mengelilingi tepi grid, bergeser satu kolom setiap langkah, atau berpindah ke sudut yang berlawanan. Ada pula pola tumpang tindih: dua gambar digabungkan dan kotak yang sama-sama hitam menjadi putih, seperti operasi selisih pada himpunan. Memisahkan pemeriksaan jumlah dan posisi membuat pola arsiran yang tampak rumit menjadi dua pertanyaan sederhana.',
                        ],
                    ],
                    [
                        'judul' => 'Rotasi dan Pencerminan',
                        'isi' => [
                            'Rotasi adalah perputaran bangun mengelilingi titik pusatnya, biasanya sebesar 45, 90, atau 180 derajat, searah atau berlawanan arah jarum jam. Perhatikan gambar rotasi dan pencerminan di bawah: panah berputar seperempat putaran searah jarum jam pada setiap langkah, sehingga arah hadapnya bergeser dari atas ke kanan, lalu ke bawah, lalu ke kiri. Menentukan arah hadap unsur yang paling mencolok, misalnya ujung panah atau sisi yang berarsir, adalah cara tercepat membaca pola rotasi.',
                            'Pencerminan berbeda dari rotasi karena menghasilkan bayangan cermin yang membalik kiri dan kanan. Bangun yang dicerminkan terhadap garis tegak akan bertukar sisi kiri-kanannya, tetapi atas-bawahnya tetap; pencerminan terhadap garis mendatar menukar atas-bawah. Kesalahan klasik adalah memilih hasil rotasi 180 derajat padahal yang diminta bayangan cermin, karena keduanya tampak mirip pada bangun yang hampir simetris. Perhatikan unsur yang tidak simetris, misalnya titik kecil di satu sudut, untuk membedakan keduanya.',
                        ],
                    ],
                    [
                        'judul' => 'Jumlah Titik, Garis, dan Sisi',
                        'isi' => [
                            'Kelompok soal ini menanyakan pola berdasarkan hitungan unsur: banyaknya titik, garis, sisi bangun, daerah tertutup, atau titik potong. Perhatikan gambar jumlah titik dan garis di bawah: segitiga memiliki 3 sisi, segiempat 4 sisi, dan segilima 5 sisi, sehingga bangun berikutnya dalam seri adalah segienam dengan 6 sisi. Hitungan dapat pula bergerak menurun, berselang-seling, atau mengikuti deret angka seperti pada bab barisan, hanya saja dinyatakan dalam gambar.',
                            'Selain jumlah sisi, hitungan yang sering diuji adalah jumlah titik di dalam dan di luar bangun, jumlah garis lurus dan lengkung, serta jumlah daerah yang terbentuk oleh garis-garis yang berpotongan. Cara memeriksanya sama seperti deret angka: tuliskan hitungan setiap gambar sebagai deretan bilangan, lalu cari pola bilangannya. Bila hitungannya 3, 5, 7, 9, gambar berikutnya memiliki 11 unsur; bila hitungannya tetap, opsi dengan hitungan berbeda dapat langsung dibuang.',
                        ],
                    ],
                    [
                        'judul' => 'Analogi Gambar dan Gambar yang Berbeda',
                        'isi' => [
                            'Analogi gambar berbentuk gambar pertama berbanding gambar kedua sama dengan gambar ketiga berbanding pilihan jawaban. Perhatikan gambar analogi di bawah: lingkaran kecil di dalam persegi berubah menjadi persegi kecil di dalam lingkaran, artinya unsur dalam dan unsur luar bertukar tempat. Perubahan yang sama diterapkan pada pasangan berikutnya: segitiga di dalam lingkaran menjadi lingkaran di dalam segitiga. Perubahan yang diuji dapat berupa pertukaran posisi, penambahan atau pengurangan unsur, pembalikan arsiran hitam-putih, perubahan ukuran, atau rotasi.',
                            'Bentuk lain adalah mencari gambar yang berbeda dari empat gambar lain yang sekelompok. Cara memeriksanya adalah mencari sifat yang dimiliki empat gambar tetapi tidak dimiliki satu gambar, misalnya empat gambar memiliki jumlah sisi genap dan satu ganjil, atau empat gambar dapat diputar menjadi satu sama lain sedangkan satu gambar adalah bayangan cerminnya. Mulailah dari sifat yang paling mudah dihitung, yaitu jumlah unsur dan jumlah sisi, sebelum beralih ke sifat arah dan posisi.',
                        ],
                    ],
                    [
                        'judul' => 'Penalaran Matriks',
                        'isi' => [
                            'Penalaran matriks menyajikan gambar dalam susunan baris dan kolom, umumnya tiga kali tiga, dengan satu sel kosong di pojok kanan bawah. Polanya dapat berjalan mendatar: gambar ketiga pada setiap baris adalah hasil operasi dari dua gambar sebelumnya, misalnya gabungan unsur yang sama, selisih unsur yang berbeda, atau jumlah titik yang tetap. Perhatikan gambar penalaran matriks di bawah: pada setiap baris jumlah titiknya sama, sehingga sel kosong ditentukan oleh kekurangan jumlah pada baris terakhir. Pola juga dapat berjalan menurun mengikuti kolom, jadi periksa kedua arah sebelum memutuskan.',
                            'Cara memeriksanya sejajar dengan deret tabel angka: rumuskan dugaan pola dari baris yang lengkap, uji pada baris lengkap berikutnya, baru terapkan pada baris yang memiliki sel kosong. Sifat yang paling sering menjadi pola matriks adalah jumlah unsur per baris tetap, setiap bentuk muncul tepat sekali pada setiap baris dan kolom, serta arsiran yang berpindah mengikuti aturan tertentu. Memeriksa jumlah unsur terlebih dahulu adalah langkah tercepat karena hitungan sederhana sering langsung menentukan jawabannya.',
                        ],
                    ],
                    [
                        'judul' => 'Ketidaksamaan: Mencari Gambar yang Berbeda',
                        'isi' => [
                            'Soal ketidaksamaan atau mencari gambar yang berbeda menyajikan empat atau lima gambar, dengan empat di antaranya memiliki sifat bersama dan satu gambar menyimpang. Perhatikan gambar ketidaksamaan di bawah: bangun-bangunnya sebagian besar bersisi genap, dan satu bangun bersisi ganjil adalah yang berbeda. Sifat bersama yang diuji dapat berupa jumlah sisi genap atau ganjil, jumlah daerah tertutup, garis lurus atau lengkung, simetri, dan kemungkinan diputar menjadi gambar lain. Tugas peserta adalah menemukan sifat yang dimiliki semua gambar kecuali satu.',
                            'Strategi memeriksanya adalah mulai dari sifat yang paling mudah dihitung, yaitu jumlah sisi dan jumlah unsur, lalu beralih ke sifat bentuk seperti simetri dan arah hadap. Bila dua gambar tampak berbeda dari yang lain, sifat yang dicari belum tepat dan pemeriksaan harus diganti dengan sifat lain, karena jawaban yang benar hanya menyisakan satu gambar yang menyimpang. Berhati-hatilah terhadap gambar yang merupakan bayangan cermin dari gambar lain; pada soal ketidaksamaan, gambar cermin itulah yang sering menjadi satu-satunya yang tidak dapat diputar menjadi gambar lainnya.',
                        ],
                    ],
                    [
                        'judul' => 'Serial Gambar',
                        'isi' => [
                            'Serial gambar adalah deretan gambar berurutan yang berubah mengikuti aturan tetap dari satu gambar ke gambar berikutnya, dan peserta diminta menentukan gambar kelanjutannya. Perhatikan gambar serial di bawah: sebuah titik berpindah mengelilingi sudut-sudut persegi searah jarum jam, sehingga posisi berikutnya dapat diramalkan dari urutan perpindahannya. Perubahan pada serial gambar dapat berupa perpindahan posisi, penambahan atau pengurangan unsur, perubahan ukuran, pergantian arsiran, dan rotasi, dan tidak jarang dua perubahan berjalan bersamaan dengan aturan masing-masing.',
                            'Cara mengerjakannya adalah membandingkan gambar yang berurutan, bukan gambar pertama dengan gambar terakhir. Tanyakan apa yang berubah dari gambar pertama ke kedua, lalu periksa apakah perubahan yang sama terjadi dari gambar kedua ke ketiga. Bila ada dua unsur yang berubah, pisahkan aturan masing-masing unsur dan terapkan keduanya pada gambar terakhir. Kesalahan yang sering terjadi adalah hanya mengikuti satu unsur yang mencolok dan mengabaikan unsur kedua yang berubah lebih halus, padahal opsi pengecoh dirancang untuk peserta yang berhenti pada satu aturan.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Sifat Gambar yang Diperiksa Berurutan',
                        'kolom' => ['Sifat', 'Pertanyaan Pemeriksa'],
                        'baris' => [
                            ['Jumlah unsur', 'Bertambah, berkurang, atau tetap setiap langkah?'],
                            ['Arah hadap', 'Berputar berapa derajat dan ke arah mana?'],
                            ['Posisi', 'Berpindah mengikuti urutan apa?'],
                            ['Arsiran', 'Hitam-putihnya bertukar atau bertambah?'],
                            ['Ukuran', 'Membesar, mengecil, atau bergantian?'],
                            ['Sisi dan titik', 'Hitungannya membentuk deret apa?'],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/figural-arsiran.svg',
                        'alt' => 'Seri gambar grid dengan kotak hitam yang bertambah satu setiap langkah',
                        'caption' => 'Seri arsiran grid: jumlah kotak hitam bertambah satu pada setiap langkah. Hitung dulu jumlahnya, baru periksa posisinya.',
                    ],
                    [
                        'src' => 'images/materi/figural-rotasi.svg',
                        'alt' => 'Panah yang berputar sembilan puluh derajat searah jarum jam dan bayangan cerminnya',
                        'caption' => 'Rotasi dan pencerminan: panah berputar seperempat putaran searah jarum jam tiap langkah; bayangan cermin membalik kiri dan kanan.',
                    ],
                    [
                        'src' => 'images/materi/figural-titik-garis.svg',
                        'alt' => 'Segitiga, segiempat, dan segilima dengan jumlah sisi yang bertambah',
                        'caption' => 'Jumlah sisi bertambah satu setiap langkah: segitiga 3 sisi, segiempat 4 sisi, segilima 5 sisi, berikutnya segienam 6 sisi.',
                    ],
                    [
                        'src' => 'images/materi/figural-analogi.svg',
                        'alt' => 'Analogi gambar lingkaran di dalam persegi menjadi persegi di dalam lingkaran',
                        'caption' => 'Analogi gambar: unsur dalam dan unsur luar bertukar tempat. Terapkan perubahan yang sama pada pasangan berikutnya.',
                    ],
                    [
                        'src' => 'images/materi/figural-matriks.svg',
                        'alt' => 'Matriks gambar tiga kali tiga dengan satu sel kosong dan jumlah titik yang sama pada setiap baris',
                        'caption' => 'Penalaran matriks: jumlah titik pada setiap baris sama. Rumuskan pola dari baris lengkap, lalu terapkan pada baris bersel kosong.',
                    ],
                    [
                        'src' => 'images/materi/figural-ketidaksamaan.svg',
                        'alt' => 'Lima bangun dengan empat bangun bersisi genap dan satu bangun bersisi ganjil',
                        'caption' => 'Ketidaksamaan: empat bangun bersisi genap dan satu bersisi ganjil. Cari sifat yang dimiliki semua gambar kecuali satu.',
                    ],
                    [
                        'src' => 'images/materi/figural-serial.svg',
                        'alt' => 'Serial gambar titik yang berpindah mengelilingi sudut persegi searah jarum jam',
                        'caption' => 'Serial gambar: titik berpindah mengelilingi sudut persegi searah jarum jam. Bandingkan gambar yang berurutan untuk menemukan aturannya.',
                    ],
                ],
                'poin_penting' => [
                    'Periksa satu sifat pada satu waktu di seluruh seri gambar.',
                    'Hitung jumlah unsur terlebih dahulu; itu penyaring opsi tercepat.',
                    'Rotasi memutar bangun; pencerminan membalik kiri-kanan atau atas-bawah.',
                    'Pada analogi gambar, rumuskan perubahannya lalu terapkan pada pasangan kedua.',
                    'Penalaran matriks: uji pola pada baris atau kolom lengkap sebelum mengisi sel kosong.',
                    'Ketidaksamaan: temukan sifat yang dimiliki semua gambar kecuali satu.',
                    'Serial gambar: bandingkan gambar yang berurutan dan pisahkan aturan tiap unsur.',
                ],
                'jebakan' => [
                    'Memandang gambar secara keseluruhan tanpa membedah unsurnya.',
                    'Memilih hasil rotasi padahal soal meminta bayangan cermin.',
                    'Mengabaikan jumlah unsur dan hanya menebak dari bentuk yang mirip.',
                    'Menerapkan perubahan analogi secara terbalik.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Perhatikan seri gambar arsiran pada gambar di atas. Jumlah kotak hitam bertambah satu pada setiap langkah, yaitu 1, 2, 3, dan 4 kotak. Gambar berikutnya dalam seri memiliki kotak hitam sebanyak …',
                        'opsi' => ['3 kotak', '4 kotak', '5 kotak', '6 kotak', '8 kotak'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, hitung kotak hitam setiap gambar pada seri arsiran di atas: 1, 2, 3, lalu 4. Langkah 2, polanya bertambah satu setiap langkah. Langkah 3, gambar berikutnya memiliki 4 + 1 = 5 kotak hitam (C).',
                    ],
                    [
                        'soal' => 'Perhatikan gambar rotasi pada gambar di atas. Sebuah panah mula-mula menghadap ke atas, lalu berputar 90 derajat searah jarum jam pada setiap langkah. Setelah tiga kali berputar, panah menghadap ke …',
                        'opsi' => ['Atas', 'Kanan', 'Bawah', 'Kiri', 'Serong kanan atas'],
                        'kunci' => 'D',
                        'pembahasan' => 'Langkah 1, putaran pertama: dari atas menjadi menghadap kanan. Langkah 2, putaran kedua: dari kanan menjadi menghadap bawah. Langkah 3, putaran ketiga: dari bawah menjadi menghadap kiri (D).',
                    ],
                    [
                        'soal' => 'Perhatikan gambar jumlah titik dan garis pada gambar di atas. Seri bangunnya adalah segitiga, segiempat, lalu segilima. Bangun berikutnya dalam seri adalah …',
                        'opsi' => ['Segitiga', 'Segiempat', 'Segilima', 'Segienam', 'Lingkaran'],
                        'kunci' => 'D',
                        'pembahasan' => 'Langkah 1, hitung sisi setiap bangun: segitiga 3 sisi, segiempat 4 sisi, segilima 5 sisi. Langkah 2, jumlah sisi bertambah satu setiap langkah. Langkah 3, bangun berikutnya memiliki 6 sisi, yaitu segienam (D).',
                    ],
                    [
                        'soal' => 'Perhatikan gambar analogi pada gambar di atas. Lingkaran kecil di dalam persegi berubah menjadi persegi kecil di dalam lingkaran. Dengan perubahan yang sama, segitiga kecil di dalam lingkaran akan berubah menjadi …',
                        'opsi' => [
                            'Segitiga kecil di dalam persegi',
                            'Lingkaran kecil di dalam segitiga',
                            'Persegi kecil di dalam segitiga',
                            'Segitiga besar di dalam lingkaran',
                            'Lingkaran kecil di dalam persegi',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, perubahan pada pasangan pertama adalah unsur dalam dan unsur luar bertukar tempat. Langkah 2, terapkan pada pasangan kedua: segitiga yang semula di dalam berpindah ke luar, dan lingkaran yang semula di luar berpindah ke dalam. Langkah 3, hasilnya lingkaran kecil di dalam segitiga (B).',
                    ],
                    [
                        'soal' => 'Perhatikan gambar penalaran matriks pada gambar di atas. Jumlah titik pada setiap baris sama: baris pertama 2 + 3 + 4 = 9 titik dan baris kedua 1 + 5 + 3 = 9 titik. Baris ketiga berisi 4 titik, 2 titik, dan sel kosong. Jumlah titik pada sel kosong adalah …',
                        'opsi' => ['2 titik', '3 titik', '4 titik', '5 titik', '6 titik'],
                        'kunci' => 'B',
                        'pembahasan' => 'Langkah 1, jumlah titik setiap baris pada gambar matriks di atas adalah 9, dibuktikan oleh dua baris lengkap. Langkah 2, baris ketiga yang sudah terisi berjumlah 4 + 2 = 6 titik. Langkah 3, sel kosong harus berisi 9 - 6 = 3 titik (B).',
                    ],
                    [
                        'soal' => 'Perhatikan gambar ketidaksamaan pada gambar di atas. Bangun-bangunnya adalah persegi, segienam, segilima, persegi panjang, dan segidelapan. Bangun yang berbeda dari bangun lainnya adalah …',
                        'opsi' => ['Persegi', 'Segienam', 'Segilima', 'Persegi panjang', 'Segidelapan'],
                        'kunci' => 'C',
                        'pembahasan' => 'Langkah 1, hitung sisi setiap bangun pada gambar ketidaksamaan di atas: persegi 4, segienam 6, segilima 5, persegi panjang 4, dan segidelapan 8. Langkah 2, empat bangun bersisi genap dan hanya segilima yang bersisi ganjil. Langkah 3, bangun yang berbeda adalah segilima (C).',
                    ],
                    [
                        'soal' => 'Perhatikan gambar serial pada gambar di atas. Sebuah titik berpindah mengelilingi sudut persegi searah jarum jam: sudut kiri atas, sudut kanan atas, sudut kanan bawah, lalu sudut kiri bawah. Posisi titik pada gambar berikutnya adalah …',
                        'opsi' => ['Sudut kiri atas', 'Sudut kanan atas', 'Sudut kanan bawah', 'Sudut kiri bawah', 'Tengah persegi'],
                        'kunci' => 'A',
                        'pembahasan' => 'Langkah 1, urutan perpindahan titik pada gambar serial di atas bergerak searah jarum jam mengelilingi empat sudut persegi. Langkah 2, setelah sudut kiri bawah, perpindahan searah jarum jam berikutnya kembali ke sudut awal. Langkah 3, posisi berikutnya adalah sudut kiri atas (A).',
                    ],
                ],
                'tips' => 'Pada soal figural, sebutkan dalam hati apa yang berubah dari gambar ke gambar: jumlah, arah, posisi, atau arsiran. Begitu perubahannya terucap, jawabannya biasanya langsung terlihat.',
            ],
        ];
    }
}
