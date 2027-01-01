<?php

namespace App\Support;

/**
 * Konten materi belajar publik CATCPNS.
 *
 * Cara menambah materi baru:
 * - Tambah kategori baru sebagai elemen array di all() (kunci = slug URL),
 *   lalu daftarkan route + method controller-nya.
 * - Tambah bab cukup dengan menambah elemen di 'bab' kategori terkait.
 * Setiap bab: judul, slug (anchor), isi (paragraf), poin_penting,
 * contoh_soal (soal, opsi, kunci huruf A-E, pembahasan; boleh null), tips.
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
                'bab' => [
                    [
                        'judul' => 'Pancasila: Sejarah, Rumusan, dan Pengamalan',
                        'slug' => 'pancasila',
                        'isi' => [
                            'Pancasila lahir dari proses panjang perumusan dasar negara menjelang kemerdekaan. Pada sidang pertama BPUPKI (29 Mei–1 Juni 1945), beberapa tokoh menyampaikan gagasan dasar negara. Muhammad Yamin mengusulkan lima asas, Soepomo menekankan paham kekeluargaan dan negara integralistik, lalu Soekarno pada 1 Juni 1945 menyampaikan pidato yang kemudian dikenal sebagai lahirnya Pancasila, dengan usulan lima sila yang bisa diperas menjadi trisila dan ekasila gotong royong.',
                            'Setelah sidang pertama, Panitia Sembilan menyusun Piagam Jakarta pada 22 Juni 1945. Rumusan sila pertama dalam piagam itu sempat berbunyi "Ketuhanan dengan kewajiban menjalankan syariat Islam bagi pemeluk-pemeluknya". Demi persatuan, pada 18 Agustus 1945 PPKI mengesahkan UUD 1945 dengan rumusan final sila pertama "Ketuhanan Yang Maha Esa". Tanggal 1 Juni diperingati sebagai Hari Lahir Pancasila, sedangkan 1 Oktober diperingati sebagai Hari Kesaktian Pancasila.',
                            'Pancasila berkedudukan sebagai dasar negara, pandangan hidup bangsa, dan sumber dari segala sumber hukum. Artinya, peraturan perundang-undangan tidak boleh bertentangan dengan nilai Pancasila. Kelima sila merupakan satu kesatuan yang utuh dan saling menjiwai: sila pertama menjiwai sila-sila berikutnya, dan seterusnya. Nilai-nilainya digali dari kepribadian dan budaya bangsa sendiri, bukan impor dari ideologi asing.',
                            'Pengamalan Pancasila tampak dalam perilaku sehari-hari. Sila pertama: beribadah menurut agama masing-masing dan menghormati pemeluk agama lain. Sila kedua: memperlakukan sesama secara adil dan tidak semena-mena. Sila ketiga: mengutamakan kepentingan bangsa di atas kepentingan pribadi atau golongan. Sila keempat: mengutamakan musyawarah dan menghargai pendapat orang lain. Sila kelima: bersikap adil, suka bekerja keras, dan tidak bergaya hidup boros.',
                            'Dibanding ideologi lain, Pancasila bersifat terbuka dan tidak memaksakan satu tafsir tunggal. Liberalisme menekankan kebebasan individu, komunisme menekankan kepemilikan bersama dan menghapus kelas, sedangkan Pancasila menyeimbangkan kepentingan individu dan masyarakat, mengakui Tuhan, serta menjunjung musyawarah dan keadilan sosial. Soal TWK sering menguji kemampuan membedakan perilaku yang sesuai dan yang bertentangan dengan sila tertentu.',
                        ],
                        'poin_penting' => [
                            '1 Juni 1945: pidato Soekarno di BPUPKI, diperingati Hari Lahir Pancasila.',
                            '22 Juni 1945: Piagam Jakarta oleh Panitia Sembilan.',
                            '18 Agustus 1945: PPKI mengesahkan UUD 1945 dan rumusan final Pancasila.',
                            'Pancasila = dasar negara, pandangan hidup, sumber segala sumber hukum.',
                            'Lima sila adalah kesatuan utuh yang saling menjiwai, tidak bisa dipisah-pisah.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Seorang warga menolak ajakan tetangganya untuk memusuhi warga pendatang yang berbeda suku dan justru mengajak mereka ikut kerja bakti kampung. Sikap tersebut paling mencerminkan pengamalan Pancasila sila …',
                            'opsi' => ['Pertama', 'Kedua', 'Ketiga', 'Keempat', 'Kelima'],
                            'kunci' => 'C',
                            'pembahasan' => 'Menjaga persatuan dan mengutamakan kebersamaan di atas perbedaan suku adalah pengamalan sila ketiga, Persatuan Indonesia. Sila kedua lebih menekankan perlakuan adil dan manusiawi, sedangkan penekanan soal ini adalah persatuan.',
                        ],
                        'tips' => 'Untuk soal pengamalan sila, cari kata kunci: ibadah/toleransi agama (1), adil manusiawi/tolong-menolong (2), persatuan/cinta tanah air (3), musyawarah/demokrasi (4), keadilan sosial/kerja keras (5).',
                    ],
                    [
                        'judul' => 'UUD 1945: Sejarah, Amandemen, dan Pasal Penting',
                        'slug' => 'uud-1945',
                        'isi' => [
                            'UUD 1945 disusun oleh BPUPKI dan disahkan PPKI pada 18 Agustus 1945, sehari setelah proklamasi. Dalam perjalanan sejarah, Indonesia pernah memakai Konstitusi RIS (1949) dan UUDS 1950, lalu kembali ke UUD 1945 melalui Dekrit Presiden 5 Juli 1959. Setelah reformasi, UUD 1945 diamandemen empat kali: 1999, 2000, 2001, dan 2002. Amandemen tidak mengubah Pembukaan, bentuk negara kesatuan, dan sistem presidensial.',
                            'Perubahan besar hasil amandemen antara lain: presiden dan wakil presiden dipilih langsung oleh rakyat dengan masa jabatan maksimal dua periode, terbentuknya DPD dan Mahkamah Konstitusi, penguatan DPR, pengaturan hak asasi manusia, serta otonomi daerah. Kedaulatan berada di tangan rakyat dan dilaksanakan menurut UUD (Pasal 1 ayat 2), dan Indonesia adalah negara hukum (Pasal 1 ayat 3).',
                            'Pasal-pasal yang sering keluar antara lain Pasal 27 tentang hak dan kewajiban warga negara, Pasal 28A–28J tentang HAM, Pasal 29 tentang kemerdekaan beragama, Pasal 30 tentang pertahanan dan keamanan, Pasal 31 tentang pendidikan (anggaran pendidikan minimal 20 persen), Pasal 32 tentang kebudayaan, Pasal 33 tentang perekonomian, Pasal 34 tentang fakir miskin dan anak terlantar dipelihara negara, serta Pasal 36 tentang bahasa negara, yaitu Bahasa Indonesia.',
                            'HAM dalam Pasal 28A–28J mencakup hak untuk hidup, hak berkeluarga, hak mengembangkan diri, hak atas kepastian hukum yang adil, hak beragama dan berkeyakinan, hak berkomunikasi dan memperoleh informasi, hak atas rasa aman, hak untuk tidak disiksa, hingga kewajiban menghormati HAM orang lain (Pasal 28J). Hak yang tidak dapat dikurangi dalam keadaan apa pun disebut hak asasi yang bersifat non-derogable, misalnya hak hidup dan hak untuk tidak disiksa.',
                            'Perbedaan hak dan kewajiban warga negara juga sering diuji. Contoh hak: mendapat pendidikan, pekerjaan yang layak, dan perlindungan hukum. Contoh kewajiban: menaati hukum, membayar pajak, dan ikut serta dalam usaha pertahanan dan keamanan negara. Warga negara Indonesia diatur lebih lanjut dalam UU Nomor 12 Tahun 2006 tentang Kewarganegaraan, yang menganut asas ius sanguinis (keturunan) sebagai asas utama.',
                        ],
                        'poin_penting' => [
                            'Disahkan 18 Agustus 1945 oleh PPKI; diamandemen 4 kali (1999–2002).',
                            'Pembukaan UUD 1945 tidak diubah; memuat dasar negara dan tujuan negara.',
                            'Pasal 1 ayat 2: kedaulatan di tangan rakyat. Pasal 1 ayat 3: negara hukum.',
                            'HAM diatur Pasal 28A–28J; pendidikan Pasal 31; bahasa negara Pasal 36.',
                            'Tujuan negara ada di alinea keempat Pembukaan UUD 1945.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Anggaran pendidikan sekurang-kurangnya 20 persen dari APBN dan APBD diatur dalam UUD 1945 Pasal …',
                            'opsi' => ['27 ayat (2)', '28C ayat (1)', '31 ayat (4)', '33 ayat (3)', '34 ayat (1)'],
                            'kunci' => 'C',
                            'pembahasan' => 'Pasal 31 mengatur pendidikan dan kebudayaan. Ayat (4) menyebutkan negara memprioritaskan anggaran pendidikan sekurang-kurangnya 20 persen dari APBN serta APBD.',
                        ],
                        'tips' => 'Hafalkan peta pasal: 27 hak-kewajiban, 28 HAM, 29 agama, 30 pertahanan, 31 pendidikan, 33 ekonomi, 34 kesejahteraan, 36 bahasa. Soal pasal hampir selalu bisa dijawab dari peta ini.',
                    ],
                    [
                        'judul' => 'NKRI, Otonomi Daerah, dan Wawasan Nusantara',
                        'slug' => 'nkri',
                        'isi' => [
                            'Negara Kesatuan Republik Indonesia adalah bentuk negara yang ditegaskan Pasal 1 ayat (1) UUD 1945 dan tidak dapat diubah, termasuk melalui amandemen (Pasal 37 ayat 5). Dalam negara kesatuan, kedaulatan tertinggi berada pada pemerintah pusat, tetapi daerah diberi kewenangan mengatur urusannya sendiri melalui otonomi daerah. Ini berbeda dengan negara federal, di mana negara bagian memiliki kedaulatan sendiri.',
                            'Otonomi daerah diatur dalam Pasal 18, 18A, dan 18B UUD 1945 serta UU Pemerintahan Daerah. Daerah provinsi, kabupaten, dan kota memiliki pemerintahan daerah dan DPRD. Urusan yang tetap menjadi kewenangan pusat antara lain politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama. Daerah khusus dan istimewa seperti DKI Jakarta, DI Yogyakarta, Aceh, dan Papua diakui keberadaannya.',
                            'Wawasan Nusantara adalah cara pandang bangsa Indonesia tentang diri dan lingkungannya sebagai satu kesatuan politik, ekonomi, sosial budaya, dan pertahanan keamanan. Konsep ini berakar dari Deklarasi Djuanda 13 Desember 1957 yang menyatakan laut di antara pulau-pulau Indonesia adalah bagian wilayah Indonesia, sehingga wilayah negara tidak terpecah-pecah. Pengakuan internasionalnya diperkuat Konvensi Hukum Laut PBB (UNCLOS) 1982.',
                            'Unsur negara menurut hukum internasional meliputi rakyat, wilayah, pemerintahan yang berdaulat, dan pengakuan negara lain. Wilayah Indonesia meliputi daratan, perairan, dan ruang udara di atasnya, termasuk Zona Ekonomi Eksklusif (ZEE) sejauh 200 mil laut dari garis pangkal. Ancaman terhadap NKRI dapat berupa separatisme, terorisme, radikalisme, dan konflik horizontal yang memecah persatuan.',
                        ],
                        'poin_penting' => [
                            'Bentuk negara kesatuan tidak dapat diubah (Pasal 37 ayat 5).',
                            'Otonomi daerah: Pasal 18, 18A, 18B; urusan pusat antara lain pertahanan, keamanan, agama, moneter.',
                            'Deklarasi Djuanda 13 Desember 1957: dasar wawasan nusantara dan negara kepulauan.',
                            'Unsur negara: rakyat, wilayah, pemerintah berdaulat, pengakuan negara lain.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Berikut ini yang merupakan urusan pemerintahan yang tetap menjadi kewenangan pemerintah pusat adalah …',
                            'opsi' => ['Pengelolaan pasar tradisional', 'Politik luar negeri', 'Pengelolaan taman kota', 'Izin usaha mikro daerah', 'Pengelolaan perpustakaan daerah'],
                            'kunci' => 'B',
                            'pembahasan' => 'Politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama adalah urusan absolut pemerintah pusat. Opsi lain adalah urusan yang dapat diselenggarakan daerah.',
                        ],
                        'tips' => 'Ingat enam urusan absolut pusat dengan singkatan: luar negeri, pertahanan, keamanan, yustisi, moneter-fiskal, agama. Di luar itu, umumnya bisa jadi urusan daerah.',
                    ],
                    [
                        'judul' => 'Bhinneka Tunggal Ika dan Integrasi Nasional',
                        'slug' => 'bhinneka-tunggal-ika',
                        'isi' => [
                            'Bhinneka Tunggal Ika berarti berbeda-beda tetapi tetap satu. Semboyan ini diambil dari kitab Sutasoma karya Empu Tantular pada masa Kerajaan Majapahit, yang semula menekankan kerukunan antara umat Hindu dan Buddha. Maknanya kini meluas: keberagaman suku, agama, ras, bahasa, dan budaya adalah kekayaan yang harus dirawat dalam satu kesatuan bangsa Indonesia.',
                            'Keberagaman Indonesia sangat besar: ratusan suku bangsa, lebih dari 700 bahasa daerah, dan enam agama yang diakui negara ditambah aliran kepercayaan. Keberagaman ini bisa menjadi kekuatan bila dikelola dengan toleransi, tetapi bisa menjadi sumber konflik bila diprovokasi isu SARA. Karena itu, sikap yang diuji dalam TWK biasanya adalah menghargai perbedaan, tidak memaksakan kehendak, dan mengutamakan dialog.',
                            'Integrasi nasional adalah proses menyatukan berbagai perbedaan menjadi kesatuan yang utuh. Faktor pendukungnya antara lain kesamaan sejarah perjuangan, bahasa Indonesia sebagai bahasa persatuan, Pancasila sebagai ideologi bersama, dan rasa senasib sepenanggungan. Faktor penghambatnya antara lain kesenjangan pembangunan antarwilayah, fanatisme sempit, dan provokasi yang memecah belah.',
                            'Contoh perilaku yang mencerminkan Bhinneka Tunggal Ika: menghormati teman yang sedang beribadah, tidak mengejek logat atau budaya daerah lain, menggunakan bahasa Indonesia saat berkomunikasi antardaerah, dan ikut menjaga keamanan saat perayaan agama lain. Sebaliknya, ujaran kebencian berbasis SARA dan penolakan keberadaan kelompok lain bertentangan dengan semangat semboyan ini.',
                        ],
                        'poin_penting' => [
                            'Sumber: kitab Sutasoma, Empu Tantular, masa Majapahit.',
                            'Makna: keberagaman suku, agama, ras, budaya tetap satu bangsa.',
                            'Bahasa Indonesia berperan sebagai bahasa persatuan.',
                            'Integrasi nasional diperkuat Pancasila dan kesamaan sejarah; dilemahkan isu SARA dan kesenjangan.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Semboyan Bhinneka Tunggal Ika diambil dari kitab Sutasoma karya …',
                            'opsi' => ['Empu Prapanca', 'Empu Tantular', 'Empu Kanwa', 'Empu Sedah', 'Empu Panuluh'],
                            'kunci' => 'B',
                            'pembahasan' => 'Kitab Sutasoma ditulis Empu Tantular pada masa Majapahit. Empu Prapanca dikenal dengan kitab Negarakertagama.',
                        ],
                        'tips' => 'Bedakan Tantular (Sutasoma, Bhinneka) dan Prapanca (Negarakertagama, Majapahit). Dua nama ini paling sering tertukar di soal.',
                    ],
                    [
                        'judul' => 'Tata Negara dan Lembaga-Lembaga Negara',
                        'slug' => 'tata-negara',
                        'isi' => [
                            'Setelah amandemen, lembaga negara utama Indonesia meliputi MPR, DPR, DPD, Presiden, Mahkamah Agung (MA), Mahkamah Konstitusi (MK), Komisi Yudisial (KY), dan Badan Pemeriksa Keuangan (BPK). MPR terdiri atas anggota DPR dan DPD, bertugas mengubah dan menetapkan UUD, melantik presiden dan wakil presiden, serta memberhentikan presiden menurut UUD. MPR tidak lagi memilih presiden karena presiden dipilih langsung rakyat.',
                            'DPR memegang kekuasaan membentuk undang-undang bersama presiden, serta fungsi anggaran dan pengawasan. DPD mewakili daerah, ikut membahas rancangan undang-undang tertentu yang berkaitan dengan daerah, dan memberi pertimbangan. Presiden memegang kekuasaan pemerintahan, mengangkat menteri, dan merupakan panglima tertinggi TNI. Masa jabatan presiden lima tahun dan hanya boleh dipilih kembali satu kali masa jabatan.',
                            'Kekuasaan kehakiman dijalankan MA dan badan peradilan di bawahnya, serta MK. MK berwenang menguji undang-undang terhadap UUD, memutus sengketa kewenangan lembaga negara, memutus pembubaran partai politik, dan memutus perselisihan hasil pemilu. KY mengusulkan pengangkatan hakim agung dan menjaga kehormatan hakim. BPK memeriksa pengelolaan dan tanggung jawab keuangan negara.',
                            'Pemilu diselenggarakan oleh KPU yang bersifat nasional, tetap, dan mandiri, diawasi Bawaslu, dan sengketa prosesnya ditangani DKPP. Asas pemilu adalah langsung, umum, bebas, rahasia, jujur, dan adil (luber jurdil). Peserta pemilu legislatif adalah partai politik, sedangkan pemilihan DPD diikuti perseorangan. Pemilu dilaksanakan setiap lima tahun sekali.',
                            'Indonesia menganut pemisahan kekuasaan dengan checks and balances: legislatif membuat undang-undang, eksekutif menjalankan pemerintahan, yudikatif mengadili. Tidak ada lembaga yang berkuasa mutlak; misalnya RUU harus dibahas bersama DPR dan presiden, dan undang-undang dapat diuji MK. Pemahaman fungsi tiap lembaga ini adalah materi TWK yang paling rutin keluar.',
                        ],
                        'poin_penting' => [
                            'MPR = DPR + DPD; mengubah UUD, melantik presiden.',
                            'DPR: legislasi, anggaran, pengawasan. DPD: mewakili daerah.',
                            'MK: uji UU terhadap UUD dan sengketa hasil pemilu. MA: peradilan tertinggi.',
                            'BPK: memeriksa keuangan negara. KY: usul hakim agung dan kehormatan hakim.',
                            'Asas pemilu: luber jurdil; penyelenggara KPU, pengawas Bawaslu.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Lembaga negara yang berwenang menguji undang-undang terhadap Undang-Undang Dasar adalah …',
                            'opsi' => ['Mahkamah Agung', 'Mahkamah Konstitusi', 'Komisi Yudisial', 'Dewan Perwakilan Rakyat', 'Badan Pemeriksa Keuangan'],
                            'kunci' => 'B',
                            'pembahasan' => 'Pengujian undang-undang terhadap UUD (judicial review) adalah kewenangan Mahkamah Konstitusi. Mahkamah Agung menguji peraturan di bawah undang-undang terhadap undang-undang.',
                        ],
                        'tips' => 'Kunci beda MK vs MA: MK menguji UU terhadap UUD, MA menguji peraturan di bawah UU terhadap UU. Ini jebakan klasik.',
                    ],
                    [
                        'judul' => 'Demokrasi Indonesia dan Demokrasi Pancasila',
                        'slug' => 'demokrasi',
                        'isi' => [
                            'Demokrasi berarti pemerintahan dari rakyat, oleh rakyat, dan untuk rakyat. Di Indonesia, demokrasi berkembang melalui beberapa fase: demokrasi liberal atau parlementer (1950–1959) dengan banyak partai dan kabinet yang sering berganti, demokrasi terpimpin (1959–1966) yang memusatkan kekuasaan pada presiden, demokrasi Pancasila masa Orde Baru yang menekankan stabilitas, lalu era reformasi sejak 1998 yang membuka kebebasan pers, multipartai, dan pemilihan langsung.',
                            'Demokrasi Pancasila adalah demokrasi yang berlandaskan nilai Pancasila: kedaulatan rakyat dilaksanakan dengan hikmat kebijaksanaan dalam permusyawaratan perwakilan, mengutamakan musyawarah untuk mufakat, menghargai hak asasi, dan tidak memaksakan kehendak mayoritas secara sewenang-wenang. Keputusan diambil dengan mempertimbangkan kepentingan bersama, bukan sekadar menang jumlah suara.',
                            'Ciri negara demokrasi antara lain adanya pemilu yang bebas dan berkala, kebebasan berpendapat dan berserikat, perlindungan HAM, persamaan kedudukan di depan hukum, dan peradilan yang merdeka. Partisipasi warga dapat berupa ikut pemilu, menyampaikan aspirasi secara santun, mengawasi kebijakan publik, dan aktif di organisasi kemasyarakatan.',
                            'Ancaman bagi demokrasi antara lain politik uang, hoaks dan ujaran kebencian, intoleransi, serta apatisme warga. Sebagai ASN, sikap yang diharapkan adalah netral dalam politik praktis, melayani semua warga tanpa membedakan pilihan politik, dan tidak menggunakan fasilitas negara untuk kepentingan golongan.',
                        ],
                        'poin_penting' => [
                            'Fase demokrasi: liberal (1950–1959), terpimpin (1959–1966), Orde Baru, reformasi (1998–sekarang).',
                            'Demokrasi Pancasila: musyawarah mufakat, hikmat kebijaksanaan, menghargai HAM.',
                            'Ciri demokrasi: pemilu bebas, kebebasan berpendapat, peradilan merdeka.',
                            'ASN wajib netral dan tidak berpihak pada partai atau calon tertentu.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Pengambilan keputusan dalam demokrasi Pancasila pada dasarnya mengutamakan …',
                            'opsi' => ['Suara terbanyak tanpa diskusi', 'Musyawarah untuk mencapai mufakat', 'Keputusan pimpinan tertinggi', 'Kekuatan kelompok mayoritas', 'Instruksi pemerintah pusat'],
                            'kunci' => 'B',
                            'pembahasan' => 'Demokrasi Pancasila mengutamakan musyawarah untuk mufakat yang dipimpin hikmat kebijaksanaan. Pemungutan suara adalah jalan terakhir bila mufakat tidak tercapai.',
                        ],
                        'tips' => 'Kalau soal menanyakan ciri demokrasi Pancasila, jawaban yang memuat musyawarah, mufakat, dan kepentingan bersama hampir selalu benar.',
                    ],
                    [
                        'judul' => 'Sejarah Indonesia: Pergerakan, Proklamasi, hingga Reformasi',
                        'slug' => 'sejarah-indonesia',
                        'isi' => [
                            'Kesadaran nasional tumbuh melalui organisasi pergerakan. Budi Utomo berdiri 20 Mei 1908 dan diperingati sebagai Hari Kebangkitan Nasional. Sarekat Islam (1912) menjadi organisasi massa besar pertama, Indische Partij (1912) pertama kali mengusung cita-cita kemerdekaan, dan PNI (1927) dipimpin Soekarno. Puncak persatuan pemuda adalah Sumpah Pemuda 28 Oktober 1928: satu tanah air, satu bangsa, satu bahasa, yaitu Indonesia.',
                            'Pada masa pendudukan Jepang, dibentuk BPUPKI (1945) untuk menyiapkan kemerdekaan. Setelah Jepang menyerah kepada Sekutu, terjadi perbedaan pendapat antara golongan tua dan muda mengenai waktu proklamasi; Soekarno dan Hatta dibawa ke Rengasdengklok pada 16 Agustus 1945. Teks proklamasi disusun di rumah Laksamana Maeda dan dibacakan Soekarno pada 17 Agustus 1945 pukul 10.00 di Jalan Pegangsaan Timur 56, Jakarta.',
                            'Mempertahankan kemerdekaan diwarnai pertempuran Surabaya 10 November 1945 (Hari Pahlawan), agresi militer Belanda I (1947) dan II (1948), Perjanjian Linggarjati, Renville, dan Konferensi Meja Bundar (1949) yang menghasilkan pengakuan kedaulatan. Peristiwa penting lain: pemberontakan PKI Madiun 1948, DI/TII, PRRI/Permesta, serta G30S/PKI 1965 yang menewaskan enam jenderal dan satu perwira, diperingati sebagai Hari Kesaktian Pancasila 1 Oktober.',
                            'Orde Lama berakhir dan Orde Baru di bawah Soeharto menekankan pembangunan dan stabilitas, tetapi diwarnai pembatasan kebebasan politik dan korupsi, kolusi, nepotisme. Krisis moneter 1997–1998 memicu gerakan reformasi; Soeharto mengundurkan diri 21 Mei 1998 dan digantikan B.J. Habibie. Era reformasi membawa amandemen UUD, otonomi daerah, kebebasan pers, dan pemilu langsung.',
                            'Sejarah dunia yang sering disinggung antara lain Perang Dunia I (1914–1918) dan II (1939–1945), berdirinya PBB pada 24 Oktober 1945, Konferensi Asia-Afrika di Bandung tahun 1955 yang melahirkan Dasasila Bandung, serta Gerakan Non-Blok. Indonesia dikenal dengan politik luar negeri bebas dan aktif: bebas menentukan sikap, aktif ikut menciptakan perdamaian dunia.',
                        ],
                        'poin_penting' => [
                            '20 Mei 1908 Budi Utomo; 28 Oktober 1928 Sumpah Pemuda.',
                            '17 Agustus 1945 proklamasi; 18 Agustus 1945 UUD 1945 disahkan.',
                            '10 November 1945 Hari Pahlawan; 1 Oktober Hari Kesaktian Pancasila.',
                            '21 Mei 1998 Soeharto mundur, awal reformasi.',
                            'Konferensi Asia-Afrika Bandung 1955; politik luar negeri bebas aktif.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Peristiwa Rengasdengklok pada 16 Agustus 1945 pada dasarnya bertujuan …',
                            'opsi' => ['Menyusun teks proklamasi', 'Mendesak Soekarno-Hatta segera memproklamasikan kemerdekaan', 'Membentuk PPKI', 'Melawan tentara Jepang', 'Mengadakan sidang BPUPKI'],
                            'kunci' => 'B',
                            'pembahasan' => 'Golongan muda membawa Soekarno dan Hatta ke Rengasdengklok untuk mendesak agar proklamasi segera dilaksanakan tanpa menunggu janji kemerdekaan dari Jepang.',
                        ],
                        'tips' => 'Buat garis waktu 1908–1928–1945–1949–1959–1965–1998. Mayoritas soal sejarah TWK adalah urutan peristiwa dan tanggal penting.',
                    ],
                    [
                        'judul' => 'Bela Negara dan Wawasan Kebangsaan',
                        'slug' => 'bela-negara',
                        'isi' => [
                            'Bela negara adalah sikap dan perilaku warga negara yang dijiwai kecintaan kepada NKRI berdasarkan Pancasila dan UUD 1945. Pasal 27 ayat (3) UUD 1945 menyatakan setiap warga negara berhak dan wajib ikut serta dalam usaha pertahanan dan keamanan negara. Pasal 30 menegaskan pertahanan dan keamanan dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta (sishankamrata), dengan TNI dan Polri sebagai kekuatan utama dan rakyat sebagai kekuatan pendukung.',
                            'Bela negara tidak selalu berarti mengangkat senjata. Nilai dasarnya meliputi cinta tanah air, sadar berbangsa dan bernegara, yakin pada Pancasila sebagai ideologi negara, rela berkorban untuk bangsa, dan memiliki kemampuan awal bela negara. Dalam kehidupan sehari-hari wujudnya antara lain belajar sungguh-sungguh, membayar pajak, menjaga ketertiban, menggunakan produk dalam negeri, dan menyaring hoaks yang memecah persatuan.',
                            'Ancaman terhadap negara kini tidak hanya militer, tetapi juga nonmiliter: terorisme, narkoba, korupsi, penyebaran hoaks, serangan siber, dan lunturnya rasa kebangsaan. Ketahanan nasional adalah kondisi dinamis bangsa dalam menghadapi ancaman tersebut, mencakup aspek ideologi, politik, ekonomi, sosial budaya, dan pertahanan keamanan.',
                            'Sebagai calon ASN, bela negara tercermin dalam integritas, disiplin, pelayanan yang tulus, dan kesediaan ditempatkan di seluruh wilayah Indonesia. Soal TWK biasanya menyajikan situasi sehari-hari lalu menanyakan tindakan yang paling mencerminkan bela negara atau cinta tanah air.',
                        ],
                        'poin_penting' => [
                            'Dasar hukum: Pasal 27 ayat (3) dan Pasal 30 UUD 1945.',
                            'Sistem: pertahanan keamanan rakyat semesta; TNI-Polri kekuatan utama.',
                            'Nilai dasar: cinta tanah air, sadar berbangsa, yakin Pancasila, rela berkorban, kemampuan awal.',
                            'Ancaman modern: hoaks, narkoba, korupsi, serangan siber, terorisme.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Tindakan berikut yang paling mencerminkan bela negara dalam kehidupan sehari-hari adalah …',
                            'opsi' => ['Membeli barang impor agar terlihat bergengsi', 'Menyebarkan berita yang belum jelas kebenarannya', 'Membayar pajak tepat waktu dan menjaga ketertiban lingkungan', 'Menolak bertugas di daerah terpencil', 'Menghindari kegiatan gotong royong'],
                            'kunci' => 'C',
                            'pembahasan' => 'Membayar pajak dan menjaga ketertiban adalah wujud nyata bela negara nonmiliter. Opsi lain justru melemahkan persatuan dan tanggung jawab warga negara.',
                        ],
                        'tips' => 'Pilih opsi yang aktif dan bermanfaat bagi bangsa, bukan yang pasif atau mementingkan diri sendiri.',
                    ],
                    [
                        'judul' => 'Bahasa Indonesia: EYD, Kalimat Efektif, dan Kata Baku',
                        'slug' => 'bahasa-indonesia',
                        'isi' => [
                            'Bahasa Indonesia adalah bahasa negara (Pasal 36 UUD 1945) dan bahasa persatuan yang diikrarkan dalam Sumpah Pemuda. Fungsinya antara lain bahasa resmi kenegaraan, bahasa pengantar pendidikan, alat perhubungan antardaerah, dan alat pengembangan kebudayaan serta ilmu pengetahuan. Penggunaannya yang baik mengikuti kaidah Ejaan yang Disempurnakan (EYD) dan tata bahasa baku.',
                            'Penulisan yang sering diuji: huruf kapital untuk nama orang, nama geografi, dan awal kalimat; penulisan kata depan di, ke, dari yang dipisah dari kata berikutnya (di rumah, ke sekolah), berbeda dengan awalan di- yang disambung (dibaca, ditulis); partikel -lah, -kah, -pun yang umumnya disambung, kecuali pun yang berarti juga dalam frasa seperti apa pun dan siapa pun.',
                            'Kata baku yang sering tertukar antara lain: aktif (bukan aktip), analisis (bukan analisa), apotek, atlet, ijazah, izin (bukan ijin), jadwal, karier, kualitas, kuantitas, praktik (kata benda dan kerja sama-sama praktik), risiko, sistem, teknik, dan zaman. Kata serapan dari bahasa asing disesuaikan ejaannya, misalnya quality menjadi kualitas.',
                            'Kalimat efektif adalah kalimat yang hemat, jelas, dan sesuai kaidah: subjek dan predikat jelas, tidak bertele-tele, tidak menggunakan kata yang mubazir seperti "para hadirin sekalian" atau "demi untuk", serta sejajar dalam perincian. Soal TWK bahasa Indonesia biasanya menanyakan perbaikan kalimat, penulisan kata yang benar, atau makna istilah dalam kalimat.',
                        ],
                        'poin_penting' => [
                            'Bahasa negara diatur Pasal 36 UUD 1945.',
                            'Kata depan di/ke/dari dipisah; awalan di- disambung.',
                            'Kata baku: izin, karier, risiko, analisis, praktik, jadwal, zaman.',
                            'Kalimat efektif: hemat, jelas, subjek-predikat tegas, tanpa kata mubazir.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Penulisan kata yang benar menurut kaidah bahasa Indonesia adalah …',
                            'opsi' => ['Ijin', 'Apotik', 'Karier', 'Resiko', 'Analisa'],
                            'kunci' => 'C',
                            'pembahasan' => 'Bentuk bakunya adalah karier. Ijin seharusnya izin, apotik seharusnya apotek, resiko seharusnya risiko, dan analisa seharusnya analisis.',
                        ],
                        'tips' => 'Buat daftar kata baku yang sering salah dari latihan soal; daftar itu berulang terus di TWK.',
                    ],
                ],
            ],
            'tiu' => [
                'slug' => 'tiu',
                'judul' => 'Materi TIU',
                'singkat' => 'TIU',
                'ikon' => 'ti-calculator',
                'warna' => '#2563eb',
                'deskripsi' => 'Tes Intelegensia Umum: verbal, numerik, dan logika. Kuncinya kecepatan dan ketepatan, bukan hafalan rumus yang rumit.',
                'meta_description' => 'Materi TIU SKD CPNS lengkap: sinonim antonim, analogi kata, aritmetika, perbandingan, statistika, jarak waktu kecepatan, himpunan, barisan deret, logika, dan figural, plus contoh soal pembahasan.',
                'bab' => [
                    [
                        'judul' => 'Verbal: Sinonim dan Antonim',
                        'slug' => 'verbal-sinonim-antonim',
                        'isi' => [
                            'Soal sinonim menanyakan persamaan arti kata, sedangkan antonim menanyakan lawan kata. Kata yang diuji biasanya kata serapan atau kata yang jarang dipakai sehari-hari, misalnya cermat (teliti), lugas (jelas dan tegas), kendala (hambatan), dan mumpuni (mampu atau ahli). Cara tercepat adalah memperbanyak kosakata lewat membaca dan mencatat kata asing yang ditemui saat latihan.',
                            'Jebakan yang sering muncul adalah kata yang bunyinya mirip tetapi artinya berbeda, serta kata yang memiliki lebih dari satu makna. Perhatikan konteks: kata "bisa" bisa berarti dapat atau racun ular. Bila ragu, eliminasi opsi yang jelas tidak berhubungan, lalu pilih yang paling dekat maknanya, karena dalam sinonim tidak selalu ada kata yang artinya persis sama.',
                            'Untuk antonim, pastikan lawan katanya benar-benar berlawanan, bukan sekadar berbeda. Lawan kata "tinggi" adalah "rendah", bukan "pendek" bila konteksnya bangunan, dan sebaliknya untuk orang. Perhatikan juga imbuhan negatif seperti tidak, anti, dan non yang bisa membalik arti.',
                        ],
                        'poin_penting' => [
                            'Sinonim = persamaan arti; antonim = lawan arti.',
                            'Waspadai kata bermakna ganda dan kata berbunyi mirip.',
                            'Perbanyak kosakata dari latihan; kata yang sama sering berulang.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Sinonim kata "cermat" adalah …',
                            'opsi' => ['Cepat', 'Teliti', 'Kuat', 'Tegas', 'Berani'],
                            'kunci' => 'B',
                            'pembahasan' => 'Cermat berarti penuh perhatian dan teliti dalam memeriksa sesuatu, sehingga sinonimnya adalah teliti.',
                        ],
                        'tips' => 'Targetkan soal verbal selesai di bawah 30 detik. Bila tidak tahu artinya, tebak dari eliminasi dan lanjut, jangan habiskan waktu.',
                    ],
                    [
                        'judul' => 'Analogi Kata',
                        'slug' => 'analogi-kata',
                        'isi' => [
                            'Analogi kata menguji hubungan antara dua kata, lalu mencari pasangan lain dengan hubungan yang sama. Bentuknya biasanya A : B = C : …, atau dua pasangan yang harus sejajar. Langkah pertama bukan menebak kata, melainkan menyebutkan hubungan A dan B dalam satu kalimat pendek, misalnya "burung menggunakan sayap untuk terbang" atau "dokter bekerja di rumah sakit".',
                            'Jenis hubungan yang sering muncul: fungsi (pisau : memotong), tempat (guru : sekolah), sebab-akibat (api : panas), bagian-keseluruhan (roda : mobil), sifat (es : dingin), profesi dan alat (nelayan : jaring), serta lawan kata. Urutan hubungan juga penting: bila A adalah alat dan B adalah pengguna, pasangan berikutnya harus mengikuti urutan yang sama.',
                            'Setelah hubungan dirumuskan, uji setiap opsi dengan kalimat yang sama. Opsi pengecoh biasanya berhubungan dengan kata soal tetapi hubungannya berbeda jenis atau terbalik urutannya.',
                        ],
                        'poin_penting' => [
                            'Rumuskan hubungan kata pertama dalam satu kalimat.',
                            'Perhatikan jenis hubungan dan urutannya.',
                            'Uji semua opsi dengan kalimat hubungan yang sama.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'NELAYAN : JARING = PETANI : …',
                            'opsi' => ['Sawah', 'Cangkul', 'Padi', 'Panen', 'Pupuk'],
                            'kunci' => 'B',
                            'pembahasan' => 'Hubungannya adalah profesi dan alat kerjanya: nelayan menggunakan jaring, petani menggunakan cangkul. Sawah adalah tempat, padi adalah hasil.',
                        ],
                        'tips' => 'Selalu buat kalimat hubungan dulu sebelum melihat opsi; ini menghindari jebakan kata yang sekadar berkaitan.',
                    ],
                    [
                        'judul' => 'Aritmetika, Persen, dan Untung-Rugi',
                        'slug' => 'aritmetika-persen',
                        'isi' => [
                            'Aritmetika TIU meliputi operasi hitung campuran, pecahan, desimal, persen, dan soal untung-rugi atau diskon. Urutan pengerjaan: tanda kurung, pangkat dan akar, kali dan bagi, lalu tambah dan kurang. Menguasai perkalian dasar, kuadrat 1–30, dan pecahan yang setara persen (1/4 = 25 persen, 1/5 = 20 persen, 1/8 = 12,5 persen) akan sangat mempercepat pengerjaan tanpa kalkulator.',
                            'Persen berarti per seratus. Kenaikan atau penurunan persen selalu dihitung dari nilai awal. Diskon bertingkat tidak bisa langsung dijumlahkan: diskon 50 persen lalu 20 persen berarti harga akhir adalah 0,5 × 0,8 = 0,4 dari harga awal, jadi total diskonnya 60 persen, bukan 70 persen.',
                            'Pada soal untung-rugi, untung adalah harga jual dikurangi harga beli, dan persentase untung dihitung terhadap harga beli. Bruto adalah berat kotor, tara adalah berat kemasan, dan neto adalah berat bersih: neto = bruto − tara. Bunga tunggal dihitung dari pokok dikali persen bunga dikali lama waktu.',
                        ],
                        'poin_penting' => [
                            'Urutan operasi: kurung, pangkat/akar, kali/bagi, tambah/kurang.',
                            'Persen perubahan dihitung dari nilai awal.',
                            'Diskon bertingkat dikalikan faktornya, bukan dijumlahkan.',
                            'Persen untung-rugi dihitung terhadap harga beli.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Sebuah tas seharga Rp400.000 mendapat diskon 25 persen, lalu pembeli mendapat potongan lagi 10 persen dari harga setelah diskon. Harga yang dibayar adalah …',
                            'opsi' => ['Rp260.000', 'Rp270.000', 'Rp280.000', 'Rp300.000', 'Rp320.000'],
                            'kunci' => 'B',
                            'pembahasan' => 'Setelah diskon 25 persen harga menjadi 0,75 × 400.000 = 300.000. Potongan 10 persen berikutnya membuat harga 0,9 × 300.000 = 270.000.',
                        ],
                        'tips' => 'Ubah persen menjadi pengali desimal (diskon 25 persen = kali 0,75). Cara ini jauh lebih cepat daripada menghitung potongan satu per satu.',
                    ],
                    [
                        'judul' => 'Perbandingan dan Skala',
                        'slug' => 'perbandingan-skala',
                        'isi' => [
                            'Perbandingan senilai berarti dua besaran naik dan turun bersama: makin banyak pekerja dengan kemampuan sama dalam waktu yang sama, makin banyak hasil. Perbandingan berbalik nilai berarti satu naik, yang lain turun: makin banyak pekerja, makin singkat waktu menyelesaikan pekerjaan yang sama. Mengenali jenisnya adalah separuh penyelesaian soal.',
                            'Soal perbandingan umur sering memakai selisih yang tetap: selisih umur dua orang tidak berubah dari tahun ke tahun, sedangkan perbandingannya berubah. Strategi aman adalah memisalkan umur sekarang sebagai kelipatan perbandingan, misalnya 3x dan 5x, lalu gunakan keterangan selisih atau jumlah untuk mencari x.',
                            'Skala pada peta adalah perbandingan jarak di peta dengan jarak sebenarnya. Skala 1 : 250.000 berarti 1 cm di peta sama dengan 250.000 cm atau 2,5 km sebenarnya. Perhatikan satuan sebelum menghitung agar tidak tertukar antara cm, m, dan km.',
                        ],
                        'poin_penting' => [
                            'Senilai: naik bersama. Berbalik nilai: satu naik, satu turun.',
                            'Selisih umur tetap, perbandingan umur berubah.',
                            'Skala = jarak peta : jarak sebenarnya; samakan satuan dulu.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Perbandingan umur Ani dan Budi sekarang 3 : 5. Selisih umur mereka 8 tahun. Umur Budi sekarang adalah …',
                            'opsi' => ['12 tahun', '16 tahun', '20 tahun', '24 tahun', '28 tahun'],
                            'kunci' => 'C',
                            'pembahasan' => 'Misalkan umur Ani 3x dan Budi 5x. Selisihnya 2x = 8 sehingga x = 4. Umur Budi = 5 × 4 = 20 tahun.',
                        ],
                        'tips' => 'Tulis perbandingan sebagai kelipatan x. Hampir semua soal perbandingan selesai dengan satu persamaan sederhana.',
                    ],
                    [
                        'judul' => 'Persamaan, Pertidaksamaan, dan Soal Cerita',
                        'slug' => 'persamaan-soal-cerita',
                        'isi' => [
                            'Soal cerita TIU pada dasarnya adalah persamaan linear yang dibungkus cerita: umur, uang, campuran, atau pekerjaan bersama. Langkahnya selalu sama: misalkan yang ditanyakan sebagai x, terjemahkan kalimat soal menjadi persamaan, selesaikan, lalu periksa apakah jawabannya masuk akal dengan cerita.',
                            'Untuk pekerjaan bersama, gunakan kecepatan kerja per satuan waktu. Jika A menyelesaikan pekerjaan dalam 6 jam dan B dalam 3 jam, kecepatan gabungannya adalah 1/6 + 1/3 = 1/2 pekerjaan per jam, sehingga selesai dalam 2 jam. Menjumlahkan waktu secara langsung adalah kesalahan paling umum.',
                            'Pertidaksamaan muncul pada soal batas nilai, misalnya nilai minimal agar lulus. Perhatikan arah tanda: mengalikan atau membagi kedua ruas dengan bilangan negatif membalik tanda pertidaksamaan. Pada soal nilai rata-rata kelulusan, hitung total nilai yang dibutuhkan lalu kurangi nilai yang sudah ada.',
                        ],
                        'poin_penting' => [
                            'Misalkan x, terjemahkan cerita, selesaikan, periksa kewajaran.',
                            'Pekerjaan bersama: jumlahkan kecepatan (1/waktu), bukan waktunya.',
                            'Kali/bagi bilangan negatif membalik tanda pertidaksamaan.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'A dapat menyelesaikan pekerjaan dalam 6 jam, B dalam 3 jam. Jika dikerjakan bersama, pekerjaan selesai dalam …',
                            'opsi' => ['1,5 jam', '2 jam', '2,5 jam', '4,5 jam', '9 jam'],
                            'kunci' => 'B',
                            'pembahasan' => 'Kecepatan gabungan = 1/6 + 1/3 = 1/2 pekerjaan per jam, jadi waktu yang dibutuhkan adalah 2 jam.',
                        ],
                        'tips' => 'Bila opsi jawaban mudah disubstitusikan, coba opsi tengah ke cerita soal. Kadang lebih cepat daripada membuat persamaan.',
                    ],
                    [
                        'judul' => 'Statistika Dasar: Mean, Median, Modus',
                        'slug' => 'statistika-dasar',
                        'isi' => [
                            'Mean atau rata-rata adalah jumlah semua data dibagi banyaknya data. Median adalah nilai tengah setelah data diurutkan; bila banyaknya data genap, median adalah rata-rata dua nilai tengah. Modus adalah nilai yang paling sering muncul. Ketiganya disebut ukuran pemusatan data dan sangat sering keluar dalam TIU.',
                            'Soal rata-rata gabungan diselesaikan dengan total, bukan merata-ratakan rata-rata. Jika kelas A berisi 20 siswa dengan rata-rata 70 dan kelas B berisi 30 siswa dengan rata-rata 80, rata-rata gabungannya adalah (20×70 + 30×80) : 50 = 76. Prinsip total ini juga dipakai untuk soal nilai tambahan dan nilai yang harus dicapai.',
                            'Pada data berkelompok sederhana atau diagram batang, bacalah nilai dan frekuensinya dengan teliti. Kesalahan terbanyak bukan pada rumus, melainkan salah membaca angka pada tabel atau grafik.',
                        ],
                        'poin_penting' => [
                            'Mean = jumlah data : banyak data.',
                            'Median = nilai tengah data terurut; modus = nilai tersering.',
                            'Rata-rata gabungan dihitung dari total nilai dan total data.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Nilai ulangan lima siswa adalah 60, 70, 70, 80, dan 90. Median dan modus data tersebut berturut-turut adalah …',
                            'opsi' => ['70 dan 70', '74 dan 70', '70 dan 80', '80 dan 70', '74 dan 80'],
                            'kunci' => 'A',
                            'pembahasan' => 'Data sudah terurut, nilai tengahnya 70 sehingga median 70. Nilai yang paling sering muncul adalah 70, jadi modus juga 70.',
                        ],
                        'tips' => 'Urutkan data dulu sebelum mencari median. Jangan tertukar antara mean dan median saat membaca soal.',
                    ],
                    [
                        'judul' => 'Jarak, Waktu, dan Kecepatan',
                        'slug' => 'jarak-waktu-kecepatan',
                        'isi' => [
                            'Hubungan dasarnya sederhana: jarak = kecepatan × waktu. Dari rumus ini, kecepatan = jarak : waktu dan waktu = jarak : kecepatan. Tantangan soal TIU biasanya pada satuan: km/jam ke m/detik dikali 1000/3600 atau dibagi 3,6. Samakan satuan sebelum menghitung.',
                            'Soal berpapasan: dua kendaraan bergerak saling mendekat, kecepatan relatifnya adalah jumlah kecepatan keduanya. Waktu bertemu = jarak awal : (kecepatan A + kecepatan B). Soal menyusul: kendaraan di belakang lebih cepat, kecepatan relatifnya adalah selisih kecepatan, dan waktu menyusul = jarak awal : (kecepatan pengejar − kecepatan yang dikejar).',
                            'Kecepatan rata-rata perjalanan pulang-pergi bukan rata-rata biasa dari dua kecepatan, melainkan total jarak dibagi total waktu. Bila berangkat 60 km/jam dan pulang 40 km/jam pada jarak yang sama, kecepatan rata-ratanya 48 km/jam, bukan 50 km/jam.',
                        ],
                        'poin_penting' => [
                            'Jarak = kecepatan × waktu; samakan satuan.',
                            'Berpapasan: kecepatan dijumlah. Menyusul: kecepatan dikurang.',
                            'Kecepatan rata-rata = total jarak : total waktu.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Dua kota berjarak 240 km. Mobil A berangkat dari kota pertama dengan kecepatan 60 km/jam, mobil B dari kota kedua berlawanan arah dengan kecepatan 60 km/jam. Keduanya berpapasan setelah …',
                            'opsi' => ['1 jam', '1,5 jam', '2 jam', '2,5 jam', '4 jam'],
                            'kunci' => 'C',
                            'pembahasan' => 'Kecepatan relatif berpapasan = 60 + 60 = 120 km/jam. Waktu bertemu = 240 : 120 = 2 jam.',
                        ],
                        'tips' => 'Gambar garis sederhana dan tandai arah gerak. Berpapasan tambah, menyusul kurang.',
                    ],
                    [
                        'judul' => 'Himpunan dan Diagram Venn',
                        'slug' => 'himpunan',
                        'isi' => [
                            'Soal himpunan TIU biasanya bercerita tentang kegemaran atau kegiatan sekelompok orang, misalnya yang suka matematika, bahasa, keduanya, atau tidak keduanya. Kuncinya adalah menggambar diagram Venn dua atau tiga lingkaran lalu mengisi dari irisan paling dalam terlebih dahulu.',
                            'Rumus dasar dua himpunan: banyak anggota gabungan = anggota A + anggota B − anggota irisan. Bila ada yang tidak termasuk keduanya, jumlah seluruh orang adalah gabungan ditambah yang tidak keduanya. Kesalahan umum adalah menjumlahkan A dan B tanpa mengurangkan irisan sehingga yang ikut keduanya terhitung dua kali.',
                            'Untuk tiga himpunan, isi irisan ketiganya dulu, lalu irisan dua himpunan dikurangi irisan tiga, baru bagian yang hanya satu himpunan. Mengisi dari dalam ke luar membuat soal yang tampak rumit menjadi hitungan sederhana.',
                        ],
                        'poin_penting' => [
                            'Gabungan = A + B − irisan.',
                            'Isi diagram Venn dari irisan paling dalam.',
                            'Jangan lupa kelompok yang tidak termasuk keduanya.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Dari 40 siswa, 25 suka matematika, 20 suka bahasa Inggris, dan 10 suka keduanya. Siswa yang tidak suka keduanya ada …',
                            'opsi' => ['0 orang', '5 orang', '10 orang', '15 orang', '20 orang'],
                            'kunci' => 'B',
                            'pembahasan' => 'Yang suka minimal satu = 25 + 20 − 10 = 35. Yang tidak suka keduanya = 40 − 35 = 5 orang.',
                        ],
                        'tips' => 'Selalu gambar Venn, walau soalnya terlihat mudah. Irisan adalah sumber kesalahan terbesar.',
                    ],
                    [
                        'judul' => 'Barisan dan Deret',
                        'slug' => 'barisan-deret',
                        'isi' => [
                            'Barisan aritmetika memiliki selisih tetap antar suku, misalnya 3, 7, 11, 15 dengan beda 4. Suku ke-n adalah a + (n−1)b. Barisan geometri memiliki rasio tetap, misalnya 2, 6, 18, 54 dengan rasio 3; suku ke-n adalah a × r pangkat (n−1). Deret adalah jumlah suku-sukunya.',
                            'Tidak semua pola TIU adalah aritmetika atau geometri murni. Pola lain yang sering muncul: selisih yang membesar teratur (2, 3, 5, 8, 12 selisihnya 1, 2, 3, 4), kuadrat dan kubik, bilangan prima, Fibonacci (suku berikutnya jumlah dua suku sebelumnya), serta pola dua lapis yang bergantian. Langkah pertama selalu menulis selisih antar suku.',
                            'Pola huruf juga bisa muncul, misalnya A, C, F, J dengan lompatan yang membesar. Ubah huruf menjadi nomor urutnya (A=1, B=2, dan seterusnya) lalu perlakukan seperti barisan angka.',
                        ],
                        'poin_penting' => [
                            'Aritmetika: selisih tetap. Geometri: rasio tetap.',
                            'Tulis selisih antar suku untuk menemukan pola bertingkat.',
                            'Kenali kuadrat, prima, dan Fibonacci.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Suku berikutnya dari barisan 2, 3, 5, 8, 12, … adalah …',
                            'opsi' => ['15', '16', '17', '18', '20'],
                            'kunci' => 'C',
                            'pembahasan' => 'Selisihnya 1, 2, 3, 4, sehingga selisih berikutnya 5. Suku berikutnya = 12 + 5 = 17.',
                        ],
                        'tips' => 'Jangan langsung menebak rumus; tulis selisihnya dulu di kertas coretan. Pola biasanya langsung terlihat.',
                    ],
                    [
                        'judul' => 'Logika: Silogisme, Negasi, dan Analitis',
                        'slug' => 'logika',
                        'isi' => [
                            'Silogisme menarik kesimpulan dari dua premis. Misalnya semua ASN wajib disiplin, Budi adalah ASN, maka Budi wajib disiplin. Perhatikan kata semua, sebagian, dan tidak ada: dari "sebagian A adalah B" tidak bisa disimpulkan "semua A adalah B". Kesimpulan yang sah harus pasti benar, bukan sekadar mungkin benar.',
                            'Negasi atau ingkaran membalik nilai kebenaran pernyataan. Negasi dari "semua siswa lulus" adalah "ada siswa yang tidak lulus", bukan "semua siswa tidak lulus". Negasi dari "jika p maka q" adalah "p dan tidak q". Kontraposisi dari "jika p maka q" adalah "jika tidak q maka tidak p" dan selalu bernilai sama dengan pernyataan awal, sedangkan kebalikannya belum tentu benar.',
                            'Soal logika analitis menyajikan urutan, posisi duduk, atau jadwal dengan beberapa syarat. Cara menyelesaikannya adalah membuat tabel atau garis urutan, memasukkan syarat yang paling pasti dulu, lalu mengeliminasi kemungkinan. Jangan mengandalkan ingatan; coretan yang rapi membuat soal ini jauh lebih mudah.',
                        ],
                        'poin_penting' => [
                            'Kesimpulan silogisme harus pasti, bukan mungkin.',
                            'Negasi "semua" adalah "ada yang tidak".',
                            'Kontraposisi selalu setara dengan pernyataan awal.',
                            'Analitis: buat tabel atau garis urutan, mulai dari syarat paling pasti.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Semua peserta yang lulus SKD mengikuti SKB. Dina tidak mengikuti SKB. Kesimpulan yang tepat adalah …',
                            'opsi' => ['Dina lulus SKD', 'Dina tidak lulus SKD', 'Dina mungkin lulus SKD', 'Semua peserta tidak lulus SKD', 'Tidak dapat disimpulkan'],
                            'kunci' => 'B',
                            'pembahasan' => 'Ini kontraposisi: jika lulus SKD maka mengikuti SKB, setara dengan jika tidak mengikuti SKB maka tidak lulus SKD. Jadi Dina tidak lulus SKD.',
                        ],
                        'tips' => 'Untuk soal jika-maka, cari kontraposisinya. Opsi yang membalik tanpa menegasikan hampir selalu salah.',
                    ],
                    [
                        'judul' => 'Figural: Pola Gambar',
                        'slug' => 'figural',
                        'isi' => [
                            'Soal figural menampilkan deretan gambar dan menanyakan gambar berikutnya, gambar yang berbeda, atau hasil pencerminan dan perputaran. Karena gambar tidak bisa dijelaskan hanya dengan kata, yang perlu dikuasai adalah jenis polanya: jumlah sisi atau titik yang bertambah, elemen yang berputar searah atau berlawanan jarum jam, elemen yang muncul dan hilang bergantian, serta bayangan cermin dan putaran 90 atau 180 derajat.',
                            'Strategi mengerjakannya adalah mengamati satu elemen dalam satu waktu. Misalnya hanya perhatikan titik hitam: berpindah ke mana setiap langkah? Lalu elemen lain: bertambah atau berkurang? Memecah gambar menjadi elemen-elemen kecil membuat pola yang tampak rumit menjadi sederhana.',
                            'Pada soal pencerminan, bayangan cermin tegak membalik kiri-kanan tetapi atas-bawah tetap; cermin mendatar membalik atas-bawah. Pada putaran, perhatikan arah dan besar sudutnya. Latihan figural paling efektif dilakukan dengan banyak contoh gambar, jadi manfaatkan paket soal figural di CATCPNS setelah membaca bab ini.',
                        ],
                        'poin_penting' => [
                            'Amati satu elemen dalam satu waktu: posisi, jumlah, arah putar.',
                            'Pola umum: bertambah, berputar, muncul-hilang bergantian.',
                            'Cermin tegak membalik kiri-kanan; cermin datar membalik atas-bawah.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Sebuah segitiga, lalu segi empat, lalu segi lima, dan seterusnya. Bangun berikutnya setelah segi enam adalah …',
                            'opsi' => ['Segi lima', 'Segi enam', 'Segi tujuh', 'Segi delapan', 'Lingkaran'],
                            'kunci' => 'C',
                            'pembahasan' => 'Jumlah sisinya bertambah satu setiap langkah: 3, 4, 5, 6, sehingga berikutnya 7 sisi, yaitu segi tujuh. Prinsip hitung elemen seperti ini juga berlaku pada titik, garis, dan arsiran.',
                        ],
                        'tips' => 'Hitung elemennya: sisi, titik, garis, arsiran. Sebagian besar pola figural adalah hitungan yang berubah teratur.',
                    ],
                ],
            ],
            'tkp' => [
                'slug' => 'tkp',
                'judul' => 'Materi TKP',
                'singkat' => 'TKP',
                'ikon' => 'ti-user-heart',
                'warna' => '#db2777',
                'deskripsi' => 'Tes Karakteristik Pribadi: tidak ada jawaban salah, yang ada skor 1 sampai 5. Pelajari enam aspeknya dan cara memilih respons terbaik sebagai calon ASN.',
                'meta_description' => 'Materi TKP SKD CPNS lengkap: pelayanan publik, jejaring kerja, sosial budaya, teknologi informasi, profesionalisme, anti radikalisme, integritas, strategi skor 5, dan contoh soal pembahasan.',
                'bab' => [
                    [
                        'judul' => 'Gambaran Umum TKP dan Enam Aspeknya',
                        'slug' => 'gambaran-umum-tkp',
                        'isi' => [
                            'TKP mengukur karakteristik pribadi yang dibutuhkan untuk bekerja sebagai ASN, bukan pengetahuan. Setiap soal menyajikan situasi kerja atau kehidupan sehari-hari dengan lima pilihan tindakan. Tidak ada jawaban yang dianggap salah mutlak; setiap opsi diberi skor 1 sampai 5, dan opsi dengan skor 5 adalah tindakan yang paling ideal menurut nilai-nilai ASN.',
                            'Enam aspek yang dinilai adalah pelayanan publik, jejaring kerja, sosial budaya, teknologi informasi, profesionalisme, dan anti radikalisme. Di samping itu, integritas dan kejujuran menjadi benang merah di hampir semua soal. Karena jumlah soalnya paling banyak dalam SKD dan setiap soal bernilai sampai 5, TKP adalah penyumbang skor terbesar sekaligus penentu kelulusan yang sering diremehkan.',
                            'Prinsip dasar memilih jawaban TKP: dahulukan kepentingan publik dan tugas di atas kenyamanan pribadi, bersikap aktif mencari solusi bukan menghindar atau menyalahkan, tetap sopan dan menghargai orang lain, serta bertindak sesuai aturan. Opsi yang pasif, menunggu perintah untuk hal yang jelas, atau menyerahkan masalah ke orang lain biasanya berskor rendah.',
                        ],
                        'poin_penting' => [
                            'Setiap opsi berskor 1–5; pilih tindakan paling ideal sebagai ASN.',
                            'Enam aspek: pelayanan publik, jejaring kerja, sosial budaya, TI, profesionalisme, anti radikalisme.',
                            'Aktif, solutif, dan mendahulukan kepentingan publik biasanya skor tertinggi.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Anda melihat antrean layanan di kantor Anda sangat panjang dan beberapa warga mulai mengeluh, padahal itu bukan bidang tugas Anda. Tindakan terbaik adalah …',
                            'opsi' => ['Membiarkan karena bukan tugas saya', 'Ikut mengeluh bersama warga', 'Menawarkan bantuan mengarahkan antrean dan memberi informasi kepada warga', 'Meminta warga pulang dan kembali besok', 'Menunggu atasan memerintahkan saya membantu'],
                            'kunci' => 'C',
                            'pembahasan' => 'Membantu secara aktif walau di luar bidang tugas menunjukkan kepedulian pelayanan publik. Menunggu perintah untuk hal yang jelas menunjukkan sikap pasif.',
                        ],
                        'tips' => 'Bayangkan diri sebagai ASN teladan yang dinilai atasan dan masyarakat. Opsi yang paling proaktif dan bermanfaat hampir selalu skor 5.',
                    ],
                    [
                        'judul' => 'Aspek Pelayanan Publik',
                        'slug' => 'pelayanan-publik',
                        'isi' => [
                            'Aspek pelayanan publik menilai keramahan, kecepatan, dan kepedulian dalam melayani masyarakat. ASN adalah pelayan publik, bukan penguasa yang harus dilayani. Sikap yang diharapkan: menyapa dengan sopan, mendengarkan keluhan sampai selesai, memberi informasi yang jelas, dan membantu sampai urusan warga tuntas atau jelas tindak lanjutnya.',
                            'Situasi yang sering muncul: warga marah karena layanan lambat, warga lanjut usia kesulitan mengisi formulir, antrean panjang, atau warga meminta diprioritaskan dengan imbalan. Respons terbaik selalu menenangkan, menjelaskan prosedur dengan sabar, membantu secara wajar tanpa melanggar aturan, dan menolak imbalan dengan sopan.',
                            'Hindari opsi yang membentak, menyuruh warga menunggu tanpa kepastian, mengarahkan ke calo, atau melayani berdasarkan kedekatan pribadi. Pelayanan yang adil berarti antrean dan prosedur berlaku sama untuk semua, termasuk kenalan dan keluarga sendiri.',
                        ],
                        'poin_penting' => [
                            'Ramah, sabar, informatif, dan membantu sampai tuntas.',
                            'Prosedur berlaku sama untuk semua; tolak imbalan dan calo.',
                            'Warga marah dihadapi dengan tenang dan penjelasan yang jelas.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Seorang warga lanjut usia kesulitan mengisi formulir layanan dan tampak kebingungan. Tindakan Anda adalah …',
                            'opsi' => ['Menyuruhnya meminta bantuan keluarganya di rumah', 'Membantu membacakan dan mengisikan formulir sesuai data yang ia sampaikan', 'Mengabaikan karena antrean masih panjang', 'Memintanya kembali lain hari', 'Memberikan formulir kosong dan membiarkannya berusaha sendiri'],
                            'kunci' => 'B',
                            'pembahasan' => 'Membantu warga yang kesulitan adalah inti pelayanan publik yang inklusif, selama data yang diisi sesuai keterangan warga dan prosedur tetap dipatuhi.',
                        ],
                        'tips' => 'Pilih opsi yang paling membantu warga tanpa melanggar aturan. Membantu itu baik, memanipulasi data atau memotong antrean itu buruk.',
                    ],
                    [
                        'judul' => 'Aspek Jejaring Kerja',
                        'slug' => 'jejaring-kerja',
                        'isi' => [
                            'Jejaring kerja menilai kemampuan bekerja sama, membangun hubungan, dan berkoordinasi dengan rekan, atasan, maupun pihak luar. ASN jarang bekerja sendiri; hampir semua tugas melibatkan tim dan instansi lain. Sikap yang dinilai baik adalah terbuka, mau berbagi informasi, menghargai pendapat rekan, dan aktif membangun komunikasi.',
                            'Situasi khasnya: perbedaan pendapat dalam tim, rekan yang sulit diajak kerja sama, tugas yang membutuhkan bantuan unit lain, atau atasan memberi tugas mendadak. Respons terbaik adalah mengajak berdiskusi, mencari titik temu, menawarkan bantuan, dan menjaga hubungan baik tanpa mengorbankan kualitas pekerjaan.',
                            'Opsi yang menghindar, bekerja sendiri karena merasa paling bisa, menyalahkan rekan di depan umum, atau memutus komunikasi biasanya berskor rendah. Sebaliknya, opsi yang mengajak kolaborasi dan menyelesaikan masalah bersama hampir selalu berskor tinggi.',
                        ],
                        'poin_penting' => [
                            'Terbuka, kooperatif, dan aktif berkomunikasi.',
                            'Perbedaan pendapat diselesaikan dengan diskusi, bukan permusuhan.',
                            'Bantu rekan dan jaga hubungan dengan unit lain.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Dalam rapat tim, pendapat Anda berbeda dengan mayoritas rekan mengenai cara menyelesaikan proyek. Sikap terbaik adalah …',
                            'opsi' => ['Diam dan mengikuti saja tanpa menyampaikan pendapat', 'Memaksakan pendapat karena merasa paling benar', 'Menyampaikan pendapat dengan alasan yang jelas dan menerima keputusan bersama', 'Keluar dari tim', 'Mengeluhkan keputusan tim kepada rekan lain di belakang'],
                            'kunci' => 'C',
                            'pembahasan' => 'Menyampaikan pendapat secara terbuka lalu menerima keputusan bersama menunjukkan kerja sama yang sehat. Diam total dan memaksakan kehendak sama-sama kurang baik.',
                        ],
                        'tips' => 'Cari opsi yang mengandung diskusi, koordinasi, dan kerja sama. Kata-kata itu penanda skor tinggi pada aspek ini.',
                    ],
                    [
                        'judul' => 'Aspek Sosial Budaya',
                        'slug' => 'sosial-budaya',
                        'isi' => [
                            'Aspek sosial budaya menilai kepekaan terhadap keberagaman dan kemampuan beradaptasi di lingkungan yang berbeda suku, agama, bahasa, dan kebiasaan. Indonesia sangat majemuk dan ASN bisa ditempatkan di mana saja, sehingga sikap menghargai perbedaan adalah syarat mutlak.',
                            'Situasi yang sering diuji: penempatan di daerah dengan budaya yang asing, rekan kerja berbeda keyakinan yang sedang beribadah, warga yang menggunakan bahasa daerah, atau tradisi setempat yang belum dikenal. Respons terbaik adalah menghormati, mempelajari, dan menyesuaikan diri tanpa kehilangan prinsip, serta ikut berpartisipasi secara wajar dalam kegiatan masyarakat.',
                            'Menolak penempatan karena perbedaan budaya, mengejek kebiasaan setempat, atau memaksakan kebiasaan sendiri adalah sikap berskor rendah. Sebaliknya, kemauan belajar bahasa dan adat setempat menunjukkan adaptasi yang baik.',
                        ],
                        'poin_penting' => [
                            'Hormati perbedaan suku, agama, bahasa, dan adat.',
                            'Adaptasi aktif: pelajari budaya dan bahasa setempat.',
                            'Siap ditempatkan di seluruh wilayah Indonesia.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Anda ditempatkan di daerah yang bahasa dan adatnya sangat berbeda dari daerah asal Anda. Sikap terbaik adalah …',
                            'opsi' => ['Meminta dipindahkan ke daerah asal', 'Bergaul hanya dengan sesama pendatang', 'Mempelajari bahasa dan adat setempat serta bergaul dengan masyarakat', 'Tetap memakai kebiasaan sendiri dan mengabaikan adat setempat', 'Bekerja seperlunya sampai masa tugas selesai'],
                            'kunci' => 'C',
                            'pembahasan' => 'Mempelajari dan menghormati budaya setempat adalah wujud adaptasi sosial budaya yang diharapkan dari ASN.',
                        ],
                        'tips' => 'Opsi yang menunjukkan kemauan beradaptasi dan menghargai perbedaan hampir selalu yang terbaik.',
                    ],
                    [
                        'judul' => 'Aspek Teknologi Informasi',
                        'slug' => 'teknologi-informasi',
                        'isi' => [
                            'Aspek teknologi informasi menilai kemauan dan kemampuan memanfaatkan teknologi untuk bekerja, serta kesadaran keamanan digital. ASN masa kini diharapkan melek aplikasi perkantoran, layanan daring, dan sistem informasi instansi, serta mau mempelajari teknologi baru yang diterapkan di kantor.',
                            'Situasi khasnya: kantor menerapkan aplikasi baru, rekan kesulitan menggunakan sistem, data penting harus dijaga kerahasiaannya, atau muncul tawaran memakai aplikasi tidak resmi. Respons terbaik adalah mempelajari dengan antusias, membantu rekan belajar, menjaga kata sandi dan data, serta menggunakan perangkat dan aplikasi resmi.',
                            'Menolak teknologi baru karena merasa cara lama lebih nyaman, membagikan kata sandi, atau mengunggah data kantor ke layanan pribadi adalah sikap berskor rendah. Sebaliknya, mengusulkan pemanfaatan teknologi untuk mempercepat layanan menunjukkan inisiatif yang baik.',
                        ],
                        'poin_penting' => [
                            'Mau belajar dan memakai teknologi baru untuk bekerja.',
                            'Jaga kerahasiaan data dan kata sandi.',
                            'Gunakan aplikasi resmi; bantu rekan yang kesulitan.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Kantor Anda menerapkan aplikasi layanan baru yang belum Anda kuasai. Tindakan terbaik adalah …',
                            'opsi' => ['Tetap memakai cara manual karena sudah terbiasa', 'Mempelajari aplikasi tersebut dan bertanya bila mengalami kesulitan', 'Menunggu sampai ditegur atasan', 'Meminta rekan mengerjakan bagian saya', 'Mengeluh bahwa aplikasi baru merepotkan'],
                            'kunci' => 'B',
                            'pembahasan' => 'Kemauan belajar teknologi baru adalah inti aspek ini. Bertahan pada cara lama dan menunggu teguran menunjukkan sikap pasif.',
                        ],
                        'tips' => 'Pilih opsi yang belajar, mencoba, dan memanfaatkan teknologi secara aman.',
                    ],
                    [
                        'judul' => 'Aspek Profesionalisme',
                        'slug' => 'profesionalisme',
                        'isi' => [
                            'Profesionalisme menilai tanggung jawab, disiplin, dan komitmen terhadap pekerjaan. ASN profesional menyelesaikan tugas tepat waktu, bekerja sesuai standar, mau meningkatkan kompetensi, dan tidak mencampurkan urusan pribadi dengan pekerjaan. Ia juga berani mengakui kesalahan dan memperbaikinya.',
                            'Situasi yang sering muncul: tugas menumpuk menjelang tenggat, kesalahan dalam laporan, kesempatan pelatihan, atau perintah atasan yang bertentangan dengan aturan. Respons terbaik adalah mengatur prioritas, bekerja lembur seperlunya, mengakui dan memperbaiki kesalahan, mengikuti pelatihan dengan sungguh-sungguh, dan menolak perintah yang melanggar aturan dengan cara yang sopan.',
                            'Menunda pekerjaan, menyalahkan orang lain atas kesalahan sendiri, dan menolak tugas tambahan yang masih dalam lingkup pekerjaan adalah sikap berskor rendah. Profesionalisme juga berarti tetap bekerja baik meski tidak diawasi.',
                        ],
                        'poin_penting' => [
                            'Disiplin, tepat waktu, dan bertanggung jawab atas hasil kerja.',
                            'Akui kesalahan dan perbaiki, jangan menyalahkan orang lain.',
                            'Terus tingkatkan kompetensi; tetap berintegritas meski tak diawasi.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Anda menyadari ada kesalahan angka pada laporan yang sudah Anda serahkan kepada atasan. Tindakan terbaik adalah …',
                            'opsi' => ['Diam saja berharap tidak ada yang menyadari', 'Menyalahkan rekan yang membantu menyusun laporan', 'Segera melapor kepada atasan dan menyampaikan laporan perbaikan', 'Memperbaiki diam-diam tanpa memberi tahu siapa pun', 'Menunggu atasan menemukan kesalahan itu'],
                            'kunci' => 'C',
                            'pembahasan' => 'Mengakui kesalahan dan segera memperbaikinya adalah profesionalisme dan integritas. Diam atau menyalahkan orang lain berskor rendah.',
                        ],
                        'tips' => 'Pilih opsi yang bertanggung jawab dan memperbaiki keadaan, bukan yang menghindar atau mencari kambing hitam.',
                    ],
                    [
                        'judul' => 'Aspek Anti Radikalisme',
                        'slug' => 'anti-radikalisme',
                        'isi' => [
                            'Aspek anti radikalisme menilai komitmen terhadap Pancasila, NKRI, dan penolakan terhadap paham yang ingin mengganti dasar negara atau menggunakan kekerasan atas nama agama dan ideologi. ASN wajib setia kepada Pancasila dan UUD 1945 serta menjadi teladan toleransi di masyarakat.',
                            'Situasi yang diuji antara lain: ajakan mengikuti kelompok yang menolak Pancasila, penyebaran konten intoleran di grup percakapan, rekan yang menghasut membenci kelompok lain, atau ceramah yang mengajak melawan negara. Respons terbaik adalah menolak dengan tegas namun santun, tidak ikut menyebarkan, mengingatkan rekan, dan melaporkan kepada pihak berwenang bila ada indikasi pelanggaran hukum.',
                            'Sikap diam dan membiarkan hasutan menyebar biasanya berskor lebih rendah daripada sikap aktif menolak dan mengedukasi. Namun tindakan main hakim sendiri atau kekerasan juga bukan jawaban; jalur yang benar adalah persuasif dan melalui aparat atau atasan.',
                        ],
                        'poin_penting' => [
                            'Setia pada Pancasila, UUD 1945, dan NKRI.',
                            'Tolak ajakan radikal dan konten intoleran; jangan ikut menyebarkan.',
                            'Ingatkan rekan dan laporkan indikasi pelanggaran melalui jalur resmi.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Di grup percakapan kantor, seorang rekan membagikan konten yang menghasut kebencian terhadap kelompok agama tertentu. Tindakan terbaik adalah …',
                            'opsi' => ['Ikut membagikan ke grup lain', 'Diam saja karena bukan urusan saya', 'Mengingatkan rekan tersebut dan tidak meneruskan konten itu', 'Membalas dengan hasutan terhadap kelompoknya', 'Keluar dari grup tanpa berkata apa-apa'],
                            'kunci' => 'C',
                            'pembahasan' => 'Mengingatkan secara santun dan menghentikan penyebaran menunjukkan sikap anti radikalisme yang aktif. Diam saja kurang baik, membalas hasutan jelas buruk.',
                        ],
                        'tips' => 'Aktif menolak dan mengedukasi lebih baik daripada diam. Kekerasan dan main hakim sendiri selalu salah.',
                    ],
                    [
                        'judul' => 'Integritas: Kejujuran dan Anti Korupsi',
                        'slug' => 'integritas',
                        'isi' => [
                            'Integritas adalah kesesuaian antara perkataan dan perbuatan, serta keberanian berpegang pada kebenaran meski tidak menguntungkan diri sendiri. Bagi ASN, integritas berarti tidak menerima gratifikasi, tidak memanipulasi data dan laporan, tidak menyalahgunakan wewenang dan fasilitas negara, serta berani melaporkan pelanggaran.',
                            'Situasi khas TKP: warga memberi uang terima kasih setelah dilayani, atasan meminta memanipulasi laporan, rekan mengajak mark-up anggaran, atau kesempatan memakai kendaraan dinas untuk urusan pribadi. Respons terbaik selalu menolak dengan sopan, mengembalikan atau melaporkan gratifikasi sesuai aturan, dan tetap bekerja sesuai prosedur.',
                            'Alasan seperti "semua orang juga begitu", "jumlahnya kecil", atau "tidak ada yang tahu" adalah tanda opsi berskor rendah. Integritas justru diuji saat tidak ada yang mengawasi dan saat menolak terasa tidak enak, misalnya menolak pemberian dari atasan atau kenalan dekat.',
                        ],
                        'poin_penting' => [
                            'Tolak gratifikasi dan suap, sekecil apa pun.',
                            'Jangan manipulasi data, laporan, dan anggaran.',
                            'Fasilitas negara hanya untuk tugas negara.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Setelah urusannya selesai, seorang warga menyelipkan amplop berisi uang sebagai tanda terima kasih kepada Anda. Tindakan terbaik adalah …',
                            'opsi' => ['Menerimanya karena warga memberi dengan ikhlas', 'Menerima lalu membaginya dengan rekan satu ruangan', 'Menolak dengan sopan dan menjelaskan bahwa melayani adalah tugas Anda', 'Menerima karena jumlahnya tidak besar', 'Meminta warga memberikannya kepada atasan saya'],
                            'kunci' => 'C',
                            'pembahasan' => 'Menolak gratifikasi dengan sopan adalah integritas ASN. Alasan ikhlas, jumlah kecil, atau dibagi rata tetap merupakan penerimaan yang dilarang.',
                        ],
                        'tips' => 'Setiap opsi yang menerima imbalan, sekecil apa pun alasannya, pasti bukan skor 5.',
                    ],
                    [
                        'judul' => 'Strategi Skor 5 dan Membedakan Opsi yang Mirip',
                        'slug' => 'strategi-skor-5',
                        'isi' => [
                            'Kesulitan TKP bukan menemukan jawaban yang baik, melainkan memilih yang terbaik di antara beberapa opsi yang sama-sama terdengar baik. Kuncinya adalah membandingkan tingkat keaktifan dan kelengkapan tindakan. Opsi skor 5 biasanya paling lengkap: mengakui masalah, mengambil tindakan nyata, melibatkan pihak yang tepat, dan menindaklanjuti sampai selesai.',
                            'Urutan kualitas yang umum: bertindak aktif dan solutif (5), bertindak tetapi kurang lengkap atau menunggu arahan (4), bersikap netral atau sekadar berniat baik tanpa tindakan (3), menghindar atau menyerahkan ke orang lain (2), dan bertindak negatif atau melanggar aturan (1). Bila dua opsi sama-sama aktif, pilih yang juga menjaga hubungan baik dan sesuai prosedur.',
                            'Perhatikan kata-kata penanda. Opsi berisi "segera", "mengajak berdiskusi", "membantu", "melaporkan sesuai prosedur", dan "mencari solusi" cenderung tinggi. Opsi berisi "menunggu", "membiarkan", "seperlunya", "yang penting tugas saya selesai", dan "menyerahkan sepenuhnya kepada atasan" cenderung rendah, kecuali situasinya memang di luar kewenangan.',
                            'Jangan menjawab berdasarkan kebiasaan pribadi, tetapi berdasarkan sosok ASN ideal. Kerjakan TKP dengan tenang dan konsisten: nilai yang sama harus menghasilkan pilihan yang sama di soal yang berbeda. Karena setiap soal bernilai sampai 5 dan jumlahnya banyak, konsistensi inilah yang mengangkat total skor SKD.',
                        ],
                        'poin_penting' => [
                            'Skor 5 = paling aktif, lengkap, solutif, dan sesuai prosedur.',
                            'Menunggu dan menghindar hampir selalu berskor rendah.',
                            'Jawab sebagai ASN ideal, bukan berdasarkan kebiasaan pribadi.',
                            'Konsisten: nilai yang sama, pilihan yang sama.',
                        ],
                        'contoh_soal' => [
                            'soal' => 'Rekan satu tim Anda sering terlambat menyelesaikan bagiannya sehingga pekerjaan tim ikut tertunda. Tindakan terbaik adalah …',
                            'opsi' => ['Melaporkannya kepada atasan tanpa berbicara dengannya', 'Mengajaknya berdiskusi mencari penyebab dan menawarkan bantuan agar target tim tercapai', 'Mengerjakan seluruh bagiannya sendiri tanpa berkata apa-apa', 'Membiarkan karena itu tanggung jawabnya', 'Mengeluhkannya kepada rekan lain'],
                            'kunci' => 'B',
                            'pembahasan' => 'Diskusi dan menawarkan bantuan menyelesaikan masalah sekaligus menjaga hubungan kerja. Melapor tanpa komunikasi kurang lengkap, mengerjakan sendiri tanpa bicara tidak menyelesaikan akar masalah.',
                        ],
                        'tips' => 'Bandingkan dua opsi terbaik: mana yang lebih aktif, lebih lengkap, dan lebih menjaga hubungan? Itulah skor 5.',
                    ],
                ],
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
