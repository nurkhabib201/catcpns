<?php

namespace App\Support\Materi;

/**
 * Materi Tes Wawasan Kebangsaan (TWK) lengkap untuk belajar SKD CPNS.
 *
 * Struktur disusun mengikuti empat konsensus kebangsaan (Pancasila,
 * UUD NRI 1945, NKRI, Bhinneka Tunggal Ika) beserta materi pendukungnya:
 * nasionalisme, integritas, bela negara, demokrasi, sejarah, dan bahasa
 * negara. Bab pertama adalah bab payung yang memetakan keempat konsensus,
 * bab-bab berikutnya membahas rinciannya.
 *
 * Setiap bab berisi: judul, slug, isi (paragraf pembuka), subbab,
 * tabel ringkasan, gambar pendukung, poin_penting, jebakan ujian,
 * contoh_soal_list (soal, opsi A-E, kunci, pembahasan), dan tips.
 *
 * Seluruh penjelasan ditulis dengan bahasa sendiri untuk keperluan belajar.
 */
class TwkMateri
{
    public static function bab(): array
    {
        return [
            [
                'judul' => 'Empat Konsensus Kebangsaan: Peta Materi TWK',
                'slug' => 'empat-konsensus-kebangsaan',
                'isi' => [
                    'Seluruh materi Tes Wawasan Kebangsaan pada dasarnya berputar pada empat konsensus dasar berbangsa dan bernegara, yaitu Pancasila, Undang-Undang Dasar Negara Republik Indonesia Tahun 1945, Negara Kesatuan Republik Indonesia, dan Bhinneka Tunggal Ika. Keempatnya disebut konsensus karena merupakan kesepakatan luhur para pendiri bangsa yang diterima seluruh rakyat Indonesia sebagai fondasi kehidupan bersama. Bab ini adalah bab payung yang memetakan keempat konsensus tersebut sebelum dibahas satu per satu secara rinci pada bab-bab berikutnya, agar peserta melihat gambaran besarnya terlebih dahulu dan tidak belajar secara terpotong-potong.',
                    'Memahami hubungan keempat konsensus ini sangat membantu menjawab soal. Pancasila adalah dasar negara dan sumber nilai. UUD 1945 adalah konstitusi yang menerjemahkan nilai Pancasila ke dalam aturan penyelenggaraan negara. NKRI adalah bentuk negara dan wadah persatuan bangsa. Bhinneka Tunggal Ika adalah semboyan yang menegaskan persatuan dalam keberagaman. Soal TWK hampir selalu dapat dikembalikan ke salah satu dari empat payung ini, ditambah materi pendukung seperti nasionalisme, integritas, bela negara, sejarah, demokrasi, dan bahasa negara yang semuanya berakar pada keempat konsensus tersebut.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Pancasila sebagai Dasar Negara',
                        'isi' => [
                            'Pancasila adalah konsensus pertama dan yang paling mendasar. Ia dirumuskan melalui proses musyawarah para pendiri bangsa dalam sidang BPUPKI, disepakati dalam Piagam Jakarta, dan disahkan dalam Pembukaan UUD 1945 oleh PPKI pada 18 Agustus 1945. Kelima silanya, yaitu Ketuhanan Yang Maha Esa, Kemanusiaan yang adil dan beradab, Persatuan Indonesia, Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan perwakilan, dan Keadilan sosial bagi seluruh rakyat Indonesia, menjadi dasar negara, pandangan hidup bangsa, ideologi negara, dan sumber dari segala sumber hukum.',
                            'Sebagai sumber dari segala sumber hukum, Pancasila menjiwai seluruh peraturan perundang-undangan dan kebijakan negara. Tidak boleh ada undang-undang, peraturan, atau kebijakan yang bertentangan dengan nilai Pancasila. Rincian sejarah perumusan, lambang negara Garuda Pancasila, serta nilai dan pengamalan tiap sila dibahas pada bab-bab berikutnya. Untuk peta awal, ingatlah bahwa setiap soal tentang sila, pengamalan, ideologi, dan dasar negara masuk ke payung Pancasila.',
                        ],
                    ],
                    [
                        'judul' => 'UUD 1945 sebagai Konstitusi Negara',
                        'isi' => [
                            'UUD 1945 adalah konsensus kedua, yaitu konstitusi tertulis yang menjadi hukum tertinggi di Indonesia. Ia disahkan PPKI pada 18 Agustus 1945 dan telah diamandemen empat kali pada masa reformasi, yaitu tahun 1999, 2000, 2001, dan 2002, tanpa mengubah Pembukaannya. Di dalam UUD 1945 diatur bentuk negara, kedaulatan rakyat, lembaga-lembaga negara, hak asasi manusia, hak dan kewajiban warga negara, otonomi daerah, pemilihan umum, serta bendera, bahasa, lambang negara, dan lagu kebangsaan.',
                            'Hubungan Pancasila dan UUD 1945 sangat erat: Pancasila tercantum dalam alinea keempat Pembukaan UUD 1945, dan pasal-pasal UUD 1945 adalah penjabaran nilai Pancasila ke dalam norma konstitusi. Misalnya sila pertama dijabarkan dalam Pasal 29 tentang agama, sila kedua dalam Pasal 28A sampai 28J tentang hak asasi manusia, dan sila keempat dalam Pasal 22E tentang pemilihan umum. Setiap soal tentang pasal, amandemen, lembaga negara, dan hierarki peraturan masuk ke payung UUD 1945.',
                        ],
                    ],
                    [
                        'judul' => 'NKRI sebagai Bentuk Negara',
                        'isi' => [
                            'NKRI adalah konsensus ketiga, yaitu kesepakatan bahwa Indonesia berbentuk negara kesatuan yang berbentuk republik, sebagaimana ditegaskan Pasal 1 ayat (1) UUD 1945. Bentuk kesatuan ini dikunci secara konstitusional karena Pasal 37 ayat (5) menyatakan khusus mengenai bentuk negara kesatuan tidak dapat dilakukan perubahan. Kesepakatan ini lahir dari pengalaman pahit berbentuk federal pada masa Republik Indonesia Serikat dan kesadaran bahwa bangsa yang majemuk memerlukan wadah persatuan yang kokoh.',
                            'Dalam NKRI, daerah diberi otonomi luas untuk mengatur urusannya sendiri, tetapi kedaulatan tertinggi tetap berada pada negara kesatuan. Cara pandang bangsa terhadap wilayah dan dirinya sebagai satu kesatuan dirumuskan dalam Wawasan Nusantara. Setiap soal tentang otonomi daerah, wilayah negara, negara kepulauan, integrasi nasional, dan ancaman separatisme masuk ke payung NKRI. Menjaga keutuhan NKRI adalah kewajiban seluruh warga negara, yang diwujudkan antara lain melalui bela negara dan nasionalisme.',
                        ],
                    ],
                    [
                        'judul' => 'Bhinneka Tunggal Ika sebagai Semboyan Persatuan',
                        'isi' => [
                            'Bhinneka Tunggal Ika adalah konsensus keempat, yaitu semboyan negara yang berarti berbeda-beda tetapi tetap satu jua. Semboyan ini diambil dari kitab Sutasoma karya Mpu Tantular pada masa Kerajaan Majapahit, diusulkan Muhammad Yamin sebagai semboyan negara, dan ditegaskan dalam Pasal 36A UUD 1945 bersama lambang negara Garuda Pancasila. Ia menegaskan bahwa keberagaman suku, agama, bahasa, dan budaya Indonesia adalah kekayaan yang harus dirawat dalam bingkai persatuan, bukan sumber perpecahan.',
                            'Semangat Bhinneka Tunggal Ika telah hidup sejak Sumpah Pemuda 28 Oktober 1928, ketika pemuda dari berbagai suku mengikrarkan satu tanah air, satu bangsa, dan satu bahasa persatuan. Setiap soal tentang keberagaman, toleransi, bahasa persatuan, dan kerukunan antar kelompok masuk ke payung Bhinneka Tunggal Ika. Keempat konsensus ini tidak dapat dipisahkan: mengganti Pancasila, membubarkan NKRI, atau menolak keberagaman berarti mengingkari kesepakatan dasar yang menjadi fondasi negara ini.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Empat konsensus kebangsaan dan cakupan materinya',
                        'kolom' => [
                            'Konsensus',
                            'Kedudukan',
                            'Cakupan materi TWK',
                        ],
                        'baris' => [
                            [
                                'Pancasila',
                                'Dasar negara dan sumber dari segala sumber hukum',
                                'Sejarah perumusan, lambang negara, nilai dan pengamalan sila, perbandingan ideologi',
                            ],
                            [
                                'UUD NRI 1945',
                                'Konstitusi dan hukum tertinggi',
                                'Pembukaan, amandemen, pasal penting, HAM, lembaga negara, hierarki peraturan',
                            ],
                            [
                                'NKRI',
                                'Bentuk negara kesatuan berbentuk republik',
                                'Otonomi daerah, wilayah negara, Wawasan Nusantara, integrasi nasional',
                            ],
                            [
                                'Bhinneka Tunggal Ika',
                                'Semboyan negara',
                                'Keberagaman, toleransi, Sumpah Pemuda, bahasa persatuan',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Materi pendukung dan payungnya',
                        'kolom' => [
                            'Materi pendukung',
                            'Berakar pada konsensus',
                        ],
                        'baris' => [
                            [
                                'Nasionalisme',
                                'Pancasila sila ketiga dan NKRI',
                            ],
                            [
                                'Integritas dan antikorupsi',
                                'Pancasila sila kedua dan kelima serta UUD 1945',
                            ],
                            [
                                'Bela negara',
                                'NKRI dan Pasal 27 ayat (3) serta Pasal 30 UUD 1945',
                            ],
                            [
                                'Demokrasi dan pemilu',
                                'Pancasila sila keempat dan Pasal 22E UUD 1945',
                            ],
                            [
                                'Sejarah Indonesia',
                                'Perjalanan lahirnya keempat konsensus',
                            ],
                            [
                                'Bahasa negara',
                                'Bhinneka Tunggal Ika dan Pasal 36 UUD 1945',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Empat konsensus kebangsaan: Pancasila, UUD 1945, NKRI, dan Bhinneka Tunggal Ika.',
                    'Pancasila adalah dasar negara dan sumber dari segala sumber hukum, tercantum dalam Pembukaan UUD 1945.',
                    'UUD 1945 disahkan 18 Agustus 1945 dan diamandemen empat kali pada 1999 sampai 2002.',
                    'Bentuk negara kesatuan tidak dapat diubah menurut Pasal 37 ayat (5) UUD 1945.',
                    'Bhinneka Tunggal Ika berasal dari kitab Sutasoma dan ditegaskan Pasal 36A UUD 1945.',
                ],
                'jebakan' => [
                    'Mengira empat konsensus hanya Pancasila dan UUD 1945; NKRI dan Bhinneka Tunggal Ika juga termasuk.',
                    'Menukar kedudukan Pancasila sebagai dasar negara dengan UUD 1945 sebagai konstitusi.',
                    'Mengira bentuk negara dapat diubah melalui amandemen; bentuk kesatuan dikunci Pasal 37 ayat (5).',
                    'Mengira Bhinneka Tunggal Ika sekadar hiasan lambang negara; ia adalah konsensus dasar berbangsa.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Berikut ini yang termasuk empat konsensus dasar berbangsa dan bernegara adalah …',
                        'opsi' => [
                            'Pancasila, UUD 1945, NKRI, dan Bhinneka Tunggal Ika',
                            'Pancasila, demokrasi, NKRI, dan otonomi daerah',
                            'UUD 1945, pemilu, NKRI, dan bahasa Indonesia',
                            'Pancasila, UUD 1945, federalisme, dan Bhinneka Tunggal Ika',
                            'NKRI, Bhinneka Tunggal Ika, partai politik, dan pers',
                        ],
                        'kunci' => 'A',
                        'pembahasan' => 'Empat konsensus kebangsaan adalah Pancasila sebagai dasar negara, UUD 1945 sebagai konstitusi, NKRI sebagai bentuk negara, dan Bhinneka Tunggal Ika sebagai semboyan persatuan.',
                    ],
                    [
                        'soal' => 'Kedudukan Pancasila dalam kaitannya dengan UUD 1945 adalah …',
                        'opsi' => [
                            'Pancasila berada di bawah undang-undang',
                            'Pancasila tercantum dalam Pembukaan UUD 1945 dan menjadi sumber dari segala sumber hukum',
                            'Pancasila hanya berlaku sebelum amandemen',
                            'Pancasila digantikan oleh UUD 1945 setelah reformasi',
                            'Pancasila tidak berhubungan dengan konstitusi',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Pancasila tercantum dalam alinea keempat Pembukaan UUD 1945 dan berkedudukan sebagai dasar negara serta sumber dari segala sumber hukum.',
                    ],
                    [
                        'soal' => 'Materi bela negara dan nasionalisme pada dasarnya berakar pada konsensus …',
                        'opsi' => [
                            'Hanya Bhinneka Tunggal Ika',
                            'NKRI dan Pancasila, terutama sila ketiga',
                            'Hanya UUD 1945 pasal tentang pemilu',
                            'Tidak berkaitan dengan konsensus kebangsaan',
                            'Hanya bahasa negara',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Bela negara dan nasionalisme adalah wujud menjaga keutuhan NKRI yang dilandasi sila ketiga Pancasila, Persatuan Indonesia.',
                    ],
                ],
                'tips' => 'Sebelum menghafal rincian, pegang peta besarnya: Pancasila itu nilai, UUD 1945 itu aturan, NKRI itu wadah, Bhinneka Tunggal Ika itu semangat persatuannya. Setiap soal TWK dapat ditempatkan pada salah satu dari empat payung ini.',
            ],
            [
                'judul' => 'Pancasila: Sejarah Perumusan Dasar Negara',
                'slug' => 'sejarah-perumusan-pancasila',
                'isi' => [
                    'Pancasila tidak lahir dalam semalam. Ia adalah hasil musyawarah para pendiri bangsa yang harus menjawab pertanyaan paling mendasar menjelang kemerdekaan: di atas dasar apa negara Indonesia yang akan merdeka itu berdiri? Pertanyaan ini dibahas secara resmi dalam sidang Badan Penyelidik Usaha-Usaha Persiapan Kemerdekaan Indonesia atau BPUPKI, yang dibentuk pada masa pendudukan Jepang dan diketuai oleh Dr. Radjiman Wedyodiningrat. BPUPKI bersidang dua kali, yaitu sidang pertama pada 29 Mei sampai 1 Juni 1945 dan sidang kedua pada 10 sampai 16 Juli 1945. Sidang pertama khusus membicarakan dasar negara, sedangkan sidang kedua membahas rancangan undang-undang dasar dan wilayah negara.',
                    'Dari proses itulah lahir tiga rumusan yang perlu dibedakan dengan cermat karena sering menjadi bahan soal. Pertama, usulan-usulan yang disampaikan tokoh-tokoh dalam sidang pertama BPUPKI, terutama Muhammad Yamin, Soepomo, dan Soekarno. Kedua, rumusan Panitia Sembilan yang dikenal sebagai Piagam Jakarta tertanggal 22 Juni 1945. Ketiga, rumusan final yang tercantum dalam Pembukaan UUD 1945 dan disahkan oleh Panitia Persiapan Kemerdekaan Indonesia atau PPKI pada 18 Agustus 1945. Rumusan ketiga inilah yang berlaku secara konstitusional sampai hari ini, dan bunyinya tidak boleh diubah sembarangan karena menjadi jiwa konstitusi.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Usulan Muhammad Yamin dan Soepomo',
                        'isi' => [
                            'Pada 29 Mei 1945, hari pertama sidang BPUPKI, Muhammad Yamin menyampaikan pidato tentang dasar negara yang berisi lima asas, yaitu peri kebangsaan, peri kemanusiaan, peri ketuhanan, peri kerakyatan, dan kesejahteraan rakyat. Yamin juga menyerahkan rancangan tertulis yang isinya sejalan. Gagasan Yamin menonjolkan semangat kebangsaan dan kerakyatan, dan kelak nama Piagam Jakarta pun diusulkan olehnya. Karena Yamin berbicara paling awal, sebagian orang mengira dialah pencetus Pancasila, padahal istilah Pancasila sendiri baru dipopulerkan oleh Soekarno dua hari kemudian.',
                            'Pada 31 Mei 1945, giliran Prof. Dr. Soepomo, seorang ahli hukum tata negara, menyampaikan pandangannya. Soepomo menolak paham individualisme Barat dan mengusulkan paham kekeluargaan atau negara integralistik, yakni negara yang menyatukan seluruh rakyatnya sebagai satu keluarga besar. Lima asas yang ia kemukakan adalah persatuan, kekeluargaan, keseimbangan lahir dan batin, musyawarah, serta keadilan rakyat. Bagi Soepomo, pemimpin dan rakyat tidak boleh dipertentangkan; negara harus mengayomi semua golongan tanpa membeda-bedakan, dan keputusan diambil melalui musyawarah yang dipimpin oleh hikmat kebijaksanaan.',
                        ],
                    ],
                    [
                        'judul' => 'Pidato Soekarno 1 Juni 1945',
                        'isi' => [
                            'Pada 1 Juni 1945, Ir. Soekarno menyampaikan pidato yang kelak dikenal sebagai pidato lahirnya Pancasila. Ia mengusulkan lima prinsip dasar negara, yaitu kebangsaan Indonesia, internasionalisme atau perikemanusiaan, mufakat atau demokrasi, kesejahteraan sosial, dan ketuhanan yang berkebudayaan. Urutannya berbeda dari rumusan final: ketuhanan diletakkan paling akhir, sedangkan kebangsaan menjadi yang pertama. Soekarno juga menawarkan kemungkinan memeras lima sila itu menjadi trisila yang terdiri atas sosio-nasionalisme, sosio-demokrasi, dan ketuhanan, lalu diperas lagi menjadi ekasila, yaitu gotong royong. Atas saran seorang ahli bahasa, nama Pancasila dipakai untuk menyebut kelima prinsip tersebut, dari kata panca yang berarti lima dan sila yang berarti dasar atau asas.',
                            'Pidato ini disambut tepuk tangan meriah para anggota sidang karena dianggap berhasil merangkum berbagai usulan yang telah disampaikan sebelumnya. Tanggal 1 Juni kemudian ditetapkan sebagai Hari Lahir Pancasila dan diperingati setiap tahun sebagai hari libur nasional. Perlu diingat, yang lahir pada 1 Juni adalah gagasan dan nama Pancasila, sedangkan rumusan resminya baru disahkan pada 18 Agustus 1945. Keduanya sering dipertukarkan dalam soal jebakan, jadi perhatikan bunyi pertanyaannya: apakah menanyakan hari lahir, atau menanyakan pengesahan rumusan final.',
                        ],
                    ],
                    [
                        'judul' => 'Panitia Sembilan dan Piagam Jakarta',
                        'isi' => [
                            'Setelah sidang pertama berakhir, dibentuk Panitia Kecil yang kemudian berkembang menjadi Panitia Sembilan, beranggotakan Soekarno sebagai ketua, Mohammad Hatta, Ahmad Soebardjo, Muhammad Yamin, A. A. Maramis, Abikusno Tjokrosuyoso, Abdul Kahar Muzakir, Haji Agus Salim, dan Wahid Hasyim. Komposisinya mencerminkan perpaduan golongan kebangsaan dan golongan Islam. Pada 22 Juni 1945 panitia ini menyepakati rancangan pembukaan undang-undang dasar yang oleh Muhammad Yamin dinamai Piagam Jakarta. Di dalamnya tercantum rumusan lima sila dengan sila pertama berbunyi Ketuhanan dengan kewajiban menjalankan syariat Islam bagi pemeluk-pemeluknya.',
                            'Rumusan sila pertama itu merupakan kompromi politik pada masanya, tetapi menjelang pengesahan muncul keberatan dari wakil-wakil Indonesia bagian timur yang khawatir rumusan tersebut terkesan mengistimewakan satu agama dan dapat mengancam persatuan. Mohammad Hatta menampung keberatan itu dan mengusulkan perubahan. Demi menjaga keutuhan bangsa yang baru merdeka, para tokoh golongan Islam dengan lapang dada menerima perubahan tersebut. Peristiwa ini menunjukkan bahwa sejak awal, persatuan bangsa ditempatkan di atas kepentingan golongan, dan semangat kompromi inilah yang menjadi teladan dalam kehidupan berbangsa sampai sekarang.',
                        ],
                    ],
                    [
                        'judul' => 'Pengesahan oleh PPKI dan Kedudukan Pancasila',
                        'isi' => [
                            'Sehari setelah proklamasi kemerdekaan, tepatnya 18 Agustus 1945, PPKI bersidang dan mengambil tiga keputusan penting: mengesahkan UUD 1945, memilih Soekarno dan Mohammad Hatta sebagai presiden dan wakil presiden, serta membentuk Komite Nasional Indonesia Pusat atau KNIP. Dalam pengesahan UUD 1945 itu, sila pertama diubah menjadi Ketuhanan Yang Maha Esa, dan syarat presiden yang semula harus beragama Islam diubah menjadi orang Indonesia asli. Dengan demikian rumusan final Pancasila adalah Ketuhanan Yang Maha Esa, Kemanusiaan yang adil dan beradab, Persatuan Indonesia, Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan perwakilan, dan Keadilan sosial bagi seluruh rakyat Indonesia. Tata cara penulisan dan pengucapannya diatur dalam Instruksi Presiden Nomor 12 Tahun 1968.',
                            'Kedudukan Pancasila sangat istimewa. Ia adalah dasar negara, pandangan hidup bangsa, ideologi negara, dan sumber dari segala sumber hukum. Artinya, seluruh peraturan perundang-undangan di Indonesia tidak boleh bertentangan dengan nilai-nilai Pancasila. Kelima sila merupakan satu kesatuan yang utuh dan saling menjiwai: sila pertama menjiwai sila kedua sampai kelima, sila kedua dijiwai sila pertama dan menjiwai sila berikutnya, dan seterusnya. Karena itu Pancasila tidak boleh diamalkan sepotong-sepotong, misalnya hanya menekankan persatuan tetapi mengabaikan kemanusiaan. Tanggal 1 Oktober diperingati sebagai Hari Kesaktian Pancasila untuk mengenang gugurnya para pahlawan revolusi dalam peristiwa Gerakan 30 September 1965 dan tegaknya Pancasila sebagai dasar negara.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Tiga rumusan dasar negara',
                        'kolom' => [
                            'Rumusan',
                            'Tanggal',
                            'Ciri utama',
                        ],
                        'baris' => [
                            [
                                'Usulan Soekarno dalam sidang BPUPKI',
                                '1 Juni 1945',
                                'Kebangsaan di urutan pertama, ketuhanan yang berkebudayaan di urutan terakhir; dapat diperas menjadi trisila dan ekasila gotong royong',
                            ],
                            [
                                'Piagam Jakarta oleh Panitia Sembilan',
                                '22 Juni 1945',
                                'Sila pertama berbunyi Ketuhanan dengan kewajiban menjalankan syariat Islam bagi pemeluk-pemeluknya',
                            ],
                            [
                                'Pembukaan UUD 1945 oleh PPKI',
                                '18 Agustus 1945',
                                'Rumusan final dan sah secara konstitusional; sila pertama menjadi Ketuhanan Yang Maha Esa',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Usulan tiga tokoh dalam sidang pertama BPUPKI',
                        'kolom' => [
                            'Tokoh',
                            'Tanggal',
                            'Usulan dasar negara',
                        ],
                        'baris' => [
                            [
                                'Muhammad Yamin',
                                '29 Mei 1945',
                                'Peri kebangsaan, peri kemanusiaan, peri ketuhanan, peri kerakyatan, kesejahteraan rakyat',
                            ],
                            [
                                'Soepomo',
                                '31 Mei 1945',
                                'Persatuan, kekeluargaan, keseimbangan lahir batin, musyawarah, keadilan rakyat',
                            ],
                            [
                                'Soekarno',
                                '1 Juni 1945',
                                'Kebangsaan Indonesia, internasionalisme atau perikemanusiaan, mufakat atau demokrasi, kesejahteraan sosial, ketuhanan yang berkebudayaan',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'BPUPKI diketuai Radjiman Wedyodiningrat; sidang pertama 29 Mei-1 Juni 1945 membahas dasar negara.',
                    '1 Juni 1945 adalah Hari Lahir Pancasila; 18 Agustus 1945 rumusan final disahkan PPKI.',
                    'Piagam Jakarta disusun Panitia Sembilan pada 22 Juni 1945.',
                    'Sila pertama berubah dari rumusan Piagam Jakarta menjadi Ketuhanan Yang Maha Esa demi persatuan bangsa.',
                    'Pancasila adalah dasar negara dan sumber dari segala sumber hukum; kelima sila saling menjiwai.',
                ],
                'jebakan' => [
                    'Menukar tanggal: 1 Juni (lahirnya gagasan), 22 Juni (Piagam Jakarta), 18 Agustus (pengesahan final) sering dijadikan pengecoh.',
                    'Urutan sila usulan Soekarno berbeda dari rumusan final; ketuhanan berada di urutan terakhir pada usulan 1 Juni.',
                    'Ketua BPUPKI adalah Radjiman Wedyodiningrat, bukan Soekarno; Soekarno adalah ketua Panitia Sembilan dan PPKI.',
                    'Hari Kesaktian Pancasila adalah 1 Oktober, bukan 1 Juni.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Sidang pertama BPUPKI yang khusus membahas rumusan dasar negara berlangsung pada …',
                        'opsi' => [
                            '29 Mei-1 Juni 1945',
                            '10-16 Juli 1945',
                            '18-22 Agustus 1945',
                            '17-18 Agustus 1945',
                            '1-5 Juni 1945',
                        ],
                        'kunci' => 'A',
                        'pembahasan' => 'Sidang pertama BPUPKI berlangsung 29 Mei sampai 1 Juni 1945 dan membahas dasar negara. Sidang kedua pada 10-16 Juli 1945 membahas rancangan undang-undang dasar dan wilayah negara.',
                    ],
                    [
                        'soal' => 'Perubahan sila pertama dari rumusan Piagam Jakarta menjadi Ketuhanan Yang Maha Esa terutama dilandasi oleh semangat …',
                        'opsi' => [
                            'Menghapus peran agama dalam negara',
                            'Menjaga persatuan dan kesatuan bangsa yang majemuk',
                            'Meniru dasar negara lain',
                            'Mempercepat pengakuan kedaulatan',
                            'Menghilangkan golongan Islam dari pemerintahan',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Perubahan dilakukan demi persatuan, agar rumusan dasar negara dapat diterima seluruh rakyat Indonesia yang beragam agama, termasuk wakil-wakil dari Indonesia bagian timur yang menyampaikan keberatan.',
                    ],
                    [
                        'soal' => 'Tokoh yang mengusulkan paham negara integralistik dan kekeluargaan dalam sidang BPUPKI adalah …',
                        'opsi' => [
                            'Muhammad Yamin',
                            'Mohammad Hatta',
                            'Soepomo',
                            'Wahid Hasyim',
                            'Ahmad Soebardjo',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Soepomo menyampaikan pandangannya pada 31 Mei 1945 dengan menekankan persatuan, kekeluargaan, keseimbangan lahir batin, musyawarah, dan keadilan rakyat.',
                    ],
                ],
                'tips' => 'Buat garis waktu kecil di kepala: 29 Mei Yamin, 31 Mei Soepomo, 1 Juni Soekarno, 22 Juni Piagam Jakarta, 18 Agustus pengesahan PPKI. Hampir semua soal sejarah Pancasila berputar pada lima tanggal ini.',
            ],
            [
                'judul' => 'Lambang Negara Garuda Pancasila',
                'slug' => 'lambang-negara-garuda-pancasila',
                'isi' => [
                    'Setiap negara memiliki lambang yang merangkum jati diri dan cita-citanya. Lambang negara Indonesia adalah Garuda Pancasila, sebagaimana ditegaskan dalam Pasal 36A UUD 1945 yang berbunyi bahwa lambang negara ialah Garuda Pancasila dengan semboyan Bhinneka Tunggal Ika. Garuda digambarkan sebagai burung perkasa berwarna emas yang menoleh ke kanan, dengan perisai di dada dan pita putih yang dicengkeram kedua kakinya. Rancangan lambang ini disusun oleh Sultan Hamid II dari Pontianak dan disempurnakan bersama para tokoh bangsa, lalu diperkenalkan secara resmi pada 11 Februari 1950. Ketentuan mengenai lambang negara kemudian diatur lebih lanjut dalam Undang-Undang Nomor 24 Tahun 2009 tentang Bendera, Bahasa, dan Lambang Negara, serta Lagu Kebangsaan.',
                    'Garuda dipilih karena dalam mitologi dan cerita rakyat Nusantara, garuda adalah burung sakti kendaraan Dewa Wisnu yang melambangkan kekuatan, keberanian, dan kesetiaan. Namun yang jauh lebih penting untuk dipahami peserta ujian adalah makna simbolik di balik setiap bagiannya. Hampir tidak ada satu pun detail pada Garuda Pancasila yang dibuat tanpa arti: jumlah bulunya mengingatkan tanggal proklamasi, perisainya memuat lambang kelima sila, warnanya melambangkan kejayaan, dan pitanya memuat semboyan persatuan bangsa. Bab ini menguraikan satu per satu agar mudah dihafalkan dan tidak tertukar.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Jumlah Bulu dan Tanggal Proklamasi',
                        'isi' => [
                            'Jumlah bulu pada Garuda Pancasila sengaja disusun menyerupai tanggal proklamasi kemerdekaan, yaitu 17-8-1945. Bulu pada masing-masing sayap berjumlah 17 helai, melambangkan tanggal 17. Bulu ekor berjumlah 8 helai, melambangkan bulan Agustus, bulan kedelapan. Bulu di pangkal ekor atau di bawah perisai berjumlah 19 helai, dan bulu leher berjumlah 45 helai, yang bersama-sama melambangkan tahun 1945. Susunan angka 17-8-19-45 ini adalah salah satu fakta yang paling sering ditanyakan, dan pengecohnya biasanya menukar posisi angka 19 dan 45 atau mengganti jumlah bulu ekor menjadi 17.',
                            'Cara mudah mengingatnya adalah membaca dari sayap ke ekor lalu ke badan: sayap 17, ekor 8, pangkal ekor 19, leher 45. Perhatikan bahwa angka 19 melekat pada pangkal ekor, sedangkan 45 melekat pada leher. Banyak peserta hafal angkanya tetapi tertukar letaknya, padahal soal sering menanyakan secara spesifik, misalnya berapa jumlah bulu pada leher Garuda. Jawabannya 45, bukan 19. Begitu pula bulu sayap adalah 17 pada tiap sisi, bukan total kedua sayap.',
                        ],
                    ],
                    [
                        'judul' => 'Perisai dan Lambang Kelima Sila',
                        'isi' => [
                            'Di dada Garuda terdapat perisai yang terbagi menjadi lima ruang. Ruang tengah berbentuk bintang bersudut lima berwarna emas dengan latar hitam melambangkan sila pertama, Ketuhanan Yang Maha Esa; bintang adalah cahaya kerohanian yang menerangi kehidupan manusia. Di ruang kanan atas terdapat rantai yang terdiri atas mata rantai berbentuk segi empat dan lingkaran yang saling berkaitan, melambangkan sila kedua, Kemanusiaan yang adil dan beradab; rantai itu menggambarkan hubungan antarmanusia yang saling menopang, dengan segi empat melambangkan laki-laki dan lingkaran melambangkan perempuan.',
                            'Di ruang kiri atas terdapat pohon beringin berlatar putih yang melambangkan sila ketiga, Persatuan Indonesia; beringin yang rindang dan berakar kuat menggambarkan tempat berteduh dan bersatunya seluruh rakyat. Di ruang kanan bawah terdapat kepala banteng berlatar merah yang melambangkan sila keempat, Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan perwakilan; banteng adalah hewan sosial yang suka berkumpul, sebagaimana musyawarah menghimpun banyak orang. Di ruang kiri bawah terdapat padi dan kapas berlatar putih yang melambangkan sila kelima, Keadilan sosial bagi seluruh rakyat Indonesia; padi melambangkan pangan dan kapas melambangkan sandang, dua kebutuhan pokok yang harus terpenuhi secara adil. Di tengah perisai terdapat garis hitam tebal mendatar yang melambangkan garis khatulistiwa yang melintasi Indonesia.',
                        ],
                    ],
                    [
                        'judul' => 'Warna, Kepala, dan Pita Semboyan',
                        'isi' => [
                            'Warna emas pada tubuh Garuda melambangkan kejayaan dan keagungan bangsa, sedangkan warna hitam pada latar bintang melambangkan keabadian. Warna merah dan putih pada perisai diambil dari warna bendera negara: merah melambangkan keberanian dan putih melambangkan kesucian. Kepala Garuda menoleh ke sebelah kanan, yang melambangkan kebenaran dan kebaikan, karena kanan dianggap arah yang baik. Leher Garuda yang tegak menggambarkan semangat yang tidak mudah menyerah, dan sayapnya yang terkembang menggambarkan dinamika serta semangat untuk menjunjung tinggi nama bangsa.',
                            'Kedua kaki Garuda mencengkeram pita putih bertuliskan Bhinneka Tunggal Ika dengan huruf latin berwarna hitam. Semboyan yang berarti berbeda-beda tetapi tetap satu ini diambil dari kitab Sutasoma karya Mpu Tantular pada masa Kerajaan Majapahit. Cengkeraman kaki yang kuat melambangkan tekad bangsa untuk memegang teguh persatuan di tengah keberagaman. Dengan demikian, Garuda Pancasila bukan sekadar gambar burung, melainkan ringkasan visual dari dasar negara, semboyan bangsa, tanggal kemerdekaan, dan cita-cita keadilan sosial sekaligus.',
                        ],
                    ],
                    [
                        'judul' => 'Penggunaan Lambang Negara',
                        'isi' => [
                            'Karena kedudukannya yang sakral, penggunaan lambang negara diatur oleh undang-undang. Lambang negara digunakan pada gedung dan kantor lembaga negara, ruang kelas, paspor, ijazah, serta dokumen resmi tertentu. Lambang negara tidak boleh digunakan untuk keperluan pribadi, komersial, atau partai politik, dan tidak boleh dicoret, dirusak, atau diperlakukan tidak hormat. Ketentuan ini terdapat dalam Undang-Undang Nomor 24 Tahun 2009, undang-undang yang sama yang mengatur bendera merah putih, bahasa Indonesia, dan lagu kebangsaan Indonesia Raya.',
                            'Soal TWK kadang menanyakan dasar hukum lambang negara. Jawabannya berlapis: secara konstitusional disebut dalam Pasal 36A UUD 1945, sedangkan pengaturan rincinya ada dalam Undang-Undang Nomor 24 Tahun 2009. Pasal 36A sendiri adalah hasil amandemen keempat, bersamaan dengan Pasal 36B tentang lagu kebangsaan dan Pasal 36C tentang bendera dan bahasa yang diatur dengan undang-undang. Menghafal rangkaian pasal 36, 36A, 36B, 36C akan sangat membantu: 36 bahasa negara, 36A lambang negara, 36B lagu kebangsaan, 36C pengaturan bendera, bahasa, dan lambang negara dengan undang-undang.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Makna bagian-bagian Garuda Pancasila',
                        'kolom' => [
                            'Bagian',
                            'Makna',
                        ],
                        'baris' => [
                            [
                                'Bulu sayap 17 helai',
                                'Tanggal 17, hari proklamasi kemerdekaan',
                            ],
                            [
                                'Bulu ekor 8 helai',
                                'Bulan Agustus, bulan ke-8',
                            ],
                            [
                                'Bulu pangkal ekor 19 helai',
                                'Angka 19 dari tahun 1945',
                            ],
                            [
                                'Bulu leher 45 helai',
                                'Angka 45 dari tahun 1945',
                            ],
                            [
                                'Bintang',
                                'Sila pertama, Ketuhanan Yang Maha Esa',
                            ],
                            [
                                'Rantai',
                                'Sila kedua, Kemanusiaan yang adil dan beradab',
                            ],
                            [
                                'Pohon beringin',
                                'Sila ketiga, Persatuan Indonesia',
                            ],
                            [
                                'Kepala banteng',
                                'Sila keempat, Kerakyatan dan permusyawaratan',
                            ],
                            [
                                'Padi dan kapas',
                                'Sila kelima, Keadilan sosial bagi seluruh rakyat Indonesia',
                            ],
                            [
                                'Garis hitam tebal pada perisai',
                                'Garis khatulistiwa yang melintasi Indonesia',
                            ],
                            [
                                'Kepala menoleh ke kanan',
                                'Kebenaran dan kebaikan',
                            ],
                            [
                                'Warna emas',
                                'Kejayaan dan keagungan bangsa',
                            ],
                            [
                                'Pita Bhinneka Tunggal Ika',
                                'Berbeda-beda tetapi tetap satu jua',
                            ],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/garuda-pancasila.webp',
                        'alt' => 'Ilustrasi lambang negara Garuda Pancasila dengan perisai dan pita Bhinneka Tunggal Ika',
                        'caption' => 'Garuda Pancasila: jumlah bulu 17-8-19-45 melambangkan tanggal proklamasi 17 Agustus 1945.',
                    ],
                ],
                'poin_penting' => [
                    'Dasar konstitusional lambang negara adalah Pasal 36A UUD 1945; rinciannya dalam UU Nomor 24 Tahun 2009.',
                    'Jumlah bulu: sayap 17, ekor 8, pangkal ekor 19, leher 45.',
                    'Perisai memuat lambang lima sila: bintang, rantai, beringin, kepala banteng, padi dan kapas.',
                    'Perancang lambang negara adalah Sultan Hamid II; diperkenalkan resmi 11 Februari 1950.',
                    'Semboyan pada pita adalah Bhinneka Tunggal Ika dari kitab Sutasoma karya Mpu Tantular.',
                ],
                'jebakan' => [
                    'Tertukar antara bulu pangkal ekor (19) dan bulu leher (45).',
                    'Menyebut pohon beringin sebagai lambang sila keempat; yang benar beringin sila ketiga, kepala banteng sila keempat.',
                    'Mengira Pasal 36 mengatur lambang negara; Pasal 36 adalah bahasa negara, lambang negara Pasal 36A.',
                    'Mengira warna emas melambangkan kekayaan alam semata; makna resminya adalah kejayaan dan keagungan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Jumlah bulu pada leher Garuda Pancasila adalah …',
                        'opsi' => [
                            '8 helai',
                            '17 helai',
                            '19 helai',
                            '45 helai',
                            '50 helai',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Bulu leher berjumlah 45 helai, melambangkan angka 45 dari tahun 1945. Bulu sayap 17, bulu ekor 8, dan bulu pangkal ekor 19.',
                    ],
                    [
                        'soal' => 'Lambang sila keempat Pancasila pada perisai Garuda adalah …',
                        'opsi' => [
                            'Bintang bersudut lima',
                            'Rantai',
                            'Pohon beringin',
                            'Padi dan kapas',
                            'Kepala banteng',
                        ],
                        'kunci' => 'E',
                        'pembahasan' => 'Kepala banteng melambangkan sila keempat karena banteng adalah hewan sosial yang suka berkumpul, sejalan dengan musyawarah untuk mufakat.',
                    ],
                    [
                        'soal' => 'Ketentuan mengenai lambang negara dalam UUD 1945 terdapat pada …',
                        'opsi' => [
                            'Pasal 36',
                            'Pasal 36A',
                            'Pasal 36B',
                            'Pasal 35',
                            'Pasal 37',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Pasal 36A menyatakan lambang negara ialah Garuda Pancasila dengan semboyan Bhinneka Tunggal Ika. Pasal 36 mengatur bahasa negara dan Pasal 36B lagu kebangsaan.',
                    ],
                ],
                'tips' => 'Hafalkan dua rangkaian: angka bulu 17-8-19-45 dari sayap, ekor, pangkal ekor, leher; dan urutan lambang sila bintang, rantai, beringin, banteng, padi-kapas. Dua rangkaian ini menjawab sebagian besar soal lambang negara.',
            ],
            [
                'judul' => 'Nilai dan Pengamalan Pancasila serta Perbandingan Ideologi',
                'slug' => 'nilai-pengamalan-pancasila',
                'isi' => [
                    'Menghafal bunyi kelima sila saja tidak cukup untuk menghadapi TWK. Soal-soal Pancasila pada ujian sesungguhnya jauh lebih sering berbentuk cerita perilaku sehari-hari, lalu peserta diminta menentukan sila yang paling tercermin atau justru yang dilanggar. Karena itu yang harus dikuasai adalah nilai di balik setiap sila dan wujud pengamalannya dalam kehidupan keluarga, sekolah, tempat kerja, dan masyarakat. Nilai-nilai itu digali dari kepribadian dan budaya bangsa Indonesia sendiri, sehingga Pancasila disebut bersumber dari nilai-nilai luhur yang sudah hidup jauh sebelum negara ini berdiri, seperti gotong royong, musyawarah, dan toleransi antarumat beragama.',
                    'Dalam kajian Pancasila dikenal tiga tingkatan nilai. Nilai dasar adalah nilai kelima sila itu sendiri yang bersifat tetap dan universal, misalnya ketuhanan, kemanusiaan, persatuan, kerakyatan, dan keadilan. Nilai instrumental adalah penjabaran nilai dasar ke dalam peraturan perundang-undangan dan kebijakan, misalnya undang-undang tentang hak asasi manusia sebagai penjabaran sila kedua. Nilai praksis adalah pengamalan nyata nilai dasar dan instrumental dalam perilaku sehari-hari. Pancasila juga disebut ideologi terbuka karena nilai dasarnya tetap, tetapi penjabarannya dapat menyesuaikan perkembangan zaman tanpa kehilangan jati dirinya.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Sila Pertama dan Kedua',
                        'isi' => [
                            'Sila pertama, Ketuhanan Yang Maha Esa, mengandung nilai bahwa bangsa Indonesia adalah bangsa yang beriman dan bertakwa kepada Tuhan Yang Maha Esa sesuai agama dan kepercayaan masing-masing. Negara menjamin kemerdekaan tiap penduduk untuk memeluk agamanya dan beribadah menurut agamanya, sebagaimana ditegaskan Pasal 29 ayat (2) UUD 1945. Pengamalannya antara lain beribadah dengan sungguh-sungguh, menghormati pemeluk agama lain, tidak memaksakan agama kepada orang lain, dan tidak mengganggu ibadah orang lain. Kata kunci soal sila pertama biasanya berkisar pada ibadah, toleransi beragama, dan kerukunan antarumat beragama.',
                            'Sila kedua, Kemanusiaan yang adil dan beradab, mengandung nilai bahwa manusia harus diperlakukan sesuai harkat dan martabatnya sebagai makhluk Tuhan. Setiap orang memiliki derajat, hak, dan kewajiban yang sama, sehingga tidak boleh ada penindasan, perundungan, atau perlakuan semena-mena. Pengamalannya meliputi menolong sesama yang kesulitan, bersikap adil kepada siapa pun, menghargai hak orang lain, berani membela kebenaran dan keadilan, serta menjunjung tinggi nilai kemanusiaan misalnya melalui kegiatan donor darah atau bantuan kemanusiaan. Kata kunci sila kedua adalah adil, manusiawi, tolong-menolong, dan tidak semena-mena.',
                        ],
                    ],
                    [
                        'judul' => 'Sila Ketiga, Keempat, dan Kelima',
                        'isi' => [
                            'Sila ketiga, Persatuan Indonesia, mengandung nilai bahwa kepentingan bangsa dan negara berada di atas kepentingan pribadi dan golongan. Indonesia yang terdiri atas ribuan pulau dan ratusan suku hanya dapat bertahan apabila persatuannya dijaga. Pengamalannya antara lain cinta tanah air, bangga menggunakan produk dalam negeri, menjaga kerukunan antarsuku, rela berkorban untuk bangsa, dan tidak menyebarkan ujaran kebencian yang memecah belah. Kata kunci sila ketiga adalah persatuan, kesatuan, cinta tanah air, dan mengutamakan kepentingan bersama di atas golongan.',
                            'Sila keempat, Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan perwakilan, mengandung nilai demokrasi yang khas Indonesia. Kedaulatan berada di tangan rakyat, dan keputusan diambil melalui musyawarah untuk mufakat; apabila mufakat tidak tercapai, barulah dilakukan pemungutan suara. Pengamalannya meliputi menghargai pendapat orang lain, tidak memaksakan kehendak, ikut serta dalam pemilihan umum, dan menerima hasil keputusan bersama dengan lapang dada. Sila kelima, Keadilan sosial bagi seluruh rakyat Indonesia, mengandung nilai bahwa kemakmuran harus merata dan tidak hanya dinikmati segelintir orang. Pengamalannya antara lain bersikap adil dalam keluarga dan pekerjaan, suka bekerja keras, menghargai hasil karya orang lain, tidak bergaya hidup boros dan bermewah-mewahan, serta ikut membantu mewujudkan kesejahteraan bersama, misalnya dengan membayar pajak dan tidak melakukan korupsi.',
                        ],
                    ],
                    [
                        'judul' => 'Perbandingan dengan Ideologi Lain',
                        'isi' => [
                            'Untuk memahami kekhasan Pancasila, peserta perlu mengenal ideologi-ideologi besar dunia secara garis besar. Liberalisme menekankan kebebasan individu sebesar-besarnya dan membatasi campur tangan negara; hak milik pribadi sangat dilindungi dan persaingan bebas dianggap wajar. Komunisme sebaliknya menolak kepemilikan pribadi atas alat produksi, menginginkan masyarakat tanpa kelas, dan dalam praktik sejarahnya cenderung disertai kekuasaan satu partai yang otoriter serta penolakan terhadap agama. Sosialisme berada di antara keduanya dengan menekankan pemerataan dan peran negara dalam mengendalikan perekonomian demi kesejahteraan bersama, meskipun tetap mengakui kepemilikan pribadi dalam batas tertentu.',
                            'Pancasila berbeda dari semuanya. Ia mengakui Tuhan dan kehidupan beragama, tidak seperti komunisme yang ateistis. Ia mengakui hak milik pribadi tetapi mengharuskannya berfungsi sosial, tidak seperti liberalisme yang nyaris tanpa batas. Ia menekankan musyawarah dan kekeluargaan, bukan persaingan bebas yang keras dan bukan pula pemaksaan negara. Karena digali dari budaya bangsa sendiri, Pancasila disebut ideologi terbuka: nilai dasarnya tidak berubah, tetapi cara mewujudkannya dapat berkembang mengikuti zaman. Sebaliknya ideologi tertutup bersifat dogmatis, dipaksakan penguasa, dan menolak pluralitas. Soal perbandingan biasanya menanyakan ciri yang tidak dimiliki Pancasila atau perilaku yang mencerminkan ideologi tertentu.',
                        ],
                    ],
                    [
                        'judul' => 'Ancaman dan Aktualisasi Nilai Pancasila',
                        'isi' => [
                            'Nilai Pancasila dapat terancam oleh paham-paham yang bertentangan dengannya, seperti radikalisme dan terorisme yang menolak keberagaman, separatisme yang ingin memisahkan diri dari NKRI, serta korupsi yang merampas keadilan sosial. Di era digital, ancaman juga datang melalui penyebaran hoaks dan ujaran kebencian yang memecah persatuan. Karena itu pengamalan Pancasila masa kini juga berarti bijak bermedia sosial, memeriksa kebenaran informasi sebelum menyebarkannya, dan menolak ajakan yang mengadu domba antar kelompok.',
                            'Aktualisasi Pancasila dalam pembangunan berarti pembangunan tidak boleh hanya mengejar pertumbuhan ekonomi dengan mengabaikan etika dan hak asasi manusia. Pembangunan harus dilaksanakan secara demokratis, menghormati martabat manusia, dan memprioritaskan pengentasan kemiskinan serta pemerataan. Dalam kehidupan bernegara, setiap kebijakan publik idealnya dapat ditelusuri kesesuaiannya dengan kelima sila. Bagi aparatur sipil negara, Pancasila adalah pedoman perilaku: melayani masyarakat tanpa membeda-bedakan, jujur, dan mengutamakan kepentingan publik di atas kepentingan pribadi.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Nilai dan kata kunci pengamalan tiap sila',
                        'kolom' => [
                            'Sila',
                            'Nilai inti',
                            'Kata kunci soal',
                        ],
                        'baris' => [
                            [
                                'Ketuhanan Yang Maha Esa',
                                'Iman, takwa, toleransi beragama',
                                'Ibadah, menghormati agama lain, kerukunan umat beragama',
                            ],
                            [
                                'Kemanusiaan yang adil dan beradab',
                                'Harkat dan martabat manusia',
                                'Adil, manusiawi, tolong-menolong, tidak semena-mena',
                            ],
                            [
                                'Persatuan Indonesia',
                                'Kepentingan bangsa di atas golongan',
                                'Persatuan, cinta tanah air, rela berkorban',
                            ],
                            [
                                'Kerakyatan dalam permusyawaratan perwakilan',
                                'Demokrasi dan musyawarah',
                                'Musyawarah, mufakat, menghargai pendapat, pemilu',
                            ],
                            [
                                'Keadilan sosial bagi seluruh rakyat Indonesia',
                                'Kemakmuran yang merata',
                                'Adil merata, kerja keras, tidak boros, anti korupsi',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Perbandingan ideologi',
                        'kolom' => [
                            'Aspek',
                            'Liberalisme',
                            'Komunisme',
                            'Pancasila',
                        ],
                        'baris' => [
                            [
                                'Kedudukan individu',
                                'Sangat diutamakan',
                                'Ditundukkan pada kolektif',
                                'Seimbang antara individu dan masyarakat',
                            ],
                            [
                                'Agama',
                                'Urusan pribadi',
                                'Ditolak atau dibatasi',
                                'Diakui dan dilindungi negara',
                            ],
                            [
                                'Hak milik',
                                'Bebas dan dilindungi penuh',
                                'Dihapuskan, milik bersama',
                                'Diakui tetapi berfungsi sosial',
                            ],
                            [
                                'Cara mengambil keputusan',
                                'Suara mayoritas dan persaingan bebas',
                                'Ditentukan partai atau negara',
                                'Musyawarah untuk mufakat',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Tiga tingkatan nilai: dasar, instrumental, dan praksis.',
                    'Pancasila adalah ideologi terbuka; nilai dasarnya tetap, penjabarannya berkembang.',
                    'Kata kunci sila: agama (1), manusiawi (2), persatuan (3), musyawarah (4), keadilan sosial (5).',
                    'Pancasila menyeimbangkan hak individu dan kepentingan masyarakat serta mengakui Tuhan.',
                    'Korupsi, radikalisme, dan separatisme adalah contoh pengingkaran nilai Pancasila.',
                ],
                'jebakan' => [
                    'Soal tolong-menolong tanpa unsur persatuan biasanya sila kedua, bukan ketiga; perhatikan penekanan ceritanya.',
                    'Musyawarah adalah sila keempat, sedangkan hasil yang adil merata adalah sila kelima.',
                    'Menganggap Pancasila sama dengan sosialisme atau liberalisme; Pancasila adalah ideologi tersendiri.',
                    'Mengira ideologi terbuka berarti sila-sila boleh diubah; yang berkembang adalah penjabarannya, bukan nilai dasarnya.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Seorang kepala desa membagikan bantuan secara merata kepada seluruh warga yang berhak tanpa membedakan suku, agama, dan pilihan politik mereka. Sikap tersebut paling mencerminkan sila …',
                        'opsi' => [
                            'Pertama',
                            'Kedua',
                            'Ketiga',
                            'Keempat',
                            'Kelima',
                        ],
                        'kunci' => 'E',
                        'pembahasan' => 'Pembagian bantuan yang merata dan adil bagi seluruh warga mencerminkan keadilan sosial, yaitu sila kelima. Penekanannya bukan pada musyawarah (sila keempat) melainkan pada pemerataan keadilan.',
                    ],
                    [
                        'soal' => 'Perbedaan mendasar Pancasila dengan komunisme adalah Pancasila …',
                        'opsi' => [
                            'Menolak hak milik pribadi sepenuhnya',
                            'Mengakui Tuhan dan melindungi kehidupan beragama',
                            'Menghapuskan peran negara',
                            'Menolak musyawarah',
                            'Mengutamakan persaingan bebas',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Pancasila mengakui Ketuhanan Yang Maha Esa dan negara melindungi kemerdekaan beragama, sedangkan komunisme pada dasarnya ateistis dan menolak peran agama.',
                    ],
                    [
                        'soal' => 'Nilai Pancasila yang dijabarkan ke dalam peraturan perundang-undangan dan kebijakan pemerintah disebut nilai …',
                        'opsi' => [
                            'Dasar',
                            'Praksis',
                            'Instrumental',
                            'Universal',
                            'Abadi',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Nilai instrumental adalah penjabaran nilai dasar Pancasila ke dalam norma hukum dan kebijakan. Nilai praksis adalah pengamalan nyatanya dalam perilaku sehari-hari.',
                    ],
                ],
                'tips' => 'Saat membaca soal cerita, cari kata kerjanya: beribadah dan toleransi agama ke sila 1, menolong dan adil manusiawi ke sila 2, menjaga persatuan ke sila 3, bermusyawarah ke sila 4, berbagi secara merata ke sila 5.',
            ],
            [
                'judul' => 'UUD 1945: Sejarah, Pembukaan, dan Amandemen',
                'slug' => 'uud-1945-sejarah-amandemen',
                'isi' => [
                    'Undang-Undang Dasar Negara Republik Indonesia Tahun 1945 adalah konstitusi tertulis yang menjadi hukum tertinggi di Indonesia. Rancangannya disusun oleh BPUPKI pada sidang kedua bulan Juli 1945 melalui Panitia Perancang Undang-Undang Dasar yang diketuai Soekarno, dengan Panitia Kecil yang diketuai Soepomo. Rancangan itu kemudian disahkan oleh PPKI pada 18 Agustus 1945, sehari setelah proklamasi kemerdekaan, dengan beberapa perubahan penting termasuk rumusan sila pertama Pancasila. Sejak saat itu UUD 1945 menjadi landasan penyelenggaraan negara, meskipun dalam perjalanan sejarahnya Indonesia sempat memakai konstitusi lain.',
                    'Memahami sejarah konstitusi penting karena soal TWK sering menanyakan urutan dan masa berlaku tiap konstitusi. Indonesia pernah berlaku Konstitusi Republik Indonesia Serikat pada masa negara federal, lalu Undang-Undang Dasar Sementara 1950 pada masa demokrasi liberal, sebelum akhirnya kembali ke UUD 1945 melalui Dekrit Presiden 5 Juli 1959. Setelah reformasi 1998, UUD 1945 diamandemen empat kali antara tahun 1999 sampai 2002. Amandemen itu mengubah banyak pasal, tetapi Pembukaan, bentuk negara kesatuan, dan sistem pemerintahan presidensial dipertahankan.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Pembukaan UUD 1945',
                        'isi' => [
                            'Pembukaan UUD 1945 terdiri atas empat alinea yang masing-masing mengandung makna mendalam. Alinea pertama menyatakan bahwa kemerdekaan adalah hak segala bangsa dan penjajahan harus dihapuskan karena tidak sesuai dengan perikemanusiaan dan perikeadilan. Alinea kedua menggambarkan perjuangan pergerakan kemerdekaan yang telah sampai pada pintu gerbang kemerdekaan. Alinea ketiga memuat pernyataan kemerdekaan atas berkat rahmat Allah Yang Maha Kuasa dan dorongan keinginan luhur untuk berkehidupan kebangsaan yang bebas. Alinea keempat memuat tujuan negara, dasar negara Pancasila, serta susunan negara Republik Indonesia yang berkedaulatan rakyat.',
                            'Tujuan negara dalam alinea keempat ada empat, yaitu melindungi segenap bangsa Indonesia dan seluruh tumpah darah Indonesia, memajukan kesejahteraan umum, mencerdaskan kehidupan bangsa, dan ikut melaksanakan ketertiban dunia yang berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial. Pembukaan tidak ikut diamandemen karena memuat dasar negara dan cita-cita luhur bangsa; mengubah Pembukaan sama artinya dengan membubarkan negara yang diproklamasikan pada 17 Agustus 1945. Karena itu dalam kesepakatan amandemen ditegaskan bahwa Pembukaan tidak diubah.',
                        ],
                    ],
                    [
                        'judul' => 'Perjalanan Konstitusi Indonesia',
                        'isi' => [
                            'Setelah pengakuan kedaulatan pada akhir 1949, Indonesia berbentuk negara federal bernama Republik Indonesia Serikat dan memakai Konstitusi RIS yang berlaku mulai 27 Desember 1949. Bentuk federal ini tidak bertahan lama karena dianggap warisan penjajah dan tidak sesuai cita-cita persatuan. Pada 17 Agustus 1950 Indonesia kembali menjadi negara kesatuan dan memakai Undang-Undang Dasar Sementara 1950, dengan sistem pemerintahan parlementer dan demokrasi liberal. Masa ini ditandai sering bergantinya kabinet dan belum berhasilnya Konstituante hasil Pemilu 1955 menyusun undang-undang dasar baru.',
                            'Kebuntuan itu diakhiri Dekrit Presiden 5 Juli 1959 yang membubarkan Konstituante, menyatakan berlakunya kembali UUD 1945, dan membentuk Majelis Permusyawaratan Rakyat Sementara serta Dewan Pertimbangan Agung Sementara. Sejak itu UUD 1945 berlaku terus sampai sekarang. Pada masa Orde Baru, UUD 1945 dianggap sakral dan nyaris tidak boleh disentuh, yang antara lain menyebabkan kekuasaan presiden sangat besar dan tidak ada batas masa jabatan yang tegas. Pengalaman inilah yang mendorong tuntutan amandemen pada masa reformasi agar kekuasaan lebih dibatasi dan demokrasi lebih terjamin.',
                        ],
                    ],
                    [
                        'judul' => 'Empat Kali Amandemen',
                        'isi' => [
                            'Amandemen pertama ditetapkan pada 19 Oktober 1999, membatasi masa jabatan presiden menjadi maksimal dua periode serta mempertegas kewenangan DPR dalam membentuk undang-undang. Amandemen kedua pada 18 Agustus 2000 mengatur otonomi daerah, hak asasi manusia dalam Pasal 28A sampai 28J, wilayah negara, serta pertahanan dan keamanan. Amandemen ketiga pada 9 November 2001 mengatur pemilihan presiden secara langsung, pembentukan Dewan Perwakilan Daerah dan Mahkamah Konstitusi, serta perubahan kedudukan MPR. Amandemen keempat pada 10 Agustus 2002 menyempurnakan aturan pemilihan presiden, membentuk Komisi Yudisial, dan menegaskan lambang negara serta lagu kebangsaan.',
                            'Syarat perubahan UUD diatur dalam Pasal 37. Usul perubahan dapat diajukan oleh sekurang-kurangnya sepertiga anggota MPR, sidang dihadiri sekurang-kurangnya dua pertiga anggota MPR, dan keputusan diambil dengan persetujuan sekurang-kurangnya lima puluh persen ditambah satu anggota dari seluruh anggota MPR. Khusus bentuk negara kesatuan tidak dapat dilakukan perubahan, sebagaimana ditegaskan Pasal 37 ayat (5). Setelah amandemen, UUD 1945 terdiri atas Pembukaan, pasal-pasal yang jumlahnya berkembang menjadi 73 pasal karena adanya pasal-pasal sisipan berhuruf, serta aturan peralihan dan aturan tambahan.',
                        ],
                    ],
                    [
                        'judul' => 'Prinsip Penting Hasil Amandemen',
                        'isi' => [
                            'Beberapa prinsip pokok dalam UUD 1945 hasil amandemen wajib dihafalkan. Pasal 1 ayat (1) menegaskan Indonesia adalah negara kesatuan yang berbentuk republik. Pasal 1 ayat (2) menyatakan kedaulatan berada di tangan rakyat dan dilaksanakan menurut undang-undang dasar. Pasal 1 ayat (3) menegaskan Indonesia adalah negara hukum. Presiden memegang kekuasaan pemerintahan menurut undang-undang dasar, dibantu wakil presiden, dan dipilih langsung oleh rakyat untuk masa jabatan lima tahun dan dapat dipilih kembali dalam jabatan yang sama hanya untuk satu kali masa jabatan berikutnya.',
                            'Amandemen juga memperkuat sistem checks and balances antarlembaga negara. DPR memegang kekuasaan membentuk undang-undang bersama presiden, DPD mewakili kepentingan daerah, Mahkamah Konstitusi menguji undang-undang terhadap UUD, dan Badan Pemeriksa Keuangan mengaudit pengelolaan keuangan negara. Hak asasi manusia dijamin secara rinci, otonomi daerah diperluas, dan pemilihan umum diselenggarakan secara langsung, umum, bebas, rahasia, jujur, dan adil. Semua perubahan ini diarahkan agar tidak ada lagi kekuasaan yang terlalu terpusat pada satu lembaga atau satu orang.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Perjalanan konstitusi Indonesia',
                        'kolom' => [
                            'Konstitusi',
                            'Masa berlaku',
                            'Keterangan',
                        ],
                        'baris' => [
                            [
                                'UUD 1945',
                                '18 Agustus 1945-27 Desember 1949',
                                'Disahkan PPKI, sistem presidensial',
                            ],
                            [
                                'Konstitusi RIS',
                                '27 Desember 1949-17 Agustus 1950',
                                'Negara federal Republik Indonesia Serikat',
                            ],
                            [
                                'UUDS 1950',
                                '17 Agustus 1950-5 Juli 1959',
                                'Negara kesatuan, sistem parlementer',
                            ],
                            [
                                'UUD 1945 (kembali)',
                                'Sejak Dekrit Presiden 5 Juli 1959',
                                'Berlaku sampai sekarang, diamandemen 1999-2002',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Empat amandemen UUD 1945',
                        'kolom' => [
                            'Amandemen',
                            'Tanggal',
                            'Pokok perubahan',
                        ],
                        'baris' => [
                            [
                                'Pertama',
                                '19 Oktober 1999',
                                'Batas masa jabatan presiden dua periode, penguatan DPR',
                            ],
                            [
                                'Kedua',
                                '18 Agustus 2000',
                                'Otonomi daerah, HAM Pasal 28A-28J, wilayah negara',
                            ],
                            [
                                'Ketiga',
                                '9 November 2001',
                                'Pilpres langsung, DPD, Mahkamah Konstitusi',
                            ],
                            [
                                'Keempat',
                                '10 Agustus 2002',
                                'Komisi Yudisial, lambang negara, lagu kebangsaan',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'UUD 1945 disahkan PPKI pada 18 Agustus 1945.',
                    'Konstitusi yang pernah berlaku: UUD 1945, Konstitusi RIS, UUDS 1950, lalu kembali UUD 1945 lewat Dekrit 5 Juli 1959.',
                    'Pembukaan UUD 1945 tidak diamandemen; alinea keempat memuat tujuan negara dan Pancasila.',
                    'Amandemen dilakukan empat kali pada 1999, 2000, 2001, dan 2002.',
                    'Bentuk negara kesatuan tidak dapat diubah menurut Pasal 37 ayat (5).',
                ],
                'jebakan' => [
                    'Mengira UUD 1945 disahkan bersamaan proklamasi 17 Agustus; yang benar 18 Agustus 1945 oleh PPKI.',
                    'Menukar urutan Konstitusi RIS dan UUDS 1950.',
                    'Mengira Pembukaan ikut diamandemen; Pembukaan dipertahankan utuh.',
                    'Mengira Mahkamah Konstitusi lahir pada amandemen pertama; MK dibentuk melalui amandemen ketiga tahun 2001.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Indonesia kembali memberlakukan UUD 1945 setelah masa UUDS 1950 melalui …',
                        'opsi' => [
                            'Maklumat Wakil Presiden',
                            'Dekrit Presiden 5 Juli 1959',
                            'Supersemar 11 Maret 1966',
                            'Ketetapan MPRS 1966',
                            'Amandemen pertama 1999',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Dekrit Presiden 5 Juli 1959 membubarkan Konstituante dan menyatakan UUD 1945 berlaku kembali, mengakhiri masa UUDS 1950.',
                    ],
                    [
                        'soal' => 'Tujuan negara Indonesia yang tercantum dalam alinea keempat Pembukaan UUD 1945 antara lain …',
                        'opsi' => [
                            'Menjadi negara adidaya di Asia',
                            'Mencerdaskan kehidupan bangsa',
                            'Menguasai wilayah negara tetangga',
                            'Menghapuskan semua partai politik',
                            'Menjadikan satu agama sebagai agama negara',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Empat tujuan negara adalah melindungi segenap bangsa dan tumpah darah, memajukan kesejahteraan umum, mencerdaskan kehidupan bangsa, dan ikut melaksanakan ketertiban dunia.',
                    ],
                    [
                        'soal' => 'Pembentukan Mahkamah Konstitusi dan Dewan Perwakilan Daerah merupakan hasil amandemen UUD 1945 yang …',
                        'opsi' => [
                            'Pertama tahun 1999',
                            'Kedua tahun 2000',
                            'Ketiga tahun 2001',
                            'Keempat tahun 2002',
                            'Kelima tahun 2003',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Amandemen ketiga pada 9 November 2001 mengatur pilpres langsung serta membentuk DPD dan Mahkamah Konstitusi.',
                    ],
                ],
                'tips' => 'Kunci bab ini adalah urutan: 1945 UUD disahkan, 1949 Konstitusi RIS, 1950 UUDS, 1959 Dekrit kembali ke UUD 1945, 1999-2002 empat amandemen. Hafalkan urutan itu beserta satu ciri khas tiap tahap.',
            ],
            [
                'judul' => 'Pasal-Pasal Penting UUD 1945 dan Hak Asasi Manusia',
                'slug' => 'pasal-penting-ham',
                'isi' => [
                    'Sebagian besar soal konstitusi dalam TWK pada dasarnya menanyakan isi pasal. Kabar baiknya, pasal yang diujikan berputar pada kelompok yang sama dari tahun ke tahun: hak dan kewajiban warga negara, hak asasi manusia, agama, pertahanan keamanan, pendidikan, perekonomian, dan kesejahteraan sosial. Menguasai peta pasal akan membuat peserta mampu menjawab tanpa menghafal seluruh batang tubuh undang-undang dasar kata demi kata. Yang perlu dihafal adalah nomor pasal beserta pokok isinya, lalu beberapa ayat yang sangat khas seperti anggaran pendidikan dua puluh persen dan batas masa jabatan presiden.',
                    'Bab ini menyusun peta pasal tersebut sekaligus menguraikan hak asasi manusia yang diatur dalam Pasal 28A sampai 28J. HAM menjadi materi penting karena berkaitan langsung dengan sila kedua Pancasila dan dengan tugas aparatur negara sebagai pelayan publik. Peserta juga harus mampu membedakan hak warga negara, kewajiban warga negara, dan hak asasi manusia, karena ketiganya sering dicampuradukkan dalam pilihan jawaban.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Peta Pasal-Pasal yang Sering Diujikan',
                        'isi' => [
                            'Pasal 27 mengatur hak dan kewajiban warga negara: ayat (1) persamaan kedudukan di dalam hukum dan pemerintahan, ayat (2) hak atas pekerjaan dan penghidupan yang layak, ayat (3) hak dan kewajiban ikut serta dalam upaya pembelaan negara. Pasal 28 menjamin kemerdekaan berserikat, berkumpul, dan mengeluarkan pikiran. Pasal 29 mengatur agama: ayat (1) negara berdasar atas Ketuhanan Yang Maha Esa, ayat (2) negara menjamin kemerdekaan tiap penduduk untuk memeluk agamanya dan beribadah menurut agamanya. Pasal 30 mengatur pertahanan dan keamanan negara, termasuk kedudukan TNI dan Polri serta hak dan kewajiban warga dalam usaha pertahanan dan keamanan.',
                            'Pasal 31 mengatur pendidikan dan kebudayaan dalam arti pendidikan: setiap warga negara berhak mendapat pendidikan, wajib mengikuti pendidikan dasar, dan negara memprioritaskan anggaran pendidikan sekurang-kurangnya dua puluh persen dari APBN serta APBD. Pasal 32 mengatur kebudayaan nasional dan penghormatan terhadap bahasa daerah. Pasal 33 mengatur perekonomian: perekonomian disusun sebagai usaha bersama berdasar asas kekeluargaan, cabang produksi yang penting dan menguasai hajat hidup orang banyak dikuasai negara, dan bumi, air, serta kekayaan alam dikuasai negara untuk sebesar-besar kemakmuran rakyat. Pasal 34 mengatur kesejahteraan sosial: fakir miskin dan anak terlantar dipelihara oleh negara, serta negara mengembangkan sistem jaminan sosial. Pasal 36 menetapkan bahasa negara ialah bahasa Indonesia.',
                        ],
                    ],
                    [
                        'judul' => 'Hak Asasi Manusia Pasal 28A sampai 28J',
                        'isi' => [
                            'Pengaturan HAM yang rinci adalah hasil amandemen kedua tahun 2000. Pasal 28A menjamin hak untuk hidup dan mempertahankan hidup. Pasal 28B menjamin hak berkeluarga, melanjutkan keturunan, dan hak anak atas kelangsungan hidup, tumbuh kembang, serta perlindungan dari kekerasan dan diskriminasi. Pasal 28C menjamin hak mengembangkan diri, memperoleh pendidikan, dan memajukan diri secara kolektif. Pasal 28D menjamin hak atas pengakuan, jaminan, perlindungan, dan kepastian hukum yang adil, hak bekerja dengan imbalan yang layak, serta hak memperoleh kesempatan yang sama dalam pemerintahan.',
                            'Pasal 28E menjamin kemerdekaan memeluk agama dan beribadat, memilih pendidikan, pekerjaan, kewarganegaraan, tempat tinggal, serta kebebasan berserikat, berkumpul, dan mengeluarkan pendapat. Pasal 28F menjamin hak berkomunikasi dan memperoleh informasi. Pasal 28G menjamin hak atas perlindungan diri pribadi, keluarga, kehormatan, martabat, dan harta benda, serta rasa aman. Pasal 28H menjamin hak hidup sejahtera lahir batin, bertempat tinggal, mendapat lingkungan hidup yang baik dan sehat, serta memperoleh pelayanan kesehatan. Pasal 28I menegaskan hak yang tidak dapat dikurangi dalam keadaan apa pun, dan Pasal 28J mengatur kewajiban menghormati HAM orang lain serta kewajiban tunduk pada pembatasan yang ditetapkan undang-undang.',
                        ],
                    ],
                    [
                        'judul' => 'Hak yang Tidak Dapat Dikurangi dan Kewajiban Asasi',
                        'isi' => [
                            'Hak asasi yang tidak dapat dikurangi dalam keadaan apa pun disebut hak non-derogable, diatur dalam Pasal 28I ayat (1). Hak-hak itu meliputi hak untuk hidup, hak untuk tidak disiksa, hak kemerdekaan pikiran dan hati nurani, hak beragama, hak untuk tidak diperbudak, hak untuk diakui sebagai pribadi di hadapan hukum, dan hak untuk tidak dituntut atas dasar hukum yang berlaku surut. Artinya, bahkan dalam keadaan perang atau darurat sekalipun, negara tidak boleh menghilangkan hak-hak tersebut. Pasal 28I ayat (2) juga menegaskan setiap orang berhak bebas dari perlakuan diskriminatif.',
                            'HAM tidak hanya berisi hak, tetapi juga kewajiban. Pasal 28J ayat (1) mewajibkan setiap orang menghormati hak asasi orang lain. Ayat (2) menyatakan bahwa dalam menjalankan hak dan kebebasannya, setiap orang wajib tunduk kepada pembatasan yang ditetapkan dengan undang-undang demi menjamin pengakuan dan penghormatan atas hak orang lain serta memenuhi tuntutan yang adil sesuai pertimbangan moral, nilai agama, keamanan, dan ketertiban umum. Dengan kata lain, kebebasan seseorang berhenti ketika mulai mengganggu kebebasan orang lain. Penegakan HAM di Indonesia didukung Komisi Nasional Hak Asasi Manusia atau Komnas HAM yang dibentuk berdasarkan Undang-Undang Nomor 39 Tahun 1999, serta Pengadilan HAM berdasarkan Undang-Undang Nomor 26 Tahun 2000.',
                        ],
                    ],
                    [
                        'judul' => 'Hak dan Kewajiban Warga Negara',
                        'isi' => [
                            'Warga negara Indonesia adalah orang-orang bangsa Indonesia asli dan orang-orang bangsa lain yang disahkan dengan undang-undang sebagai warga negara, sebagaimana diatur Pasal 26 UUD 1945 dan Undang-Undang Nomor 12 Tahun 2006 tentang Kewarganegaraan. Undang-undang itu menganut asas ius sanguinis atau keturunan sebagai asas utama, ditambah asas ius soli secara terbatas untuk mencegah kewarganegaraan ganda dan tanpa kewarganegaraan. Anak hasil perkawinan campuran dapat memiliki kewarganegaraan ganda terbatas sampai usia delapan belas tahun, lalu harus memilih salah satu.',
                            'Contoh hak warga negara adalah hak mendapat pendidikan, pekerjaan yang layak, perlindungan hukum, dan ikut serta dalam pemerintahan. Contoh kewajiban warga negara adalah menaati hukum dan pemerintahan, membayar pajak, ikut serta dalam usaha pertahanan dan keamanan negara, serta menghormati hak orang lain. Soal sering mencampur hak dan kewajiban dalam satu daftar dan menanyakan mana yang termasuk kewajiban. Triknya, hak selalu berupa sesuatu yang diterima atau dinikmati, sedangkan kewajiban berupa sesuatu yang harus dilakukan atau ditunaikan. Membayar pajak, misalnya, adalah kewajiban, sedangkan memperoleh pelayanan publik yang baik adalah hak.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Peta pasal penting UUD 1945',
                        'kolom' => [
                            'Pasal',
                            'Pokok isi',
                        ],
                        'baris' => [
                            [
                                'Pasal 1',
                                'Negara kesatuan berbentuk republik, kedaulatan rakyat, negara hukum',
                            ],
                            [
                                'Pasal 26',
                                'Warga negara dan penduduk',
                            ],
                            [
                                'Pasal 27',
                                'Persamaan di hadapan hukum, pekerjaan layak, bela negara',
                            ],
                            [
                                'Pasal 28A-28J',
                                'Hak asasi manusia',
                            ],
                            [
                                'Pasal 29',
                                'Ketuhanan Yang Maha Esa dan kemerdekaan beragama',
                            ],
                            [
                                'Pasal 30',
                                'Pertahanan dan keamanan negara, TNI dan Polri',
                            ],
                            [
                                'Pasal 31',
                                'Pendidikan, anggaran pendidikan minimal 20 persen',
                            ],
                            [
                                'Pasal 32',
                                'Kebudayaan nasional dan bahasa daerah',
                            ],
                            [
                                'Pasal 33',
                                'Perekonomian, asas kekeluargaan, kekayaan alam untuk kemakmuran rakyat',
                            ],
                            [
                                'Pasal 34',
                                'Fakir miskin dan anak terlantar dipelihara negara, jaminan sosial',
                            ],
                            [
                                'Pasal 35',
                                'Bendera negara Sang Merah Putih',
                            ],
                            [
                                'Pasal 36',
                                'Bahasa negara bahasa Indonesia',
                            ],
                            [
                                'Pasal 36A',
                                'Lambang negara Garuda Pancasila',
                            ],
                            [
                                'Pasal 36B',
                                'Lagu kebangsaan Indonesia Raya',
                            ],
                            [
                                'Pasal 37',
                                'Syarat perubahan undang-undang dasar',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Hak asasi yang tidak dapat dikurangi (Pasal 28I ayat 1)',
                        'kolom' => [
                            'Hak non-derogable',
                            'Keterangan',
                        ],
                        'baris' => [
                            [
                                'Hak untuk hidup',
                                'Tidak boleh dirampas dalam keadaan apa pun',
                            ],
                            [
                                'Hak untuk tidak disiksa',
                                'Larangan penyiksaan mutlak',
                            ],
                            [
                                'Hak kemerdekaan pikiran dan hati nurani',
                                'Kebebasan batin setiap orang',
                            ],
                            [
                                'Hak beragama',
                                'Kemerdekaan memeluk dan menjalankan agama',
                            ],
                            [
                                'Hak untuk tidak diperbudak',
                                'Larangan perbudakan',
                            ],
                            [
                                'Hak diakui sebagai pribadi di hadapan hukum',
                                'Subjek hukum yang setara',
                            ],
                            [
                                'Hak untuk tidak dituntut dengan hukum berlaku surut',
                                'Asas legalitas dalam hukum pidana',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Peta pasal: 27 hak-kewajiban, 28 HAM, 29 agama, 30 pertahanan, 31 pendidikan, 33 ekonomi, 34 kesejahteraan, 36 bahasa.',
                    'Anggaran pendidikan minimal 20 persen APBN dan APBD diatur Pasal 31 ayat (4).',
                    'HAM diatur Pasal 28A sampai 28J hasil amandemen kedua tahun 2000.',
                    'Hak non-derogable diatur Pasal 28I ayat (1); kewajiban menghormati HAM orang lain Pasal 28J.',
                    'Kewarganegaraan diatur UU Nomor 12 Tahun 2006 dengan asas utama ius sanguinis.',
                ],
                'jebakan' => [
                    'Menukar Pasal 33 (perekonomian) dengan Pasal 34 (kesejahteraan sosial).',
                    'Mengira fakir miskin dipelihara negara ada di Pasal 33; yang benar Pasal 34 ayat (1).',
                    'Menyebut hak memperoleh pendidikan sebagai hak non-derogable; daftar resminya ada di Pasal 28I ayat (1).',
                    'Mengira asas kewarganegaraan Indonesia adalah ius soli; asas utamanya ius sanguinis.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Negara memprioritaskan anggaran pendidikan sekurang-kurangnya 20 persen dari APBN dan APBD. Ketentuan ini terdapat dalam UUD 1945 Pasal …',
                        'opsi' => [
                            '27 ayat (2)',
                            '28C ayat (1)',
                            '31 ayat (4)',
                            '33 ayat (3)',
                            '34 ayat (2)',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Pasal 31 mengatur pendidikan. Ayat (4) mewajibkan negara memprioritaskan anggaran pendidikan sekurang-kurangnya 20 persen dari APBN serta APBD.',
                    ],
                    [
                        'soal' => 'Berikut ini yang termasuk hak asasi yang tidak dapat dikurangi dalam keadaan apa pun adalah …',
                        'opsi' => [
                            'Hak memilih pekerjaan',
                            'Hak untuk tidak disiksa',
                            'Hak memperoleh informasi',
                            'Hak berserikat',
                            'Hak bertempat tinggal',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Pasal 28I ayat (1) mencantumkan hak untuk tidak disiksa sebagai hak non-derogable, bersama hak hidup, hak beragama, dan hak untuk tidak diperbudak.',
                    ],
                    [
                        'soal' => 'Bumi, air, dan kekayaan alam yang terkandung di dalamnya dikuasai oleh negara untuk sebesar-besar kemakmuran rakyat. Ketentuan tersebut terdapat dalam Pasal …',
                        'opsi' => [
                            '31 ayat (2)',
                            '32 ayat (1)',
                            '33 ayat (3)',
                            '34 ayat (1)',
                            '28H ayat (1)',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Pasal 33 ayat (3) mengatur penguasaan negara atas bumi, air, dan kekayaan alam untuk sebesar-besar kemakmuran rakyat.',
                    ],
                ],
                'tips' => 'Nyanyikan peta pasal dalam hati: 27 warga, 28 HAM, 29 agama, 30 pertahanan, 31 pendidikan, 32 budaya, 33 ekonomi, 34 miskin dipelihara, 35 bendera, 36 bahasa. Urutan berurutan ini mudah diingat dan menjawab banyak soal.',
            ],
            [
                'judul' => 'NKRI dan Otonomi Daerah',
                'slug' => 'nkri-otonomi-daerah',
                'isi' => [
                    'Negara Kesatuan Republik Indonesia adalah bentuk negara yang dipilih para pendiri bangsa dan ditegaskan dalam Pasal 1 ayat (1) UUD 1945: negara Indonesia ialah negara kesatuan yang berbentuk republik. Bentuk kesatuan ini bahkan dikunci secara konstitusional karena Pasal 37 ayat (5) menyatakan khusus mengenai bentuk negara kesatuan tidak dapat dilakukan perubahan. Pilihan ini lahir dari kesadaran bahwa Indonesia yang sangat majemuk memerlukan ikatan persatuan yang kuat, dan pengalaman singkat berbentuk federal pada masa Republik Indonesia Serikat membuktikan bentuk itu tidak sesuai dengan cita-cita bangsa.',
                    'Dalam negara kesatuan, kedaulatan tertinggi berada pada pemerintah pusat, dan daerah merupakan bagian yang tidak terpisahkan dari negara. Namun negara kesatuan Indonesia bukanlah negara yang serba terpusat. Daerah diberi kewenangan luas untuk mengatur dan mengurus urusan pemerintahannya sendiri melalui otonomi daerah, agar pelayanan publik lebih dekat dengan masyarakat dan kekhasan daerah tetap terpelihara. Bab ini membahas unsur negara, pembagian wilayah, otonomi daerah, serta daerah khusus dan istimewa.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Unsur Negara dan Wilayah Indonesia',
                        'isi' => [
                            'Menurut hukum internasional, suatu negara harus memenuhi unsur rakyat, wilayah, pemerintahan yang berdaulat, dan pengakuan dari negara lain. Rakyat adalah semua orang yang tinggal di wilayah negara dan tunduk pada kekuasaannya, sedangkan warga negara adalah rakyat yang memiliki ikatan hukum kewarganegaraan. Wilayah Indonesia ditegaskan dalam Pasal 25A UUD 1945 sebagai negara kepulauan yang berciri nusantara dengan wilayah yang batas-batas dan hak-haknya ditetapkan dengan undang-undang. Wilayah itu meliputi daratan, perairan pedalaman dan laut teritorial, serta ruang udara di atasnya.',
                            'Selain wilayah kedaulatan, Indonesia memiliki hak berdaulat atas Zona Ekonomi Eksklusif sejauh 200 mil laut dari garis pangkal, yang diatur dalam Undang-Undang Nomor 5 Tahun 1983. Di zona ini Indonesia berhak mengeksplorasi dan memanfaatkan sumber daya alam, tetapi negara lain tetap bebas melayari perairannya. Pembedaan antara kedaulatan penuh dan hak berdaulat ini sering diujikan. Indonesia juga memiliki landas kontinen, yaitu dasar laut dan tanah di bawahnya yang merupakan kelanjutan alamiah daratan. Konsep negara kepulauan ini diakui dunia melalui Konvensi Hukum Laut PBB atau UNCLOS 1982 yang diratifikasi Indonesia dengan Undang-Undang Nomor 17 Tahun 1985.',
                        ],
                    ],
                    [
                        'judul' => 'Pembagian Daerah dan Otonomi Daerah',
                        'isi' => [
                            'Pasal 18 UUD 1945 menyatakan negara kesatuan Republik Indonesia dibagi atas daerah-daerah provinsi, dan daerah provinsi dibagi atas kabupaten dan kota, yang tiap-tiapnya mempunyai pemerintahan daerah yang diatur dengan undang-undang. Pemerintahan daerah provinsi dipimpin gubernur, kabupaten dipimpin bupati, dan kota dipimpin wali kota, yang dipilih secara demokratis. Di tiap daerah terdapat Dewan Perwakilan Rakyat Daerah atau DPRD sebagai lembaga perwakilan rakyat daerah. Pasal 18A mengatur hubungan kewenangan antara pemerintah pusat dan daerah, sedangkan Pasal 18B mengakui satuan pemerintahan daerah yang bersifat khusus atau istimewa serta kesatuan masyarakat hukum adat.',
                            'Otonomi daerah dilaksanakan berdasarkan Undang-Undang Nomor 23 Tahun 2014 tentang Pemerintahan Daerah. Prinsipnya, daerah berwenang mengatur semua urusan pemerintahan kecuali urusan yang oleh undang-undang ditentukan menjadi urusan pemerintah pusat. Urusan yang tetap menjadi kewenangan pusat dan tidak diserahkan ke daerah ada enam, yaitu politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama. Urusan-urusan ini disebut urusan pemerintahan absolut. Di luar itu terdapat urusan konkuren yang dibagi antara pusat dan daerah, seperti pendidikan, kesehatan, dan pekerjaan umum, serta urusan umum pemerintahan.',
                        ],
                    ],
                    [
                        'judul' => 'Daerah Khusus, Istimewa, dan Desa',
                        'isi' => [
                            'Indonesia mengakui beberapa daerah dengan kekhususan. Daerah Istimewa Yogyakarta memiliki keistimewaan karena sejarahnya sebagai kerajaan yang bergabung dengan republik, termasuk pengisian jabatan gubernur dan wakil gubernur yang berasal dari kesultanan dan pakualaman. Aceh memperoleh otonomi khusus dengan kewenangan menerapkan syariat Islam bagi pemeluknya serta partai politik lokal. Papua dan Papua Barat memperoleh otonomi khusus untuk mempercepat pembangunan dan melindungi hak-hak masyarakat asli Papua. Jakarta sebagai ibu kota negara memiliki kekhususan tersendiri, yang kini diatur sebagai Daerah Khusus Jakarta setelah pemindahan ibu kota ke Nusantara.',
                            'Di tingkat paling bawah terdapat desa, yang diakui sebagai kesatuan masyarakat hukum dengan kewenangan mengatur urusan berdasarkan hak asal usul dan adat istiadat, diatur dalam Undang-Undang Nomor 6 Tahun 2014 tentang Desa. Desa dipimpin kepala desa yang dipilih langsung oleh warga dan memiliki Badan Permusyawaratan Desa. Keberadaan desa menunjukkan bahwa otonomi dan demokrasi di Indonesia berakar sampai ke tingkat komunitas terkecil. Soal sering menanyakan contoh daerah istimewa dan khusus; ingatlah Yogyakarta untuk istimewa, sedangkan Aceh, Papua, dan Jakarta untuk khusus atau otonomi khusus.',
                        ],
                    ],
                    [
                        'judul' => 'Menjaga Keutuhan NKRI',
                        'isi' => [
                            'Keutuhan NKRI menghadapi berbagai ancaman, baik dari dalam maupun luar negeri. Dari dalam, ancaman dapat berupa separatisme yang ingin memisahkan diri, terorisme, radikalisme, konflik antarkelompok, serta korupsi yang melemahkan kepercayaan rakyat. Dari luar, ancaman dapat berupa pelanggaran wilayah, pencurian sumber daya alam, dan intervensi asing. Pasal 30 UUD 1945 menegaskan usaha pertahanan dan keamanan negara dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta oleh TNI dan Polri sebagai kekuatan utama dan rakyat sebagai kekuatan pendukung.',
                            'Menjaga NKRI bukan hanya tugas tentara dan polisi, melainkan tugas seluruh warga negara sesuai Pasal 27 ayat (3) tentang hak dan kewajiban ikut serta dalam upaya pembelaan negara. Wujudnya dalam kehidupan sehari-hari antara lain menaati hukum, menjaga kerukunan, tidak menyebarkan provokasi perpecahan, serta bangga menjadi bangsa Indonesia. Semangat persatuan ini dirumuskan dalam semboyan Bhinneka Tunggal Ika dan cara pandang Wawasan Nusantara, yang dibahas pada bab berikutnya.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Urusan pemerintahan absolut pemerintah pusat',
                        'kolom' => [
                            'Urusan absolut',
                            'Contoh kewenangan pusat',
                        ],
                        'baris' => [
                            [
                                'Politik luar negeri',
                                'Hubungan diplomatik dan perjanjian internasional',
                            ],
                            [
                                'Pertahanan',
                                'TNI dan strategi pertahanan negara',
                            ],
                            [
                                'Keamanan',
                                'Polri dan keamanan nasional',
                            ],
                            [
                                'Yustisi',
                                'Lembaga peradilan dan penegakan hukum nasional',
                            ],
                            [
                                'Moneter dan fiskal nasional',
                                'Bank Indonesia, mata uang, kebijakan APBN',
                            ],
                            [
                                'Agama',
                                'Pengakuan dan pembinaan kehidupan beragama secara nasional',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Daerah khusus dan istimewa',
                        'kolom' => [
                            'Daerah',
                            'Kekhususan',
                        ],
                        'baris' => [
                            [
                                'DI Yogyakarta',
                                'Keistimewaan sejarah kerajaan; gubernur dari kesultanan',
                            ],
                            [
                                'Aceh',
                                'Otonomi khusus; syariat Islam dan partai politik lokal',
                            ],
                            [
                                'Papua dan Papua Barat',
                                'Otonomi khusus; perlindungan masyarakat asli Papua',
                            ],
                            [
                                'Jakarta',
                                'Daerah khusus bekas ibu kota negara',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Pasal 1 ayat (1): Indonesia adalah negara kesatuan berbentuk republik; tidak dapat diubah menurut Pasal 37 ayat (5).',
                    'Pasal 25A: Indonesia negara kepulauan berciri nusantara.',
                    'Otonomi daerah diatur Pasal 18, 18A, 18B dan UU Nomor 23 Tahun 2014.',
                    'Enam urusan absolut pusat: politik luar negeri, pertahanan, keamanan, yustisi, moneter-fiskal nasional, agama.',
                    'ZEE sejauh 200 mil laut diatur UU Nomor 5 Tahun 1983; UNCLOS 1982 diratifikasi UU Nomor 17 Tahun 1985.',
                ],
                'jebakan' => [
                    'Mengira pendidikan dan kesehatan adalah urusan absolut pusat; keduanya urusan konkuren yang dibagi dengan daerah.',
                    'Menukar daerah istimewa (Yogyakarta) dengan daerah khusus (Aceh, Papua, Jakarta).',
                    'Mengira ZEE adalah wilayah kedaulatan penuh; di ZEE Indonesia hanya memiliki hak berdaulat atas sumber daya.',
                    'Mengira gubernur adalah atasan langsung bupati dan wali kota dalam segala hal; hubungan pusat-daerah bersifat pembagian kewenangan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Berikut ini yang merupakan urusan pemerintahan yang tetap menjadi kewenangan pemerintah pusat adalah …',
                        'opsi' => [
                            'Pengelolaan pasar tradisional',
                            'Politik luar negeri',
                            'Pengelolaan taman kota',
                            'Perizinan usaha mikro daerah',
                            'Pengelolaan perpustakaan daerah',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Politik luar negeri termasuk enam urusan absolut pusat bersama pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama.',
                    ],
                    [
                        'soal' => 'Ketentuan bahwa bentuk negara kesatuan tidak dapat diubah terdapat dalam UUD 1945 Pasal …',
                        'opsi' => [
                            '1 ayat (1)',
                            '18 ayat (1)',
                            '25A',
                            '37 ayat (5)',
                            '28I ayat (1)',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Pasal 37 ayat (5) menegaskan khusus mengenai bentuk negara kesatuan tidak dapat dilakukan perubahan.',
                    ],
                    [
                        'soal' => 'Daerah yang berstatus istimewa karena sejarah kerajaan yang bergabung dengan Republik Indonesia adalah …',
                        'opsi' => [
                            'Aceh',
                            'Papua',
                            'Jakarta',
                            'Yogyakarta',
                            'Bali',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Daerah Istimewa Yogyakarta diakui keistimewaannya, termasuk pengisian jabatan gubernur dan wakil gubernur dari kesultanan dan pakualaman.',
                    ],
                ],
                'tips' => 'Hafalkan enam urusan absolut dengan singkatan buatan sendiri: luar negeri, pertahanan, keamanan, yustisi, moneter, agama. Jika pilihan jawaban menyebut urusan di luar enam ini, hampir pasti itu kewenangan daerah.',
            ],
            [
                'judul' => 'Wawasan Nusantara dan Integrasi Nasional',
                'slug' => 'wawasan-nusantara-integrasi',
                'isi' => [
                    'Indonesia adalah negara kepulauan terbesar di dunia, dengan belasan ribu pulau yang membentang dari Sabang sampai Merauke. Keadaan geografis seperti ini menimbulkan tantangan besar: bagaimana menyatukan wilayah yang terpisah lautan dan masyarakat yang sangat beragam menjadi satu kesatuan bangsa dan negara? Jawaban konseptualnya adalah Wawasan Nusantara, yaitu cara pandang bangsa Indonesia tentang diri dan lingkungannya sebagai satu kesatuan yang utuh, meliputi kesatuan politik, ekonomi, sosial budaya, serta pertahanan dan keamanan.',
                    'Wawasan Nusantara bukan sekadar slogan. Ia adalah landasan berpikir dalam menyelenggarakan kehidupan bermasyarakat, berbangsa, dan bernegara, agar perbedaan antar daerah dan antar kelompok tidak berubah menjadi perpecahan. Tujuan akhirnya adalah integrasi nasional, yaitu menyatunya seluruh unsur bangsa menjadi satu kesatuan yang harmonis tanpa menghilangkan keberagaman yang ada. Bab ini membahas asal-usul Wawasan Nusantara, asas dan perwujudannya, serta faktor pendorong dan penghambat integrasi nasional.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Deklarasi Djuanda dan Negara Kepulauan',
                        'isi' => [
                            'Sebelum tahun 1957, wilayah laut Indonesia dihitung hanya tiga mil dari garis pantai tiap pulau, mengikuti aturan warisan Belanda. Akibatnya, laut di antara pulau-pulau Indonesia dianggap laut bebas yang boleh dilayari dan dimanfaatkan kapal asing, dan wilayah negara seolah terpecah-pecah. Keadaan ini diubah oleh Deklarasi Djuanda pada 13 Desember 1957, yang dipelopori Perdana Menteri Djuanda Kartawidjaja. Deklarasi ini menyatakan bahwa segala perairan di sekitar, di antara, dan yang menghubungkan pulau-pulau yang termasuk daratan Indonesia adalah bagian yang wajar dari wilayah daratan Indonesia dan berada di bawah kedaulatan negara kesatuan Republik Indonesia.',
                            'Deklarasi Djuanda kemudian dituangkan dalam Undang-Undang Nomor 4 Prp Tahun 1960 tentang Perairan Indonesia. Perjuangan diplomatik yang panjang akhirnya membuahkan pengakuan dunia melalui Konvensi Hukum Laut PBB atau UNCLOS yang ditandatangani di Montego Bay pada tahun 1982. Konvensi ini mengakui konsep negara kepulauan, sehingga Indonesia berhak menarik garis pangkal kepulauan yang menghubungkan titik-titik terluar pulau-pulaunya. Indonesia meratifikasi konvensi tersebut dengan Undang-Undang Nomor 17 Tahun 1985. Tanggal 13 Desember kini diperingati sebagai Hari Nusantara.',
                        ],
                    ],
                    [
                        'judul' => 'Asas dan Perwujudan Wawasan Nusantara',
                        'isi' => [
                            'Wawasan Nusantara dilandasi beberapa asas, antara lain kepentingan bersama, keadilan, kejujuran, solidaritas, kerja sama, dan kesetiaan terhadap ikrar bersama. Asas kepentingan bersama berarti kepentingan bangsa ditempatkan di atas kepentingan daerah atau golongan. Asas keadilan menuntut pemerataan hasil pembangunan antar daerah. Asas solidaritas menumbuhkan rasa senasib sepenanggungan, misalnya ketika satu daerah tertimpa bencana, daerah lain ikut membantu. Kesetiaan terhadap ikrar bersama mengingatkan pada janji persatuan dalam Sumpah Pemuda dan proklamasi kemerdekaan.',
                            'Perwujudan Wawasan Nusantara tampak dalam empat bidang. Dalam bidang politik, terwujud kesatuan wilayah, kesatuan bangsa, dan kesatuan pemerintahan dengan Pancasila sebagai dasar negara. Dalam bidang ekonomi, kekayaan alam dimanfaatkan untuk kemakmuran bersama dan pembangunan dilakukan merata antar daerah. Dalam bidang sosial budaya, keberagaman budaya dihargai sebagai kekayaan bangsa dengan bahasa Indonesia sebagai bahasa persatuan. Dalam bidang pertahanan keamanan, ancaman terhadap satu daerah dianggap ancaman terhadap seluruh bangsa, dan pertahanan diselenggarakan secara semesta melibatkan seluruh rakyat.',
                        ],
                    ],
                    [
                        'judul' => 'Integrasi Nasional dan Faktor Pendorongnya',
                        'isi' => [
                            'Integrasi nasional adalah proses penyatuan berbagai kelompok sosial budaya ke dalam satu kesatuan wilayah dan identitas nasional. Integrasi tidak berarti menyeragamkan semua perbedaan, melainkan menyatukan perbedaan itu dalam kerangka persatuan. Faktor pendorong integrasi antara lain adanya rasa senasib sepenanggungan akibat penjajahan, cita-cita bersama untuk merdeka dan sejahtera, bahasa Indonesia sebagai bahasa persatuan, Pancasila sebagai dasar negara, serta semboyan Bhinneka Tunggal Ika. Kepemimpinan yang adil dan pemerataan pembangunan juga memperkuat rasa memiliki terhadap negara.',
                            'Di era modern, integrasi diperkuat oleh pendidikan, media massa, transportasi, dan teknologi informasi yang menghubungkan daerah-daerah terpencil dengan pusat. Program pertukaran pelajar, transmigrasi, dan penugasan aparatur negara lintas daerah mempertemukan warga dari berbagai suku sehingga prasangka berkurang. Sebaliknya, ketimpangan pembangunan yang mencolok antar daerah dapat menimbulkan rasa ketidakadilan yang menggerogoti integrasi. Karena itu pemerataan bukan hanya urusan ekonomi, tetapi juga urusan persatuan bangsa.',
                        ],
                    ],
                    [
                        'judul' => 'Faktor Penghambat dan Ancaman Disintegrasi',
                        'isi' => [
                            'Faktor penghambat integrasi nasional antara lain primordialisme yang berlebihan, yaitu kesetiaan sempit pada suku, agama, atau daerah asal; etnosentrisme, yaitu anggapan budaya sendiri paling unggul; serta sikap individualistis dan fanatisme golongan. Keberagaman yang tidak dikelola dengan baik dapat berubah menjadi konflik berlatar suku, agama, ras, dan antargolongan atau SARA. Separatisme adalah ancaman paling nyata karena secara langsung ingin memisahkan wilayah dari NKRI.',
                            'Menghadapi ancaman itu, setiap warga negara berperan menjaga integrasi dengan cara menghargai perbedaan, menolak provokasi, dan mengutamakan dialog dalam menyelesaikan perbedaan. Pemerintah wajib menegakkan hukum secara adil tanpa membeda-bedakan kelompok, karena rasa keadilan adalah perekat persatuan yang paling kuat. Bagi peserta ujian, soal integrasi biasanya berbentuk cerita tentang konflik atau sikap warga, lalu menanyakan sikap yang paling mendukung integrasi nasional. Jawaban yang benar hampir selalu yang menekankan persatuan, toleransi, dan kepentingan bersama, bukan yang membela kelompok sendiri.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Perwujudan Wawasan Nusantara',
                        'kolom' => [
                            'Bidang',
                            'Perwujudan',
                        ],
                        'baris' => [
                            [
                                'Politik',
                                'Satu kesatuan wilayah, bangsa, pemerintahan, dan dasar negara Pancasila',
                            ],
                            [
                                'Ekonomi',
                                'Kekayaan alam untuk kemakmuran bersama, pembangunan merata antar daerah',
                            ],
                            [
                                'Sosial budaya',
                                'Keberagaman budaya sebagai kekayaan, bahasa Indonesia sebagai bahasa persatuan',
                            ],
                            [
                                'Pertahanan keamanan',
                                'Ancaman satu daerah adalah ancaman seluruh bangsa, pertahanan semesta',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Integrasi nasional',
                        'kolom' => [
                            'Faktor pendorong',
                            'Faktor penghambat',
                        ],
                        'baris' => [
                            [
                                'Rasa senasib sepenanggungan',
                                'Primordialisme berlebihan',
                            ],
                            [
                                'Bahasa Indonesia sebagai bahasa persatuan',
                                'Etnosentrisme',
                            ],
                            [
                                'Pancasila dan Bhinneka Tunggal Ika',
                                'Fanatisme golongan dan konflik SARA',
                            ],
                            [
                                'Pemerataan pembangunan dan keadilan',
                                'Ketimpangan antar daerah dan separatisme',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Wawasan Nusantara adalah cara pandang bangsa sebagai satu kesatuan politik, ekonomi, sosial budaya, dan pertahanan keamanan.',
                    'Deklarasi Djuanda 13 Desember 1957 menjadi dasar konsep negara kepulauan; 13 Desember adalah Hari Nusantara.',
                    'UNCLOS 1982 mengakui negara kepulauan dan diratifikasi dengan UU Nomor 17 Tahun 1985.',
                    'Integrasi nasional menyatukan keberagaman tanpa menyeragamkannya.',
                    'Primordialisme, etnosentrisme, dan separatisme menghambat integrasi nasional.',
                ],
                'jebakan' => [
                    'Mengira Wawasan Nusantara hanya soal wilayah laut; ia mencakup politik, ekonomi, sosial budaya, dan hankam.',
                    'Menukar Deklarasi Djuanda (1957) dengan Dekrit Presiden (1959).',
                    'Mengira integrasi berarti menghilangkan budaya daerah; integrasi justru menghargai keberagaman.',
                    'Menyebut bahasa daerah sebagai penghambat integrasi; yang menghambat adalah fanatisme dan primordialisme berlebihan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Deklarasi Djuanda yang menyatakan laut di antara pulau-pulau Indonesia adalah bagian wilayah Indonesia dikeluarkan pada …',
                        'opsi' => [
                            '17 Agustus 1945',
                            '13 Desember 1957',
                            '5 Juli 1959',
                            '10 November 1945',
                            '28 Oktober 1928',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Deklarasi Djuanda dikeluarkan 13 Desember 1957 dan menjadi dasar konsep negara kepulauan, yang kemudian diakui UNCLOS 1982.',
                    ],
                    [
                        'soal' => 'Sikap yang paling mendukung integrasi nasional adalah …',
                        'opsi' => [
                            'Mengutamakan kepentingan suku sendiri dalam penerimaan pegawai',
                            'Menolak warga pendatang yang berbeda agama',
                            'Membantu korban bencana di daerah lain tanpa membedakan latar belakang',
                            'Menyebarkan berita yang mengadu domba antar kelompok',
                            'Menuntut daerahnya memisahkan diri dari NKRI',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Membantu sesama anak bangsa tanpa membedakan latar belakang mencerminkan solidaritas dan rasa senasib sepenanggungan yang memperkuat integrasi nasional.',
                    ],
                    [
                        'soal' => 'Pandangan yang menganggap budaya kelompok sendiri paling unggul dibandingkan budaya kelompok lain disebut …',
                        'opsi' => [
                            'Primordialisme',
                            'Etnosentrisme',
                            'Nasionalisme',
                            'Patriotisme',
                            'Pluralisme',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Etnosentrisme adalah anggapan budaya sendiri paling baik dan merendahkan budaya lain, sehingga menghambat integrasi nasional.',
                    ],
                ],
                'tips' => 'Ingat pasangan tanggal dan konsepnya: 13 Desember 1957 Deklarasi Djuanda untuk Wawasan Nusantara, dan untuk integrasi pilih jawaban yang mengutamakan persatuan serta menolak fanatisme golongan.',
            ],
            [
                'judul' => 'Bhinneka Tunggal Ika: Persatuan dalam Keberagaman',
                'slug' => 'bhinneka-tunggal-ika',
                'isi' => [
                    'Bhinneka Tunggal Ika adalah semboyan negara Indonesia yang tertulis pada pita yang dicengkeram kaki Garuda Pancasila. Artinya, berbeda-beda tetapi tetap satu jua. Semboyan ini merangkum kenyataan Indonesia yang terdiri atas lebih dari seribu suku bangsa, ratusan bahasa daerah, dan berbagai agama serta kepercayaan, namun bersatu dalam satu negara kesatuan. Keberagaman itu bukan kelemahan, melainkan kekayaan yang harus dirawat, karena persatuan Indonesia justru lahir dari kesediaan kelompok-kelompok yang berbeda untuk hidup bersama.',
                    'Semboyan ini ditegaskan dalam Pasal 36A UUD 1945 bersama lambang negara Garuda Pancasila, dan pengaturannya terdapat dalam Undang-Undang Nomor 24 Tahun 2009. Dalam susunan pilar kebangsaan, Bhinneka Tunggal Ika berdiri sejajar dengan Pancasila, UUD 1945, dan NKRI sebagai empat konsensus dasar berbangsa dan bernegara. Bab ini membahas asal-usul semboyan, makna keberagaman Indonesia, hubungannya dengan Sumpah Pemuda, serta pengamalannya dalam kehidupan sehari-hari.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Asal-Usul Semboyan',
                        'isi' => [
                            'Ungkapan Bhinneka Tunggal Ika berasal dari kitab Sutasoma karya Mpu Tantular yang ditulis pada abad ke-14 pada masa Kerajaan Majapahit. Bunyi aslinya dalam bahasa Jawa Kuno adalah bhinnêka tunggal ika tan hana dharma mangrwa, yang kurang lebih berarti berbeda-beda tetapi tetap satu, tidak ada kebenaran yang mendua. Pada masa itu ungkapan ini menggambarkan kerukunan antara pemeluk Hindu dan Buddha yang hidup berdampingan dalam satu kerajaan. Semangat toleransi inilah yang kemudian diangkat kembali oleh para pendiri bangsa.',
                            'Muhammad Yamin adalah tokoh yang mengusulkan agar ungkapan ini dijadikan semboyan negara. Usulan itu diterima dan semboyan Bhinneka Tunggal Ika dicantumkan pada pita lambang negara Garuda Pancasila yang dirancang Sultan Hamid II. Dengan demikian, semboyan negara Indonesia berakar pada kearifan Nusantara sendiri, bukan meniru semboyan negara lain. Fakta yang sering diujikan dari bagian ini adalah nama kitabnya, yaitu Sutasoma, pengarangnya Mpu Tantular, masa penulisannya pada zaman Majapahit, dan tokoh pengusulnya sebagai semboyan negara, yaitu Muhammad Yamin.',
                        ],
                    ],
                    [
                        'judul' => 'Keberagaman Indonesia',
                        'isi' => [
                            'Keberagaman Indonesia tampak dalam banyak segi. Dari segi suku bangsa terdapat suku Jawa, Sunda, Batak, Minangkabau, Bugis, Dayak, Papua, dan ratusan suku lainnya, masing-masing dengan bahasa, adat, pakaian, dan kesenian sendiri. Dari segi agama, negara mengakui dan melindungi pemeluk Islam, Kristen, Katolik, Hindu, Buddha, dan Konghucu, serta aliran kepercayaan terhadap Tuhan Yang Maha Esa. Dari segi geografis, Indonesia membentang dari Sabang sampai Merauke dan dari Miangas sampai Pulau Rote, dengan keadaan alam yang sangat beragam.',
                            'Keberagaman ini ibarat mozaik: tiap keping berbeda warna dan bentuk, tetapi bersama-sama membentuk gambar yang indah. Apabila satu keping memaksakan diri menjadi satu-satunya warna, gambar itu justru rusak. Karena itu Bhinneka Tunggal Ika mengandung dua pesan sekaligus: menghargai perbedaan dan menjaga persatuan. Menekankan perbedaan tanpa persatuan akan menimbulkan perpecahan, sedangkan memaksakan persatuan tanpa menghargai perbedaan akan menimbulkan penindasan. Keseimbangan keduanya adalah inti semboyan ini.',
                        ],
                    ],
                    [
                        'judul' => 'Sumpah Pemuda dan Bahasa Persatuan',
                        'isi' => [
                            'Semangat Bhinneka Tunggal Ika telah hidup jauh sebelum kemerdekaan, salah satunya dalam Sumpah Pemuda pada 28 Oktober 1928. Dalam Kongres Pemuda II di Batavia, para pemuda dari berbagai daerah dan organisasi mengikrarkan tiga hal: bertumpah darah yang satu tanah Indonesia, berbangsa yang satu bangsa Indonesia, dan menjunjung bahasa persatuan bahasa Indonesia. Ikrar ini luar biasa karena diucapkan oleh pemuda-pemuda yang berasal dari suku dan daerah berbeda, tetapi rela melepaskan ego kedaerahannya demi satu bangsa.',
                            'Bahasa Indonesia memegang peran kunci sebagai bahasa persatuan karena dipilih dari bahasa Melayu yang sudah lama menjadi bahasa pergaulan antarsuku dan bersifat netral, tidak mengistimewakan suku terbesar. Kedudukannya ditegaskan Pasal 36 UUD 1945 sebagai bahasa negara. Dengan bahasa persatuan, warga dari daerah mana pun dapat berkomunikasi, belajar, dan bekerja sama tanpa hambatan. Tanggal 28 Oktober diperingati sebagai Hari Sumpah Pemuda, sedangkan bulan Oktober juga diperingati sebagai Bulan Bahasa. Soal sering menanyakan isi ikrar ketiga Sumpah Pemuda, yaitu menjunjung bahasa persatuan, bahasa Indonesia.',
                        ],
                    ],
                    [
                        'judul' => 'Pengamalan dan Ancaman terhadap Bhinneka Tunggal Ika',
                        'isi' => [
                            'Pengamalan Bhinneka Tunggal Ika dalam kehidupan sehari-hari antara lain menghormati teman yang berbeda agama dan suku, tidak mengejek logat atau adat orang lain, ikut menjaga keamanan saat tetangga beribadah, serta menggunakan bahasa Indonesia dalam forum resmi yang dihadiri berbagai daerah. Di tempat kerja, pengamalannya berupa melayani masyarakat tanpa membeda-bedakan latar belakang dan bekerja sama dengan rekan dari mana pun asalnya. Sikap-sikap sederhana ini adalah wujud nyata persatuan dalam keberagaman.',
                            'Ancaman terhadap Bhinneka Tunggal Ika antara lain intoleransi, ujaran kebencian berlatar SARA, penyebaran hoaks yang mengadu domba, serta paham radikal yang ingin mengganti dasar negara dan menolak keberagaman. Di media sosial, ancaman itu tampak dalam komentar yang merendahkan suku atau agama tertentu. Menghadapinya memerlukan sikap kritis terhadap informasi, keberanian melaporkan konten provokatif, dan kesediaan berdialog. Bagi aparatur negara, menjaga Bhinneka Tunggal Ika adalah bagian dari tugas konstitusional, karena negara ini didirikan untuk seluruh rakyat Indonesia tanpa kecuali.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Fakta penting Bhinneka Tunggal Ika',
                        'kolom' => [
                            'Aspek',
                            'Keterangan',
                        ],
                        'baris' => [
                            [
                                'Arti',
                                'Berbeda-beda tetapi tetap satu jua',
                            ],
                            [
                                'Sumber',
                                'Kitab Sutasoma karya Mpu Tantular, masa Kerajaan Majapahit abad ke-14',
                            ],
                            [
                                'Pengusul sebagai semboyan negara',
                                'Muhammad Yamin',
                            ],
                            [
                                'Dasar konstitusional',
                                'Pasal 36A UUD 1945 bersama lambang negara Garuda Pancasila',
                            ],
                            [
                                'Pengaturan undang-undang',
                                'UU Nomor 24 Tahun 2009',
                            ],
                            [
                                'Tempat tercantum',
                                'Pita putih yang dicengkeram kaki Garuda Pancasila',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Tiga ikrar Sumpah Pemuda 28 Oktober 1928',
                        'kolom' => [
                            'Ikrar',
                            'Bunyi pokok',
                        ],
                        'baris' => [
                            [
                                'Pertama',
                                'Bertumpah darah yang satu, tanah Indonesia',
                            ],
                            [
                                'Kedua',
                                'Berbangsa yang satu, bangsa Indonesia',
                            ],
                            [
                                'Ketiga',
                                'Menjunjung bahasa persatuan, bahasa Indonesia',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Bhinneka Tunggal Ika berasal dari kitab Sutasoma karya Mpu Tantular pada masa Majapahit.',
                    'Muhammad Yamin mengusulkannya sebagai semboyan negara; dasar konstitusionalnya Pasal 36A UUD 1945.',
                    'Sumpah Pemuda diikrarkan 28 Oktober 1928 dalam Kongres Pemuda II.',
                    'Bahasa Indonesia adalah bahasa persatuan sekaligus bahasa negara menurut Pasal 36 UUD 1945.',
                    'Empat konsensus dasar: Pancasila, UUD 1945, NKRI, dan Bhinneka Tunggal Ika.',
                ],
                'jebakan' => [
                    'Menukar kitab Sutasoma dengan Negarakertagama; semboyan berasal dari Sutasoma.',
                    'Mengira Bhinneka Tunggal Ika berarti semua harus seragam; artinya justru persatuan dalam perbedaan.',
                    'Menukar tanggal Sumpah Pemuda 28 Oktober 1928 dengan Hari Pahlawan 10 November 1945.',
                    'Mengira bahasa persatuan dipilih dari bahasa suku terbesar; bahasa Indonesia berasal dari bahasa Melayu yang netral.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Semboyan Bhinneka Tunggal Ika diambil dari kitab Sutasoma karya …',
                        'opsi' => [
                            'Mpu Prapanca',
                            'Mpu Tantular',
                            'Mpu Kanwa',
                            'Mpu Sedah',
                            'Mpu Panuluh',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Kitab Sutasoma ditulis Mpu Tantular pada abad ke-14 masa Kerajaan Majapahit dan memuat ungkapan bhinnêka tunggal ika.',
                    ],
                    [
                        'soal' => 'Ikrar ketiga Sumpah Pemuda menyatakan para pemuda menjunjung …',
                        'opsi' => [
                            'Tanah air Indonesia',
                            'Bangsa Indonesia',
                            'Bahasa persatuan, bahasa Indonesia',
                            'Bendera merah putih',
                            'Lagu Indonesia Raya',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Ikrar ketiga Sumpah Pemuda adalah menjunjung bahasa persatuan, bahasa Indonesia. Ikrar pertama tentang tanah air dan ikrar kedua tentang bangsa.',
                    ],
                    [
                        'soal' => 'Sikap yang paling sesuai dengan semangat Bhinneka Tunggal Ika adalah …',
                        'opsi' => [
                            'Menolak berteman dengan orang yang berbeda suku',
                            'Memaksakan adat daerahnya kepada pendatang',
                            'Menghormati tetangga yang berbeda agama dan menjaga kerukunan',
                            'Mengejek logat bahasa daerah lain di media sosial',
                            'Mengutamakan kelompok sendiri dalam pelayanan publik',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Menghormati perbedaan agama dan menjaga kerukunan adalah pengamalan langsung Bhinneka Tunggal Ika, yaitu persatuan dalam keberagaman.',
                    ],
                ],
                'tips' => 'Pasangan hafalan bab ini: Sutasoma-Mpu Tantular-Majapahit-Muhammad Yamin, dan 28 Oktober 1928 untuk Sumpah Pemuda dengan ikrar ketiga tentang bahasa persatuan.',
            ],
            [
                'judul' => 'Lembaga-Lembaga Negara dan Hierarki Peraturan Perundang-Undangan',
                'slug' => 'lembaga-negara',
                'isi' => [
                    'Indonesia menganut pembagian kekuasaan agar tidak ada satu lembaga pun yang berkuasa mutlak. Kekuasaan legislatif atau pembuat undang-undang dijalankan DPR bersama presiden dan DPD, kekuasaan eksekutif dijalankan presiden, dan kekuasaan yudikatif dijalankan Mahkamah Agung, Mahkamah Konstitusi, serta badan peradilan di bawahnya. Di samping itu terdapat lembaga pemeriksa keuangan, lembaga pengawas hakim, bank sentral, dan penyelenggara pemilihan umum. Seluruh lembaga ini sederajat dan saling mengawasi dalam sistem checks and balances, bukan bertingkat seperti piramida dengan satu lembaga tertinggi.',
                    'Sebelum amandemen, MPR adalah lembaga tertinggi negara yang membawahi lembaga-lembaga tinggi lainnya. Setelah amandemen ketiga, kedudukan itu berubah: MPR menjadi lembaga negara yang sederajat dengan lembaga lain, dan kedaulatan rakyat dilaksanakan menurut undang-undang dasar, bukan lagi sepenuhnya oleh MPR. Perubahan ini adalah salah satu materi yang paling sering diujikan. Bab ini memetakan lembaga-lembaga negara beserta dasar hukum dan tugasnya, lalu menutup dengan hierarki peraturan perundang-undangan.',
                ],
                'subbab' => [
                    [
                        'judul' => 'MPR, DPR, dan DPD',
                        'isi' => [
                            'Majelis Permusyawaratan Rakyat atau MPR terdiri atas anggota DPR dan anggota DPD yang dipilih melalui pemilihan umum, diatur dalam Pasal 2 dan Pasal 3 UUD 1945. Tugas MPR adalah mengubah dan menetapkan undang-undang dasar, melantik presiden dan wakil presiden, serta memberhentikan presiden dan wakil presiden dalam masa jabatannya menurut undang-undang dasar. MPR bersidang sedikitnya sekali dalam lima tahun di ibu kota negara. Perhatikan bahwa MPR tidak lagi memilih presiden dan tidak lagi menetapkan garis-garis besar haluan negara seperti pada masa sebelum amandemen.',
                            'Dewan Perwakilan Rakyat atau DPR diatur dalam Pasal 19 sampai 22B. DPR memegang kekuasaan membentuk undang-undang bersama presiden, serta memiliki fungsi legislasi, anggaran, dan pengawasan. Anggota DPR dipilih melalui pemilihan umum untuk masa jabatan lima tahun. DPR juga memiliki hak interpelasi, hak angket, dan hak menyatakan pendapat. Dewan Perwakilan Daerah atau DPD diatur dalam Pasal 22C dan 22D; anggotanya dipilih dari tiap provinsi dengan jumlah yang sama dan seluruhnya tidak lebih dari sepertiga jumlah anggota DPR. DPD dapat mengajukan dan ikut membahas rancangan undang-undang yang berkaitan dengan otonomi daerah, hubungan pusat dan daerah, serta pengelolaan sumber daya alam, dan memberikan pertimbangan kepada DPR, antara lain dalam pemilihan anggota Badan Pemeriksa Keuangan.',
                        ],
                    ],
                    [
                        'judul' => 'Presiden dan Wakil Presiden',
                        'isi' => [
                            'Presiden memegang kekuasaan pemerintahan menurut undang-undang dasar dan dibantu oleh satu orang wakil presiden, sebagaimana diatur Pasal 4 UUD 1945. Presiden dan wakil presiden dipilih langsung oleh rakyat dalam satu pasangan untuk masa jabatan lima tahun, dan dapat dipilih kembali dalam jabatan yang sama hanya untuk satu kali masa jabatan berikutnya. Syarat calon presiden dan wakil presiden antara lain warga negara Indonesia sejak kelahirannya, tidak pernah mengkhianati negara, serta mampu secara rohani dan jasmani, diatur dalam Pasal 6. Pasangan calon diusulkan oleh partai politik atau gabungan partai politik peserta pemilihan umum.',
                            'Sebagai kepala negara dan kepala pemerintahan, presiden berwenang mengangkat dan memberhentikan menteri-menteri, mengajukan rancangan undang-undang, menetapkan peraturan pemerintah, memberi grasi dan rehabilitasi dengan memperhatikan pertimbangan Mahkamah Agung, serta memberi amnesti dan abolisi dengan memperhatikan pertimbangan DPR. Presiden juga memegang kekuasaan tertinggi atas angkatan darat, angkatan laut, dan angkatan udara, serta menyatakan perang, membuat perdamaian, dan perjanjian dengan negara lain dengan persetujuan DPR. Apabila presiden berhalangan tetap, ia digantikan wakil presiden; apabila keduanya berhalangan, tugas dilaksanakan bersama oleh Menteri Luar Negeri, Menteri Dalam Negeri, dan Menteri Pertahanan, lalu MPR memilih presiden dan wakil presiden baru.',
                        ],
                    ],
                    [
                        'judul' => 'Kekuasaan Kehakiman dan Lembaga Lain',
                        'isi' => [
                            'Kekuasaan kehakiman dilakukan oleh Mahkamah Agung dan Mahkamah Konstitusi serta badan peradilan di bawahnya, diatur dalam Pasal 24. Mahkamah Agung adalah pengadilan negara tertinggi yang berwenang mengadili pada tingkat kasasi, menguji peraturan perundang-undangan di bawah undang-undang terhadap undang-undang, dan memberi pertimbangan grasi. Mahkamah Konstitusi berwenang mengadili pada tingkat pertama dan terakhir yang putusannya bersifat final untuk menguji undang-undang terhadap UUD, memutus sengketa kewenangan lembaga negara, memutus pembubaran partai politik, dan memutus perselisihan tentang hasil pemilihan umum. Hakim konstitusi berjumlah sembilan orang, diajukan masing-masing tiga oleh Mahkamah Agung, DPR, dan presiden. Komisi Yudisial bersifat mandiri dan berwenang mengusulkan pengangkatan hakim agung serta menjaga kehormatan dan perilaku hakim.',
                            'Lembaga negara lain yang penting antara lain Badan Pemeriksa Keuangan atau BPK yang bebas dan mandiri memeriksa pengelolaan dan tanggung jawab keuangan negara, diatur Pasal 23E sampai 23G. Bank Indonesia sebagai bank sentral diatur Pasal 23D. Komisi Pemilihan Umum yang bersifat nasional, tetap, dan mandiri menyelenggarakan pemilihan umum menurut Pasal 22E ayat (5). TNI bertugas mempertahankan, melindungi, dan memelihara keutuhan serta kedaulatan negara, sedangkan Polri bertugas menjaga keamanan dan ketertiban masyarakat, menegakkan hukum, serta melindungi, mengayomi, dan melayani masyarakat, sebagaimana diatur Pasal 30 ayat (3) dan (4).',
                        ],
                    ],
                    [
                        'judul' => 'Hierarki Peraturan Perundang-Undangan',
                        'isi' => [
                            'Peraturan perundang-undangan di Indonesia tersusun bertingkat, dan peraturan yang lebih rendah tidak boleh bertentangan dengan peraturan yang lebih tinggi. Susunannya diatur dalam Undang-Undang Nomor 12 Tahun 2011 tentang Pembentukan Peraturan Perundang-undangan sebagaimana diubah dengan Undang-Undang Nomor 13 Tahun 2022. Urutannya dari yang tertinggi adalah Undang-Undang Dasar Negara Republik Indonesia Tahun 1945, Ketetapan Majelis Permusyawaratan Rakyat, Undang-Undang atau Peraturan Pemerintah Pengganti Undang-Undang, Peraturan Pemerintah, Peraturan Presiden, Peraturan Daerah Provinsi, dan Peraturan Daerah Kabupaten atau Kota.',
                            'Pancasila berkedudukan sebagai sumber dari segala sumber hukum negara, sehingga seluruh peraturan harus berlandaskan nilai-nilai Pancasila. Apabila terjadi pertentangan, peraturan yang lebih tinggi mengesampingkan peraturan yang lebih rendah, asas yang dikenal sebagai lex superior derogat legi inferiori. Pengujian undang-undang terhadap UUD dilakukan Mahkamah Konstitusi, sedangkan pengujian peraturan di bawah undang-undang terhadap undang-undang dilakukan Mahkamah Agung. Perppu ditetapkan presiden dalam hal ihwal kegentingan yang memaksa dan harus mendapat persetujuan DPR pada persidangan berikutnya; apabila ditolak, Perppu itu harus dicabut.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Lembaga negara, dasar hukum, dan tugas utama',
                        'kolom' => [
                            'Lembaga',
                            'Dasar hukum',
                            'Tugas utama',
                        ],
                        'baris' => [
                            [
                                'MPR',
                                'Pasal 2-3 UUD 1945',
                                'Mengubah dan menetapkan UUD, melantik dan memberhentikan presiden dan wakil presiden',
                            ],
                            [
                                'DPR',
                                'Pasal 19-22B UUD 1945',
                                'Fungsi legislasi, anggaran, dan pengawasan',
                            ],
                            [
                                'DPD',
                                'Pasal 22C-22D UUD 1945',
                                'Mengajukan dan membahas RUU terkait daerah, memberi pertimbangan kepada DPR',
                            ],
                            [
                                'Presiden dan Wakil Presiden',
                                'Pasal 4-17 UUD 1945',
                                'Memegang kekuasaan pemerintahan, kepala negara dan kepala pemerintahan',
                            ],
                            [
                                'Mahkamah Agung',
                                'Pasal 24-25 UUD 1945',
                                'Kasasi, menguji peraturan di bawah UU terhadap UU',
                            ],
                            [
                                'Mahkamah Konstitusi',
                                'Pasal 24C UUD 1945',
                                'Menguji UU terhadap UUD, sengketa kewenangan lembaga, perselisihan hasil pemilu',
                            ],
                            [
                                'Komisi Yudisial',
                                'Pasal 24B UUD 1945',
                                'Mengusulkan hakim agung, menjaga kehormatan dan perilaku hakim',
                            ],
                            [
                                'BPK',
                                'Pasal 23E-23G UUD 1945',
                                'Memeriksa pengelolaan dan tanggung jawab keuangan negara',
                            ],
                            [
                                'Bank Indonesia',
                                'Pasal 23D UUD 1945',
                                'Bank sentral yang independen',
                            ],
                            [
                                'KPU',
                                'Pasal 22E ayat (5) UUD 1945',
                                'Menyelenggarakan pemilihan umum',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Hierarki peraturan perundang-undangan',
                        'kolom' => [
                            'Tingkat',
                            'Jenis peraturan',
                            'Dibentuk oleh',
                        ],
                        'baris' => [
                            [
                                '1',
                                'UUD Negara Republik Indonesia Tahun 1945',
                                'MPR',
                            ],
                            [
                                '2',
                                'Ketetapan MPR',
                                'MPR',
                            ],
                            [
                                '3',
                                'Undang-Undang atau Perppu',
                                'DPR bersama presiden; Perppu oleh presiden',
                            ],
                            [
                                '4',
                                'Peraturan Pemerintah',
                                'Presiden',
                            ],
                            [
                                '5',
                                'Peraturan Presiden',
                                'Presiden',
                            ],
                            [
                                '6',
                                'Peraturan Daerah Provinsi',
                                'DPRD provinsi bersama gubernur',
                            ],
                            [
                                '7',
                                'Peraturan Daerah Kabupaten atau Kota',
                                'DPRD kabupaten atau kota bersama bupati atau wali kota',
                            ],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/struktur-lembaga-negara.svg',
                        'alt' => 'Diagram struktur lembaga-lembaga negara Indonesia',
                        'caption' => 'Lembaga-lembaga negara bersifat sederajat dan saling mengawasi dalam sistem checks and balances.',
                    ],
                    [
                        'src' => 'images/materi/hierarki-peraturan.svg',
                        'alt' => 'Diagram hierarki peraturan perundang-undangan Indonesia',
                        'caption' => 'Hierarki peraturan perundang-undangan menurut UU Nomor 12 Tahun 2011 sebagaimana diubah UU Nomor 13 Tahun 2022.',
                    ],
                ],
                'poin_penting' => [
                    'Setelah amandemen, tidak ada lembaga tertinggi; semua lembaga negara sederajat dan saling mengawasi.',
                    'MPR terdiri atas anggota DPR dan DPD; tugasnya mengubah UUD serta melantik dan memberhentikan presiden.',
                    'MK menguji undang-undang terhadap UUD; MA menguji peraturan di bawah undang-undang terhadap undang-undang.',
                    'Hakim konstitusi berjumlah sembilan, diajukan masing-masing tiga oleh MA, DPR, dan presiden.',
                    'Hierarki peraturan tertinggi adalah UUD 1945, lalu TAP MPR, UU atau Perppu, PP, Perpres, dan Perda.',
                ],
                'jebakan' => [
                    'Mengira MPR masih lembaga tertinggi dan memilih presiden; setelah amandemen presiden dipilih langsung rakyat.',
                    'Menukar kewenangan pengujian MK dan MA.',
                    'Mengira DPD ikut menetapkan APBN; fungsi anggaran berada pada DPR.',
                    'Mengira Peraturan Presiden lebih tinggi dari Peraturan Pemerintah; PP berada di atas Perpres.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Lembaga yang berwenang menguji undang-undang terhadap UUD 1945 adalah …',
                        'opsi' => [
                            'Mahkamah Agung',
                            'Mahkamah Konstitusi',
                            'Komisi Yudisial',
                            'DPR',
                            'MPR',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Mahkamah Konstitusi berwenang menguji undang-undang terhadap UUD 1945 menurut Pasal 24C. Mahkamah Agung menguji peraturan di bawah undang-undang terhadap undang-undang.',
                    ],
                    [
                        'soal' => 'Urutan hierarki peraturan perundang-undangan yang benar setelah Undang-Undang adalah …',
                        'opsi' => [
                            'Peraturan Presiden lalu Peraturan Pemerintah',
                            'Peraturan Pemerintah lalu Peraturan Presiden',
                            'Peraturan Daerah lalu Peraturan Pemerintah',
                            'Ketetapan MPR lalu Peraturan Pemerintah',
                            'Peraturan Presiden lalu Ketetapan MPR',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Setelah UU atau Perppu, urutannya adalah Peraturan Pemerintah, kemudian Peraturan Presiden, lalu Peraturan Daerah Provinsi dan Peraturan Daerah Kabupaten atau Kota.',
                    ],
                    [
                        'soal' => 'Anggota Dewan Perwakilan Daerah dipilih dari setiap provinsi dengan jumlah seluruhnya tidak lebih dari …',
                        'opsi' => [
                            'Setengah jumlah anggota DPR',
                            'Sepertiga jumlah anggota DPR',
                            'Sama dengan jumlah anggota DPR',
                            'Dua kali jumlah anggota DPR',
                            'Seperempat jumlah anggota DPR',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Pasal 22C ayat (2) menyatakan jumlah seluruh anggota DPD tidak lebih dari sepertiga jumlah anggota DPR.',
                    ],
                ],
                'tips' => 'Bedakan dua pengujian: undang-undang ke MK, peraturan di bawah undang-undang ke MA. Lalu hafalkan hierarki dari atas: UUD, TAP MPR, UU/Perppu, PP, Perpres, Perda provinsi, Perda kabupaten/kota.',
            ],
            [
                'judul' => 'Demokrasi Pancasila dan Pemilihan Umum',
                'slug' => 'demokrasi-pemilu',
                'isi' => [
                    'Demokrasi berasal dari kata demos yang berarti rakyat dan kratos yang berarti kekuasaan, sehingga demokrasi adalah pemerintahan dari rakyat, oleh rakyat, dan untuk rakyat. Indonesia menganut demokrasi Pancasila, yaitu demokrasi yang berlandaskan nilai-nilai Pancasila, terutama sila keempat tentang kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan perwakilan. Demokrasi Pancasila bukan demokrasi liberal yang menekankan kebebasan individu tanpa batas, dan bukan pula demokrasi terpimpin yang memusatkan kekuasaan pada pemimpin. Ia menyeimbangkan hak dan kewajiban, kebebasan dan tanggung jawab, serta kepentingan individu dan kepentingan bersama.',
                    'Perjalanan demokrasi Indonesia tidak selalu mulus. Pada masa awal kemerdekaan berlaku demokrasi parlementer, lalu pada masa Demokrasi Terpimpin kekuasaan terpusat pada presiden, dan pada masa Orde Baru demokrasi dibatasi demi stabilitas. Reformasi 1998 membuka kembali kran demokrasi: kebebasan pers dan berpendapat dijamin, partai politik bermunculan, presiden dipilih langsung, dan pemilihan umum diselenggarakan secara demokratis. Bab ini membahas prinsip demokrasi Pancasila, pemilihan umum, partai politik, dan peran warga negara dalam demokrasi.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Prinsip Demokrasi Pancasila',
                        'isi' => [
                            'Prinsip utama demokrasi Pancasila antara lain kedaulatan berada di tangan rakyat, pemerintahan berdasarkan persetujuan rakyat, kekuasaan dibatasi undang-undang dasar, pemilihan umum yang bebas dan berkala, perlindungan hak asasi manusia, persamaan di hadapan hukum, serta peradilan yang bebas dan tidak memihak. Ciri khasnya adalah pengambilan keputusan melalui musyawarah untuk mufakat; pemungutan suara dilakukan apabila mufakat tidak tercapai, dan pihak yang kalah pendapat menerima keputusan dengan lapang dada tanpa menimbulkan perpecahan.',
                            'Dalam demokrasi Pancasila, kebebasan berpendapat dijamin tetapi tidak boleh digunakan untuk menyebarkan kebencian, fitnah, atau merongrong dasar negara. Oposisi diakui sebagai bagian wajar dari demokrasi, bukan dianggap musuh negara. Mayoritas tidak boleh menindas minoritas, karena keputusan yang baik harus mempertimbangkan keadilan bagi semua. Nilai-nilai inilah yang membedakan demokrasi Pancasila dari demokrasi liberal yang cenderung individualistis dan dari sistem otoriter yang meniadakan partisipasi rakyat.',
                        ],
                    ],
                    [
                        'judul' => 'Pemilihan Umum',
                        'isi' => [
                            'Pemilihan umum diatur dalam Pasal 22E UUD 1945. Pemilu dilaksanakan secara langsung, umum, bebas, rahasia, jujur, dan adil, yang disingkat luber jurdil. Langsung berarti rakyat memilih sendiri tanpa perantara, umum berarti semua warga yang memenuhi syarat berhak memilih, bebas berarti tanpa paksaan, rahasia berarti pilihan tidak diketahui orang lain, jujur berarti penyelenggara dan peserta berlaku jujur, dan adil berarti perlakuan yang sama bagi semua peserta. Pemilu diselenggarakan setiap lima tahun untuk memilih anggota DPR, DPD, DPRD provinsi, DPRD kabupaten atau kota, serta presiden dan wakil presiden.',
                            'Penyelenggara pemilu terdiri atas Komisi Pemilihan Umum sebagai penyelenggara teknis, Badan Pengawas Pemilihan Umum sebagai pengawas, dan Dewan Kehormatan Penyelenggara Pemilu yang menjaga etika penyelenggara. Ketentuannya diatur dalam Undang-Undang Nomor 7 Tahun 2017 tentang Pemilihan Umum. Warga negara yang berhak memilih adalah yang telah berumur tujuh belas tahun atau sudah pernah kawin. Selain pemilu nasional, terdapat pemilihan kepala daerah untuk memilih gubernur, bupati, dan wali kota secara langsung oleh rakyat daerah setempat. Pemilu pertama Indonesia diselenggarakan pada tahun 1955 dan dikenal sebagai pemilu yang sangat demokratis pada masanya, sedangkan pemilihan presiden langsung pertama kali dilaksanakan pada tahun 2004.',
                        ],
                    ],
                    [
                        'judul' => 'Partai Politik dan Masyarakat Sipil',
                        'isi' => [
                            'Partai politik adalah organisasi yang dibentuk warga negara untuk memperjuangkan kepentingan politik dan merebut kekuasaan pemerintahan secara konstitusional. Dalam sistem presidensial Indonesia, partai politik berperan mengajukan calon presiden dan wakil presiden serta calon anggota legislatif. Partai politik wajib berlandaskan Pancasila dan UUD 1945 serta tidak boleh menganut paham yang bertentangan dengan dasar negara. Keberadaan banyak partai mencerminkan pluralitas masyarakat, tetapi juga menuntut kedewasaan untuk berkoalisi dan mengutamakan kepentingan bangsa.',
                            'Selain partai politik, demokrasi ditopang masyarakat sipil yang kuat: organisasi kemasyarakatan, lembaga swadaya masyarakat, pers yang bebas, dan perguruan tinggi. Pers berfungsi sebagai penyampai informasi, pengawas kekuasaan, dan penyalur aspirasi rakyat, dengan kemerdekaan pers yang dijamin undang-undang. Kelompok kepentingan dan kelompok penekan menyampaikan aspirasi melalui cara-cara konstitusional seperti audiensi, petisi, dan demonstrasi yang tertib. Demonstrasi atau unjuk rasa adalah hak warga negara yang dijamin undang-undang, asalkan dilakukan secara damai, tertib, dan tidak merusak fasilitas umum.',
                        ],
                    ],
                    [
                        'judul' => 'Peran Warga Negara dalam Demokrasi',
                        'isi' => [
                            'Demokrasi hanya berjalan baik apabila warganya berpartisipasi aktif. Wujud partisipasi itu antara lain menggunakan hak pilih dalam pemilu, mengikuti musyawarah warga, menyampaikan kritik dan saran secara santun, mengawasi jalannya pemerintahan, serta menaati hukum dan membayar pajak. Sikap demokratis juga tampak dalam kehidupan sehari-hari: menghargai pendapat yang berbeda, tidak memaksakan kehendak, menerima kekalahan dalam pemilihan ketua kelas atau ketua RT dengan lapang dada, dan mengutamakan musyawarah dalam menyelesaikan masalah.',
                            'Ancaman terhadap demokrasi antara lain politik uang yang membeli suara rakyat, penyebaran hoaks dan ujaran kebencian menjelang pemilu, golput yang melemahkan legitimasi hasil pemilu, serta sikap apatis terhadap urusan publik. Menolak politik uang adalah bentuk nyata pengamalan sila keempat dan kelima, karena suara rakyat tidak boleh diperjualbelikan dan pemimpin yang lahir dari politik uang cenderung korup. Bagi aparatur sipil negara, netralitas dalam pemilu adalah kewajiban: ASN tidak boleh berpihak kepada partai atau calon tertentu dan harus melayani seluruh masyarakat secara adil.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Asas pemilihan umum',
                        'kolom' => [
                            'Asas',
                            'Makna',
                        ],
                        'baris' => [
                            [
                                'Langsung',
                                'Rakyat memilih sendiri tanpa perantara',
                            ],
                            [
                                'Umum',
                                'Semua warga yang memenuhi syarat berhak memilih',
                            ],
                            [
                                'Bebas',
                                'Memilih tanpa paksaan dari pihak mana pun',
                            ],
                            [
                                'Rahasia',
                                'Pilihan pemilih tidak diketahui orang lain',
                            ],
                            [
                                'Jujur',
                                'Penyelenggara, peserta, dan pemilih berlaku jujur',
                            ],
                            [
                                'Adil',
                                'Perlakuan yang sama bagi peserta dan pemilih',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Penyelenggara pemilu',
                        'kolom' => [
                            'Lembaga',
                            'Tugas',
                        ],
                        'baris' => [
                            [
                                'KPU',
                                'Menyelenggarakan tahapan pemilu secara teknis',
                            ],
                            [
                                'Bawaslu',
                                'Mengawasi penyelenggaraan pemilu dan menindak pelanggaran',
                            ],
                            [
                                'DKPP',
                                'Menjaga etika dan kehormatan penyelenggara pemilu',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Demokrasi Pancasila berlandaskan sila keempat: musyawarah untuk mufakat.',
                    'Asas pemilu adalah luber jurdil menurut Pasal 22E UUD 1945.',
                    'Penyelenggara pemilu: KPU, Bawaslu, dan DKPP; diatur UU Nomor 7 Tahun 2017.',
                    'Pemilu pertama tahun 1955; pemilihan presiden langsung pertama tahun 2004.',
                    'ASN wajib netral dalam pemilu dan menolak politik uang.',
                ],
                'jebakan' => [
                    'Mengira demokrasi Pancasila sama dengan demokrasi liberal; demokrasi Pancasila menyeimbangkan hak dan kewajiban.',
                    'Menukar tugas KPU dan Bawaslu.',
                    'Mengira syarat pemilih minimal delapan belas tahun; yang benar tujuh belas tahun atau sudah pernah kawin.',
                    'Mengira demonstrasi dilarang dalam demokrasi; unjuk rasa damai adalah hak yang dijamin undang-undang.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Asas pemilihan umum yang berarti pilihan pemilih tidak diketahui oleh orang lain adalah …',
                        'opsi' => [
                            'Langsung',
                            'Umum',
                            'Bebas',
                            'Rahasia',
                            'Adil',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Asas rahasia menjamin pilihan pemilih tidak diketahui pihak mana pun, sehingga pemilih terhindar dari tekanan.',
                    ],
                    [
                        'soal' => 'Lembaga yang bertugas mengawasi penyelenggaraan pemilihan umum adalah …',
                        'opsi' => [
                            'KPU',
                            'Bawaslu',
                            'DKPP',
                            'Mahkamah Konstitusi',
                            'DPR',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Badan Pengawas Pemilihan Umum mengawasi penyelenggaraan pemilu, sedangkan KPU menyelenggarakan tahapan pemilu dan DKPP menjaga etika penyelenggara.',
                    ],
                    [
                        'soal' => 'Sikap yang paling mencerminkan demokrasi Pancasila dalam rapat warga adalah …',
                        'opsi' => [
                            'Memaksakan pendapat karena merasa paling benar',
                            'Meninggalkan rapat ketika pendapatnya ditolak',
                            'Menghargai pendapat lain dan menerima hasil musyawarah',
                            'Mengajak warga lain memboikot keputusan bersama',
                            'Membayar warga agar mendukung usulnya',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Menghargai pendapat orang lain dan menerima hasil musyawarah adalah pengamalan sila keempat, inti demokrasi Pancasila.',
                    ],
                ],
                'tips' => 'Ingat luber jurdil dan trio penyelenggara KPU-Bawaslu-DKPP. Untuk soal sikap, jawaban benar hampir selalu yang bermusyawarah, menghargai perbedaan, dan menolak politik uang.',
            ],
            [
                'judul' => 'Sejarah Pergerakan Nasional sampai Proklamasi Kemerdekaan',
                'slug' => 'sejarah-pergerakan-proklamasi',
                'isi' => [
                    'Kemerdekaan Indonesia tidak diberikan sebagai hadiah, melainkan diperjuangkan melalui proses panjang yang berubah bentuk dari perlawanan fisik menjadi pergerakan modern yang terorganisasi. Pada abad ke-19, perlawanan terhadap penjajahan Belanda dilakukan secara kedaerahan oleh kerajaan dan tokoh setempat, seperti Perang Diponegoro pada 1825 sampai 1830, Perang Padri, dan Perang Aceh yang berlangsung puluhan tahun. Perlawanan itu heroik tetapi mudah dipatahkan karena tidak bersatu dan kalah persenjataan. Kesadaran bahwa perjuangan harus dilakukan secara bersama dan modern inilah yang melahirkan pergerakan nasional pada awal abad ke-20.',
                    'Bab ini menelusuri perjalanan dari lahirnya Budi Utomo pada 1908, tumbuhnya organisasi-organisasi pergerakan, Sumpah Pemuda 1928, masa pendudukan Jepang, sampai detik-detik proklamasi kemerdekaan 17 Agustus 1945. Tanggal-tanggal dalam bab ini adalah bahan hafalan klasik TWK, tetapi yang lebih penting adalah memahami makna tiap peristiwa: bagaimana kesadaran kebangsaan tumbuh, bagaimana persatuan dibangun, dan bagaimana kemerdekaan akhirnya dinyatakan oleh bangsa Indonesia sendiri.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Kebangkitan Nasional dan Organisasi Awal',
                        'isi' => [
                            'Pergerakan nasional ditandai berdirinya Budi Utomo pada 20 Mei 1908 di Jakarta, yang dipelopori dr. Soetomo dan para mahasiswa sekolah dokter STOVIA, terinspirasi gagasan dr. Wahidin Soedirohoesodo. Budi Utomo bergerak di bidang pendidikan dan kebudayaan untuk memajukan rakyat, dan tanggal berdirinya diperingati sebagai Hari Kebangkitan Nasional. Tidak lama kemudian lahir organisasi yang lebih politis dan massal. Sarekat Dagang Islam yang berdiri pada 1911 dan berubah menjadi Sarekat Islam pada 1912 di bawah pimpinan H. O. S. Tjokroaminoto berhasil menghimpun rakyat jelata dalam jumlah besar.',
                            'Pada tahun yang sama, 1912, berdiri Muhammadiyah yang didirikan K. H. Ahmad Dahlan di Yogyakarta untuk memajukan pendidikan dan memurnikan ajaran Islam, serta Indische Partij yang didirikan tiga serangkai Douwes Dekker, dr. Cipto Mangunkusumo, dan Ki Hajar Dewantara dengan cita-cita kemerdekaan Indonesia. Ki Hajar Dewantara kemudian mendirikan Taman Siswa pada 1922 untuk pendidikan rakyat dan dikenal sebagai Bapak Pendidikan Nasional. Pada 1926 berdiri Nahdlatul Ulama yang didirikan K. H. Hasyim Asy\'ari, dan pada 1927 Soekarno mendirikan Partai Nasional Indonesia yang secara tegas memperjuangkan kemerdekaan. Keragaman organisasi ini menunjukkan perjuangan dilakukan dari banyak pintu: pendidikan, agama, ekonomi, dan politik.',
                        ],
                    ],
                    [
                        'judul' => 'Sumpah Pemuda dan Semangat Persatuan',
                        'isi' => [
                            'Puncak kesadaran persatuan kaum muda tercapai dalam Kongres Pemuda II yang berlangsung pada 27 sampai 28 Oktober 1928 di Batavia. Kongres ini dihadiri organisasi pemuda dari berbagai daerah seperti Jong Java, Jong Sumatranen Bond, Jong Ambon, dan Jong Celebes. Pada penutupan kongres, para pemuda mengikrarkan Sumpah Pemuda: bertumpah darah yang satu tanah Indonesia, berbangsa yang satu bangsa Indonesia, dan menjunjung bahasa persatuan bahasa Indonesia. Dalam kongres yang sama, lagu Indonesia Raya karya Wage Rudolf Supratman diperdengarkan untuk pertama kalinya dengan iringan biola.',
                            'Sumpah Pemuda adalah tonggak penting karena untuk pertama kalinya identitas Indonesia dinyatakan secara tegas melampaui identitas kesukuan dan kedaerahan. Kata Indonesia sendiri sebelumnya dipopulerkan antara lain oleh Ki Hajar Dewantara melalui kantor beritanya di Belanda. Setelah 1928, pergerakan nasional semakin terarah pada satu tujuan, yaitu Indonesia merdeka. Pemerintah kolonial merespons dengan penangkapan dan pembuangan para pemimpin pergerakan, seperti Soekarno yang dibuang ke Ende lalu Bengkulu, dan Hatta serta Sjahrir yang dibuang ke Boven Digoel lalu Banda Neira. Namun semangat kemerdekaan tidak padam.',
                        ],
                    ],
                    [
                        'judul' => 'Masa Pendudukan Jepang',
                        'isi' => [
                            'Pada tahun 1942, Belanda menyerah kepada Jepang dan Indonesia memasuki masa pendudukan Jepang yang berlangsung sekitar tiga setengah tahun. Awalnya Jepang disambut sebagai pembebas, tetapi segera terasa bahwa pendudukan Jepang sangat keras: rakyat dipaksa menyerahkan hasil bumi, menjadi romusha atau pekerja paksa, dan hidup dalam kemiskinan. Di sisi lain, Jepang memberi ruang bagi tokoh Indonesia untuk berorganisasi dan berlatih militer melalui PETA atau Pembela Tanah Air, serta membentuk BPUPKI pada 1945 untuk mempersiapkan kemerdekaan karena posisi Jepang dalam Perang Dunia II semakin terdesak.',
                            'Dalam BPUPKI itulah dasar negara dan rancangan undang-undang dasar dibahas, sebagaimana diuraikan pada bab Pancasila. Setelah BPUPKI menyelesaikan tugasnya, dibentuk PPKI pada 7 Agustus 1945 yang diketuai Soekarno dengan wakil ketua Mohammad Hatta. Jepang menjanjikan kemerdekaan akan diberikan, tetapi para pemuda menuntut kemerdekaan dinyatakan oleh bangsa Indonesia sendiri, bukan hadiah dari Jepang. Ketegangan antara golongan tua yang berhati-hati dan golongan muda yang mendesak inilah yang mewarnai hari-hari menjelang proklamasi.',
                        ],
                    ],
                    [
                        'judul' => 'Proklamasi Kemerdekaan 17 Agustus 1945',
                        'isi' => [
                            'Pada 15 Agustus 1945 Jepang menyerah kepada Sekutu setelah bom atom dijatuhkan di Hiroshima dan Nagasaki. Berita kekalahan Jepang menimbulkan kekosongan kekuasaan. Para pemuda mendesak Soekarno dan Hatta segera memproklamasikan kemerdekaan. Karena perbedaan pendapat tentang waktunya, pada dini hari 16 Agustus 1945 Soekarno dan Hatta dibawa para pemuda ke Rengasdengklok untuk dijauhkan dari pengaruh Jepang dan didesak segera bertindak. Setelah ada jaminan kemerdekaan akan diproklamasikan keesokan harinya, keduanya dibawa kembali ke Jakarta.',
                            'Malam harinya, naskah proklamasi dirumuskan di rumah Laksamana Muda Maeda di Jalan Imam Bonjol, Jakarta. Naskah dikonsepkan Soekarno, Hatta, dan Ahmad Soebardjo, lalu diketik oleh Sayuti Melik. Atas usul Sukarni, naskah ditandatangani oleh Soekarno dan Hatta atas nama bangsa Indonesia. Pada Jumat, 17 Agustus 1945 pukul 10.00 pagi, di halaman rumah Soekarno di Jalan Pegangsaan Timur Nomor 56 Jakarta, proklamasi dibacakan dan bendera merah putih yang dijahit Fatmawati dikibarkan. Keesokan harinya, 18 Agustus 1945, PPKI mengesahkan UUD 1945 dan memilih Soekarno serta Hatta sebagai presiden dan wakil presiden pertama.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Peristiwa penting pergerakan nasional sampai proklamasi',
                        'kolom' => [
                            'Peristiwa',
                            'Tanggal',
                            'Makna',
                        ],
                        'baris' => [
                            [
                                'Berdirinya Budi Utomo',
                                '20 Mei 1908',
                                'Awal kebangkitan nasional; diperingati Hari Kebangkitan Nasional',
                            ],
                            [
                                'Berdirinya Sarekat Islam',
                                '1912',
                                'Organisasi massa pertama yang menghimpun rakyat jelata',
                            ],
                            [
                                'Berdirinya Muhammadiyah',
                                '18 November 1912',
                                'Gerakan pendidikan dan pembaruan Islam oleh K. H. Ahmad Dahlan',
                            ],
                            [
                                'Berdirinya Nahdlatul Ulama',
                                '31 Januari 1926',
                                'Organisasi ulama yang didirikan K. H. Hasyim Asy\'ari',
                            ],
                            [
                                'Berdirinya PNI',
                                '4 Juli 1927',
                                'Partai politik yang tegas memperjuangkan kemerdekaan',
                            ],
                            [
                                'Sumpah Pemuda',
                                '28 Oktober 1928',
                                'Ikrar satu tanah air, satu bangsa, satu bahasa persatuan',
                            ],
                            [
                                'Sidang pertama BPUPKI',
                                '29 Mei-1 Juni 1945',
                                'Perumusan dasar negara Pancasila',
                            ],
                            [
                                'Peristiwa Rengasdengklok',
                                '16 Agustus 1945',
                                'Desakan pemuda agar kemerdekaan segera diproklamasikan',
                            ],
                            [
                                'Proklamasi kemerdekaan',
                                '17 Agustus 1945',
                                'Pernyataan kemerdekaan bangsa Indonesia',
                            ],
                            [
                                'Pengesahan UUD 1945 oleh PPKI',
                                '18 Agustus 1945',
                                'Konstitusi disahkan; Soekarno-Hatta dipilih presiden dan wakil presiden',
                            ],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/garis-waktu-sejarah.svg',
                        'alt' => 'Garis waktu sejarah Indonesia dari kebangkitan nasional sampai reformasi',
                        'caption' => 'Garis waktu peristiwa penting: 1908 Budi Utomo, 1928 Sumpah Pemuda, 1945 proklamasi, 1998 reformasi.',
                    ],
                ],
                'poin_penting' => [
                    '20 Mei 1908 Budi Utomo berdiri; diperingati sebagai Hari Kebangkitan Nasional.',
                    '28 Oktober 1928 Sumpah Pemuda diikrarkan dalam Kongres Pemuda II.',
                    '16 Agustus 1945 peristiwa Rengasdengklok; naskah proklamasi dirumuskan di rumah Laksamana Maeda.',
                    '17 Agustus 1945 proklamasi dibacakan Soekarno di Jalan Pegangsaan Timur Nomor 56 Jakarta.',
                    'Naskah proklamasi diketik Sayuti Melik dan ditandatangani Soekarno-Hatta atas nama bangsa Indonesia.',
                ],
                'jebakan' => [
                    'Menukar pendiri Budi Utomo (dr. Soetomo) dengan penggagasnya (dr. Wahidin Soedirohoesodo).',
                    'Mengira proklamasi adalah hadiah Jepang; kemerdekaan dinyatakan bangsa Indonesia sendiri.',
                    'Menukar tempat perumusan naskah proklamasi (rumah Maeda) dengan tempat pembacaannya (Pegangsaan Timur 56).',
                    'Mengira lagu Indonesia Raya pertama kali diperdengarkan saat proklamasi; lagu itu diperdengarkan pada Kongres Pemuda II tahun 1928.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Organisasi yang berdirinya pada 20 Mei 1908 diperingati sebagai Hari Kebangkitan Nasional adalah …',
                        'opsi' => [
                            'Sarekat Islam',
                            'Budi Utomo',
                            'Muhammadiyah',
                            'Indische Partij',
                            'Partai Nasional Indonesia',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Budi Utomo berdiri 20 Mei 1908 dipelopori dr. Soetomo dan mahasiswa STOVIA, menandai awal pergerakan nasional modern.',
                    ],
                    [
                        'soal' => 'Naskah proklamasi kemerdekaan dirumuskan di rumah …',
                        'opsi' => [
                            'Soekarno di Pegangsaan Timur',
                            'Mohammad Hatta',
                            'Laksamana Muda Maeda',
                            'Ahmad Soebardjo',
                            'Sayuti Melik',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Naskah proklamasi dirumuskan pada malam 16 Agustus 1945 di rumah Laksamana Muda Maeda, diketik Sayuti Melik, lalu dibacakan keesokan harinya di Pegangsaan Timur 56.',
                    ],
                    [
                        'soal' => 'Tokoh yang mengetik naskah proklamasi kemerdekaan adalah …',
                        'opsi' => [
                            'Sukarni',
                            'Sayuti Melik',
                            'Fatmawati',
                            'Ahmad Soebardjo',
                            'Wikana',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Sayuti Melik mengetik naskah proklamasi yang dikonsepkan Soekarno, Hatta, dan Ahmad Soebardjo.',
                    ],
                ],
                'tips' => 'Hafalkan rantai tanggal 1908-1928-1945: Budi Utomo, Sumpah Pemuda, proklamasi. Di antara 16 dan 18 Agustus 1945 ada Rengasdengklok, proklamasi, lalu pengesahan UUD secara berurutan.',
            ],
            [
                'judul' => 'Sejarah Indonesia Pasca-Kemerdekaan sampai Reformasi',
                'slug' => 'sejarah-pasca-kemerdekaan-reformasi',
                'isi' => [
                    'Memproklamasikan kemerdekaan ternyata lebih mudah daripada mempertahankannya. Belanda yang ingin kembali berkuasa melancarkan agresi militer, dan Indonesia harus berjuang sekaligus di medan perang dan meja perundingan. Setelah kedaulatan diakui, bangsa ini masih harus melewati masa demokrasi liberal yang tidak stabil, Demokrasi Terpimpin, Orde Baru yang panjang, sampai akhirnya reformasi 1998 yang membuka era demokrasi seperti sekarang. Memahami alur ini membantu peserta menempatkan setiap peristiwa pada masanya dan tidak tertukar antara satu periode dengan periode lain.',
                    'Bab ini merangkum perjalanan dari perang mempertahankan kemerdekaan, pengakuan kedaulatan, pergantian konstitusi dan sistem pemerintahan, peristiwa Gerakan 30 September 1965, masa Orde Baru, hingga reformasi dan amandemen konstitusi. Peristiwa-peristiwa ini membentuk wajah Indonesia modern: negara kesatuan dengan demokrasi yang terus disempurnakan, dan Pancasila yang tetap menjadi dasar negara melewati semua pergantian zaman.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Mempertahankan Kemerdekaan dan Pengakuan Kedaulatan',
                        'isi' => [
                            'Belanda yang membonceng tentara Sekutu berusaha merebut kembali Indonesia. Perundingan Linggarjati pada 1946 dan Renville pada 1948 tidak menghentikan niat Belanda, yang melancarkan Agresi Militer I pada 21 Juli 1947 dan Agresi Militer II pada 19 Desember 1948. Pada agresi kedua, ibu kota Yogyakarta diduduki dan Soekarno-Hatta ditawan, tetapi Pemerintahan Darurat Republik Indonesia yang dipimpin Sjafruddin Prawiranegara di Sumatera menjaga kelangsungan pemerintahan. Perlawanan gerilya yang dipimpin Panglima Besar Jenderal Soedirman dan Serangan Umum 1 Maret 1949 di Yogyakarta menunjukkan republik masih hidup.',
                            'Tekanan dunia internasional memaksa Belanda berunding dalam Konferensi Meja Bundar di Den Haag pada 1949. Hasilnya, Belanda mengakui kedaulatan Republik Indonesia Serikat pada 27 Desember 1949. Bentuk federal ini tidak bertahan lama karena negara-negara bagian satu per satu bergabung kembali ke republik, dan pada 17 Agustus 1950 Indonesia resmi kembali menjadi negara kesatuan. Tanggal 27 Desember diperingati sebagai hari pengakuan kedaulatan, sedangkan 17 Agustus 1950 adalah kembalinya bentuk NKRI. Keduanya sering tertukar dalam soal.',
                        ],
                    ],
                    [
                        'judul' => 'Demokrasi Liberal, Dekrit, dan Demokrasi Terpimpin',
                        'isi' => [
                            'Pada masa UUDS 1950, Indonesia menganut demokrasi liberal dengan sistem parlementer. Kabinet sering berganti karena tidak stabil, dan Konstituante hasil Pemilu 1955 gagal menyusun undang-undang dasar baru. Pemilu 1955 sendiri adalah pemilu pertama Indonesia yang diikuti banyak partai dan dikenal demokratis. Kebuntuan politik diakhiri Dekrit Presiden 5 Juli 1959 yang membubarkan Konstituante dan memberlakukan kembali UUD 1945. Setelah itu berlaku Demokrasi Terpimpin, di mana kekuasaan terpusat pada presiden dan peran partai politik dibatasi.',
                            'Pada masa ini Indonesia menorehkan prestasi membebaskan Irian Barat dari Belanda melalui perjuangan diplomasi dan militer, yang berujung pada penyerahan wilayah itu pada 1963. Namun ketegangan politik meningkat, terutama antara Angkatan Darat dan Partai Komunis Indonesia. Puncaknya adalah Gerakan 30 September 1965 yang menculik dan membunuh enam jenderal dan seorang perwira Angkatan Darat, yang kemudian dikenal sebagai pahlawan revolusi. Peristiwa ini mengguncang negara dan membuka jalan bagi perubahan kekuasaan.',
                        ],
                    ],
                    [
                        'judul' => 'Orde Baru dan Pembangunan',
                        'isi' => [
                            'Setelah peristiwa 1965, Jenderal Soeharto menerima Surat Perintah Sebelas Maret atau Supersemar pada 11 Maret 1966 untuk mengambil langkah-langkah memulihkan keamanan dan ketertiban. PKI dibubarkan dan dinyatakan sebagai organisasi terlarang. Pada 1967 Soeharto diangkat menjadi pejabat presiden, dan pada 1968 menjadi presiden penuh. Masa pemerintahannya dikenal sebagai Orde Baru, yang menekankan stabilitas politik dan pembangunan ekonomi melalui Rencana Pembangunan Lima Tahun atau Repelita. Indonesia berhasil mencapai swasembada beras pada 1984 dan pertumbuhan ekonomi yang cukup tinggi.',
                            'Namun Orde Baru juga ditandai pembatasan kebebasan berpendapat, dominasi satu golongan dalam politik, serta praktik korupsi, kolusi, dan nepotisme yang meluas. Krisis moneter Asia pada 1997 menghantam perekonomian Indonesia, nilai rupiah anjlok, harga kebutuhan pokok melonjak, dan kepercayaan rakyat terhadap pemerintah runtuh. Mahasiswa dan masyarakat turun ke jalan menuntut reformasi total. Puncaknya, pada 21 Mei 1998 Presiden Soeharto menyatakan berhenti dan digantikan Wakil Presiden B. J. Habibie. Peristiwa ini menandai berakhirnya Orde Baru dan dimulainya era reformasi.',
                        ],
                    ],
                    [
                        'judul' => 'Reformasi dan Demokrasi Modern',
                        'isi' => [
                            'Era reformasi membawa perubahan besar. Kebebasan pers dan berpendapat dibuka, partai politik dapat berdiri dengan mudah, dan pemilu diselenggarakan secara demokratis mulai 1999. UUD 1945 diamandemen empat kali pada 1999 sampai 2002 untuk membatasi kekuasaan presiden, memperkuat DPR, membentuk DPD dan Mahkamah Konstitusi, serta menjamin hak asasi manusia. Sejak 2004 presiden dan wakil presiden dipilih langsung oleh rakyat, dan sejak 2005 kepala daerah juga dipilih langsung melalui pemilihan kepala daerah.',
                            'Reformasi juga melahirkan lembaga-lembaga baru seperti Komisi Pemberantasan Korupsi pada 2003 untuk memberantas korupsi, serta otonomi daerah yang luas agar pembangunan lebih merata. Tantangan yang masih dihadapi antara lain korupsi, ketimpangan, intoleransi, dan penyebaran hoaks. Namun arah perjalanan bangsa jelas: demokrasi yang semakin matang dengan Pancasila sebagai dasar negara yang tidak berubah. Bagi peserta ujian, garis besar periode yang wajib dihafal adalah Orde Lama pada masa Soekarno, Orde Baru pada masa Soeharto, dan reformasi sejak 1998.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Peristiwa penting pasca-kemerdekaan',
                        'kolom' => [
                            'Peristiwa',
                            'Tanggal',
                            'Makna',
                        ],
                        'baris' => [
                            [
                                'Agresi Militer Belanda I',
                                '21 Juli 1947',
                                'Belanda berusaha merebut kembali Indonesia',
                            ],
                            [
                                'Agresi Militer Belanda II',
                                '19 Desember 1948',
                                'Yogyakarta diduduki, Soekarno-Hatta ditawan, PDRI dibentuk',
                            ],
                            [
                                'Serangan Umum 1 Maret',
                                '1 Maret 1949',
                                'Pembuktian republik masih ada di Yogyakarta',
                            ],
                            [
                                'Pengakuan kedaulatan',
                                '27 Desember 1949',
                                'Belanda mengakui kedaulatan Republik Indonesia Serikat',
                            ],
                            [
                                'Kembali ke NKRI',
                                '17 Agustus 1950',
                                'Negara federal bubar, Indonesia kembali negara kesatuan',
                            ],
                            [
                                'Pemilu pertama',
                                '1955',
                                'Pemilu pertama yang demokratis dan multipartai',
                            ],
                            [
                                'Dekrit Presiden',
                                '5 Juli 1959',
                                'Kembali ke UUD 1945, Konstituante dibubarkan',
                            ],
                            [
                                'Gerakan 30 September',
                                '30 September 1965',
                                'Penculikan dan pembunuhan para jenderal Angkatan Darat',
                            ],
                            [
                                'Supersemar',
                                '11 Maret 1966',
                                'Surat perintah pemulihan keamanan kepada Soeharto',
                            ],
                            [
                                'Reformasi',
                                '21 Mei 1998',
                                'Soeharto berhenti, digantikan B. J. Habibie',
                            ],
                            [
                                'Pemilihan presiden langsung pertama',
                                '2004',
                                'Presiden dipilih langsung oleh rakyat',
                            ],
                        ],
                    ],
                ],
                'gambar' => [
                    [
                        'src' => 'images/materi/garis-waktu-sejarah.svg',
                        'alt' => 'Garis waktu sejarah Indonesia dari kebangkitan nasional sampai reformasi',
                        'caption' => 'Dari proklamasi 1945, pengakuan kedaulatan 1949, Dekrit 1959, Orde Baru, sampai reformasi 1998.',
                    ],
                ],
                'poin_penting' => [
                    'Agresi Militer I pada 21 Juli 1947 dan Agresi Militer II pada 19 Desember 1948.',
                    'Pengakuan kedaulatan 27 Desember 1949; kembali ke NKRI 17 Agustus 1950.',
                    'Dekrit Presiden 5 Juli 1959 memberlakukan kembali UUD 1945.',
                    'Supersemar 11 Maret 1966 membuka jalan Orde Baru di bawah Soeharto.',
                    'Reformasi dimulai 21 Mei 1998; presiden dipilih langsung sejak 2004.',
                ],
                'jebakan' => [
                    'Menukar pengakuan kedaulatan (27 Desember 1949) dengan kembalinya NKRI (17 Agustus 1950).',
                    'Mengira PDRI dipimpin Soekarno; PDRI dipimpin Sjafruddin Prawiranegara.',
                    'Menukar Supersemar (11 Maret 1966) dengan Dekrit Presiden (5 Juli 1959).',
                    'Mengira pemilihan presiden langsung dimulai 1999; pemilu 1999 masih memilih anggota legislatif, pilpres langsung pertama 2004.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Pemerintahan Darurat Republik Indonesia yang dibentuk setelah Agresi Militer II dipimpin oleh …',
                        'opsi' => [
                            'Soekarno',
                            'Mohammad Hatta',
                            'Sjafruddin Prawiranegara',
                            'Soedirman',
                            'Sjahrir',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Ketika Soekarno-Hatta ditawan Belanda pada Desember 1948, Sjafruddin Prawiranegara membentuk PDRI di Sumatera untuk menjaga kelangsungan pemerintahan republik.',
                    ],
                    [
                        'soal' => 'Presiden Soeharto menyatakan berhenti dan digantikan B. J. Habibie pada …',
                        'opsi' => [
                            '11 Maret 1966',
                            '17 Agustus 1950',
                            '5 Juli 1959',
                            '21 Mei 1998',
                            '20 Oktober 1999',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Pada 21 Mei 1998 Soeharto berhenti di tengah krisis moneter dan tuntutan reformasi, lalu digantikan Wakil Presiden B. J. Habibie.',
                    ],
                    [
                        'soal' => 'Belanda mengakui kedaulatan Indonesia sebagai hasil Konferensi Meja Bundar pada …',
                        'opsi' => [
                            '17 Agustus 1945',
                            '27 Desember 1949',
                            '17 Agustus 1950',
                            '1 Maret 1949',
                            '19 Desember 1948',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Pengakuan kedaulatan terjadi 27 Desember 1949 kepada Republik Indonesia Serikat. Indonesia kembali menjadi negara kesatuan pada 17 Agustus 1950.',
                    ],
                ],
                'tips' => 'Susun periode dalam kepala: 1945-1949 mempertahankan kemerdekaan, 1950-1959 demokrasi liberal, 1959-1966 Demokrasi Terpimpin, 1966-1998 Orde Baru, 1998-sekarang reformasi. Soal sejarah hampir selalu bisa ditempatkan pada salah satu kotak periode ini.',
            ],
            [
                'judul' => 'Bela Negara: Dasar Hukum, Nilai Dasar, Sishankamrata, dan Ancaman',
                'slug' => 'bela-negara',
                'isi' => [
                    'Bela negara adalah tekad, sikap, dan perilaku warga negara yang dijiwai kecintaan kepada Negara Kesatuan Republik Indonesia berdasarkan Pancasila dan UUD 1945 untuk menjaga kelangsungan hidup bangsa dan negara. Bela negara bukan hanya tugas tentara, dan bukan hanya berarti angkat senjata. Setiap warga negara, termasuk pelajar, petani, guru, dan aparatur sipil negara, memiliki peran bela negara sesuai profesi dan kemampuannya masing-masing. Dalam kisi-kisi TWK, bela negara selalu muncul, baik dalam bentuk dasar hukum, nilai dasar, sistem pertahanan, maupun jenis ancaman yang dihadapi bangsa.',
                    'Bab ini disusun mengikuti subtopik resmi bela negara: dasar hukum bela negara, nilai-nilai dasar bela negara, sistem pertahanan dan keamanan rakyat semesta atau sishankamrata, dan jenis-jenis ancaman terhadap negara. Keempatnya saling berkaitan: dasar hukum memberi landasan kewajiban, nilai dasar memberi jiwa, sishankamrata memberi cara penyelenggaraan, dan pemahaman ancaman memberi arah kesiapsiagaan.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Dasar Hukum Bela Negara',
                        'isi' => [
                            'Landasan konstitusional bela negara terdapat dalam dua pasal UUD 1945. Pasal 27 ayat (3) menyatakan setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara. Pasal 30 ayat (1) menyatakan tiap-tiap warga negara berhak dan wajib ikut serta dalam usaha pertahanan dan keamanan negara. Kedua pasal ini menegaskan bela negara adalah hak sekaligus kewajiban, bukan pilihan yang boleh ditinggalkan. Pasal 30 ayat (2) menambahkan bahwa usaha pertahanan dan keamanan negara dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta oleh TNI dan Polri sebagai kekuatan utama dan rakyat sebagai kekuatan pendukung.',
                            'Pengaturan lebih lanjut terdapat dalam Undang-Undang Nomor 3 Tahun 2002 tentang Pertahanan Negara, yang menegaskan pertahanan negara disusun dengan memperhatikan kondisi geografis Indonesia sebagai negara kepulauan dan diselenggarakan secara semesta. Selain itu terdapat Undang-Undang Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara, yang mengatur antara lain komponen cadangan dan komponen pendukung, termasuk pelatihan dasar kemiliteran secara sukarela bagi warga negara. Perlu dibedakan: komponen utama adalah TNI, komponen cadangan adalah sumber daya nasional yang disiapkan untuk memperkuat komponen utama, dan komponen pendukung adalah sumber daya nasional yang dapat meningkatkan kekuatan dan kemampuan komponen utama dan cadangan.',
                        ],
                    ],
                    [
                        'judul' => 'Nilai-Nilai Dasar Bela Negara',
                        'isi' => [
                            'Nilai dasar bela negara ada lima, dan kelimanya wajib dihafalkan karena sangat sering diujikan. Pertama, cinta tanah air, yaitu rasa bangga, setia, dan peduli terhadap tanah air, misalnya menjaga lingkungan, menggunakan produk dalam negeri, dan tidak merusak fasilitas umum. Kedua, kesadaran berbangsa dan bernegara, yaitu memahami dan menerima keberagaman bangsa serta menempatkan kepentingan bangsa di atas kepentingan pribadi dan golongan. Ketiga, yakin pada Pancasila sebagai ideologi negara, yaitu meyakini Pancasila sebagai dasar dan pedoman hidup berbangsa serta mengamalkannya dalam perilaku sehari-hari.',
                            'Keempat, rela berkorban untuk bangsa dan negara, yaitu kesediaan mengorbankan waktu, tenaga, pikiran, bahkan jiwa raga demi kepentingan bangsa, misalnya menjadi relawan bencana atau donor darah. Kelima, memiliki kemampuan awal bela negara, yaitu kesiapan fisik dan mental serta pengetahuan dan keterampilan dasar untuk membela negara, misalnya disiplin, taat hukum, dan mampu menjaga keamanan lingkungan. Kelima nilai ini saling melengkapi: cinta tanah air adalah rasa, kesadaran berbangsa adalah pemahaman, yakin Pancasila adalah keyakinan, rela berkorban adalah kesediaan, dan kemampuan awal adalah kesiapan. Soal biasanya berbentuk cerita perilaku lalu menanyakan nilai bela negara yang paling tercermin.',
                        ],
                    ],
                    [
                        'judul' => 'Sishankamrata: Sistem Pertahanan dan Keamanan Rakyat Semesta',
                        'isi' => [
                            'Sishankamrata adalah sistem pertahanan dan keamanan yang melibatkan seluruh warga negara, wilayah, dan sumber daya nasional lainnya, yang dipersiapkan secara dini oleh pemerintah dan diselenggarakan secara total, terpadu, terarah, dan berlanjut untuk menegakkan kedaulatan negara, keutuhan wilayah, dan keselamatan segenap bangsa dari segala ancaman. Kata semesta menunjukkan pelibatan seluruh komponen bangsa, bukan hanya TNI dan Polri. Sistem ini lahir dari pengalaman perang kemerdekaan, ketika rakyat bersama tentara berjuang secara gerilya melawan penjajah yang jauh lebih kuat persenjataannya.',
                            'Dalam sishankamrata, TNI adalah komponen utama pertahanan, Polri adalah kekuatan utama keamanan dan ketertiban masyarakat, sedangkan rakyat adalah kekuatan pendukung. Pasal 30 ayat (3) menegaskan TNI bertugas mempertahankan, melindungi, dan memelihara keutuhan dan kedaulatan negara. Pasal 30 ayat (4) menegaskan Polri bertugas menjaga keamanan dan ketertiban masyarakat, menegakkan hukum, serta melindungi, mengayomi, dan melayani masyarakat. Wujud pelibatan rakyat antara lain melalui komponen cadangan, perlindungan masyarakat, keamanan lingkungan, serta kesiapsiagaan menghadapi bencana. Dengan sistem ini, siapa pun yang menyerang Indonesia akan berhadapan bukan hanya dengan tentara, melainkan dengan seluruh rakyat.',
                        ],
                    ],
                    [
                        'judul' => 'Jenis-Jenis Ancaman terhadap Negara',
                        'isi' => [
                            'Ancaman terhadap negara dibedakan menjadi ancaman militer, ancaman nonmiliter, dan ancaman hibrida. Ancaman militer adalah ancaman yang menggunakan kekuatan bersenjata, misalnya agresi negara lain, pelanggaran wilayah oleh kekuatan asing, pemberontakan bersenjata, dan terorisme bersenjata. Ancaman nonmiliter adalah ancaman yang tidak menggunakan senjata tetapi membahayakan kedaulatan, keutuhan wilayah, dan keselamatan bangsa, misalnya penyebaran ideologi yang bertentangan dengan Pancasila, separatisme politik, korupsi, penyalahgunaan narkoba, wabah penyakit, bencana alam, krisis ekonomi, dan serangan siber terhadap infrastruktur penting.',
                            'Ancaman hibrida adalah gabungan ancaman militer dan nonmiliter yang dilakukan secara bersamaan dan terpadu, misalnya perang informasi disertai tekanan ekonomi dan infiltrasi. Di era digital, ancaman nonmiliter terasa sangat nyata dalam kehidupan sehari-hari: hoaks yang memecah persatuan, ujaran kebencian berlatar SARA, radikalisme yang menyebar melalui media sosial, serta pencurian data pribadi. Karena itu bela negara masa kini juga berarti bijak bermedia sosial, menolak paham radikal, menjaga kerukunan, dan melaporkan kegiatan yang mencurigakan kepada aparat. Ancaman juga dapat berasal dari dalam negeri maupun luar negeri, dan keduanya harus diwaspadai secara seimbang.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Lima nilai dasar bela negara',
                        'kolom' => [
                            'Nilai dasar',
                            'Wujud perilaku',
                        ],
                        'baris' => [
                            [
                                'Cinta tanah air',
                                'Bangga menjadi bangsa Indonesia, menjaga lingkungan, memakai produk dalam negeri',
                            ],
                            [
                                'Kesadaran berbangsa dan bernegara',
                                'Mengutamakan kepentingan bangsa, menghargai keberagaman',
                            ],
                            [
                                'Yakin pada Pancasila sebagai ideologi negara',
                                'Mengamalkan nilai Pancasila dalam kehidupan sehari-hari',
                            ],
                            [
                                'Rela berkorban untuk bangsa dan negara',
                                'Menjadi relawan, donor darah, mengutamakan tugas negara',
                            ],
                            [
                                'Memiliki kemampuan awal bela negara',
                                'Disiplin, taat hukum, siap menjaga keamanan lingkungan',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Jenis ancaman terhadap negara',
                        'kolom' => [
                            'Jenis ancaman',
                            'Contoh',
                        ],
                        'baris' => [
                            [
                                'Militer',
                                'Agresi negara lain, pemberontakan bersenjata, pelanggaran wilayah',
                            ],
                            [
                                'Nonmiliter',
                                'Radikalisme, korupsi, narkoba, wabah, bencana, serangan siber, hoaks',
                            ],
                            [
                                'Hibrida',
                                'Gabungan tekanan militer, ekonomi, dan perang informasi secara terpadu',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Dasar hukum bela negara: Pasal 27 ayat (3) dan Pasal 30 UUD 1945, UU Nomor 3 Tahun 2002, UU Nomor 23 Tahun 2019.',
                    'Lima nilai dasar: cinta tanah air, kesadaran berbangsa dan bernegara, yakin Pancasila, rela berkorban, kemampuan awal bela negara.',
                    'Sishankamrata melibatkan seluruh warga, wilayah, dan sumber daya nasional; TNI dan Polri kekuatan utama, rakyat kekuatan pendukung.',
                    'Ancaman dibedakan menjadi militer, nonmiliter, dan hibrida.',
                    'Bela negara adalah hak sekaligus kewajiban setiap warga negara, sesuai profesi masing-masing.',
                ],
                'jebakan' => [
                    'Mengira bela negara hanya tugas TNI; rakyat adalah kekuatan pendukung dalam sishankamrata.',
                    'Menukar tugas TNI (pertahanan dan kedaulatan) dengan tugas Polri (keamanan dan ketertiban masyarakat).',
                    'Mengira hoaks dan radikalisme bukan ancaman negara; keduanya ancaman nonmiliter.',
                    'Menyebut komponen cadangan sebagai komponen utama; komponen utama adalah TNI.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Dasar hukum kewajiban warga negara ikut serta dalam usaha pertahanan dan keamanan negara terdapat dalam UUD 1945 Pasal …',
                        'opsi' => [
                            '27 ayat (1)',
                            '28 ayat (1)',
                            '30 ayat (1)',
                            '31 ayat (1)',
                            '33 ayat (1)',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Pasal 30 ayat (1) menyatakan tiap-tiap warga negara berhak dan wajib ikut serta dalam usaha pertahanan dan keamanan negara. Pasal 27 ayat (3) mengatur hak dan kewajiban ikut serta dalam upaya pembelaan negara.',
                    ],
                    [
                        'soal' => 'Seorang warga secara sukarela menjadi relawan dan menyumbangkan tenaganya untuk membantu korban bencana di daerah lain. Perilaku tersebut paling mencerminkan nilai dasar bela negara …',
                        'opsi' => [
                            'Cinta tanah air',
                            'Kesadaran berbangsa dan bernegara',
                            'Yakin pada Pancasila',
                            'Rela berkorban untuk bangsa dan negara',
                            'Kemampuan awal bela negara',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Kesediaan mengorbankan waktu dan tenaga demi kepentingan bangsa dan sesama anak bangsa adalah wujud nilai rela berkorban untuk bangsa dan negara.',
                    ],
                    [
                        'soal' => 'Penyebaran hoaks dan paham radikal melalui media sosial yang memecah persatuan termasuk jenis ancaman …',
                        'opsi' => [
                            'Militer',
                            'Nonmiliter',
                            'Hibrida bersenjata',
                            'Agresi terbuka',
                            'Pemberontakan bersenjata',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Hoaks dan radikalisme tidak menggunakan kekuatan bersenjata tetapi membahayakan persatuan dan keselamatan bangsa, sehingga termasuk ancaman nonmiliter.',
                    ],
                ],
                'tips' => 'Hafalkan lima nilai dasar dengan urutan cinta, sadar, yakin, rela, mampu. Untuk soal ancaman, tanyakan pada diri sendiri: memakai senjata atau tidak? Jika tidak, jawabannya nonmiliter.',
            ],
            [
                'judul' => 'Nasionalisme: Konsep, Sejarah, dan Implementasi Rasa Kebangsaan',
                'slug' => 'nasionalisme',
                'isi' => [
                    'Nasionalisme adalah paham atau kesadaran keanggotaan dalam suatu bangsa yang secara potensial atau aktual bersama-sama mencapai, mempertahankan, dan mengabadikan identitas, integritas, kemakmuran, dan kekuatan bangsa itu. Dalam bahasa yang lebih sederhana, nasionalisme adalah rasa cinta dan kesetiaan kepada bangsa dan negara sendiri, yang mendorong seseorang mengutamakan kepentingan bangsa di atas kepentingan pribadi dan golongan. Nasionalisme berbeda dari chauvinisme, yaitu rasa kebangsaan yang berlebihan sampai merendahkan dan memusuhi bangsa lain. Nasionalisme Indonesia bersifat terbuka dan humanis: mencintai bangsa sendiri tanpa membenci bangsa lain, sejalan dengan sila kedua dan ketiga Pancasila.',
                    'Dalam kisi-kisi TWK, nasionalisme diuji melalui konsep, sejarah pertumbuhan rasa kebangsaan, dan implementasinya dalam kehidupan sehari-hari. Soal-soalnya sering berbentuk cerita perilaku, misalnya sikap terhadap produk dalam negeri, bahasa Indonesia, bendera, dan budaya bangsa, lalu peserta diminta menentukan sikap yang paling mencerminkan nasionalisme. Bab ini membahas ketiganya secara berurutan agar peserta tidak hanya hafal definisi, tetapi juga mampu mengenali wujud nasionalisme dan membedakannya dari sikap yang justru merusak kebangsaan.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Konsep Nasionalisme dan Rasa Kebangsaan',
                        'isi' => [
                            'Rasa kebangsaan adalah kesadaran dan semangat cinta tanah air yang tumbuh dari kesamaan sejarah, budaya, bahasa, dan cita-cita bersama. Nasionalisme adalah perwujudan rasa kebangsaan itu dalam sikap dan tindakan nyata untuk kepentingan bangsa. Unsur-unsur yang membentuk bangsa antara lain adanya keinginan untuk bersatu, kesamaan nasib dan sejarah, kesamaan budaya dan bahasa, serta cita-cita bersama. Bangsa Indonesia terbentuk bukan karena kesamaan suku atau agama, melainkan karena kesamaan nasib dijajah dan tekad bersama untuk merdeka dan hidup dalam satu negara kesatuan.',
                            'Perlu dibedakan beberapa istilah yang mirip. Patriotisme adalah semangat rela berkorban membela tanah air. Nasionalisme adalah kesadaran dan kesetiaan kepada bangsa yang mendorong pembangunan dan persatuan. Chauvinisme adalah nasionalisme sempit yang menganggap bangsa sendiri paling unggul dan merendahkan bangsa lain; sikap ini bertentangan dengan Pancasila. Etnosentrisme dan primordialisme adalah kesetiaan sempit pada suku atau kelompok sendiri yang justru menghambat nasionalisme. Dengan demikian, nasionalisme Indonesia menempatkan persatuan bangsa di atas kesetiaan golongan, tetapi tetap menghormati bangsa lain sebagai sesama manusia.',
                        ],
                    ],
                    [
                        'judul' => 'Sejarah Pertumbuhan Nasionalisme Indonesia',
                        'isi' => [
                            'Benih nasionalisme Indonesia tumbuh ketika rakyat menyadari bahwa penderitaan akibat penjajahan adalah penderitaan bersama. Kebijakan Politik Etis pada awal abad ke-20 membuka kesempatan pendidikan bagi sebagian pribumi, dan dari kalangan terpelajar inilah lahir kesadaran kebangsaan. Berdirinya Budi Utomo pada 20 Mei 1908 menandai awal pergerakan nasional modern. Selanjutnya Sarekat Islam menghimpun rakyat jelata, Indische Partij menyuarakan kemerdekaan, dan berbagai organisasi daerah bermunculan dengan semangat memajukan bangsanya masing-masing.',
                            'Puncak pertumbuhan nasionalisme tahap awal adalah Sumpah Pemuda pada 28 Oktober 1928, ketika pemuda dari berbagai suku mengikrarkan satu tanah air, satu bangsa, dan satu bahasa persatuan. Sejak itu identitas Indonesia mengalahkan identitas kedaerahan. Nasionalisme semakin mengkristal pada masa pendudukan Jepang dan mencapai puncaknya pada proklamasi kemerdekaan 17 Agustus 1945. Setelah merdeka, nasionalisme diuji dalam mempertahankan kedaulatan melawan agresi Belanda, menjaga keutuhan NKRI dari pemberontakan dan separatisme, serta membangun bangsa yang adil dan makmur. Sejarah ini menunjukkan nasionalisme Indonesia lahir dari perjuangan bersama, bukan dari kesamaan darah semata.',
                        ],
                    ],
                    [
                        'judul' => 'Implementasi Rasa Kebangsaan dalam Kehidupan Sehari-Hari',
                        'isi' => [
                            'Implementasi nasionalisme masa kini tidak lagi berupa angkat senjata, melainkan sikap dan perilaku sehari-hari. Contohnya bangga menggunakan bahasa Indonesia yang baik dan benar, mencintai dan melestarikan budaya bangsa, menggunakan produk dalam negeri, menjaga nama baik bangsa di mana pun berada, serta menghormati bendera dan lagu kebangsaan. Dalam upacara bendera, sikap hormat dan khidmat adalah wujud sederhana rasa kebangsaan. Di dunia maya, nasionalisme tampak dari sikap tidak menyebarkan hoaks yang memecah bangsa dan tidak ikut menghina bangsa sendiri demi kepentingan asing.',
                            'Bagi pelajar dan mahasiswa, nasionalisme diwujudkan dengan belajar sungguh-sungguh, berprestasi, dan kelak mengabdi untuk kemajuan bangsa. Bagi aparatur sipil negara, nasionalisme berarti melayani masyarakat dengan jujur, menolak korupsi dan gratifikasi, serta mengutamakan kepentingan negara di atas kepentingan pribadi dan golongan. Bagi seluruh warga, nasionalisme berarti menaati hukum, membayar pajak, menjaga kerukunan, dan ikut serta dalam pembangunan. Soal TWK biasanya menanyakan sikap yang paling mencerminkan nasionalisme di antara pilihan yang sebagian tampak patriotik tetapi sebenarnya chauvinistis atau justru merugikan bangsa, misalnya menolak semua produk asing secara membabi buta atau menghina bangsa lain.',
                        ],
                    ],
                    [
                        'judul' => 'Tantangan Nasionalisme di Era Globalisasi',
                        'isi' => [
                            'Globalisasi membawa tantangan baru bagi rasa kebangsaan. Budaya asing masuk dengan mudah melalui media sosial, gaya hidup konsumtif menggeser kesederhanaan, dan sebagian generasi muda lebih bangga pada budaya luar daripada budayanya sendiri. Di sisi lain, globalisasi juga memberi peluang memperkenalkan budaya Indonesia ke dunia dan meningkatkan daya saing bangsa. Sikap yang tepat adalah terbuka dan selektif: menyerap hal positif dari luar, menolak hal yang bertentangan dengan nilai Pancasila, dan tetap berakar pada kepribadian bangsa.',
                            'Ancaman lain terhadap nasionalisme adalah paham radikal yang menolak NKRI dan Pancasila, separatisme, serta korupsi yang menggerogoti kepercayaan rakyat kepada negara. Menghadapinya memerlukan pendidikan kebangsaan yang kuat, keteladanan pemimpin, pemerataan pembangunan, dan penegakan hukum yang adil. Nasionalisme yang sehat pada akhirnya diukur bukan dari kerasnya slogan, melainkan dari kesediaan berbuat nyata untuk bangsa: bekerja jujur, melayani dengan baik, menjaga persatuan, dan rela berkorban demi kepentingan bersama.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Istilah seputar kebangsaan',
                        'kolom' => [
                            'Istilah',
                            'Makna',
                        ],
                        'baris' => [
                            [
                                'Nasionalisme',
                                'Kesadaran dan kesetiaan kepada bangsa, mengutamakan kepentingan bangsa',
                            ],
                            [
                                'Patriotisme',
                                'Semangat rela berkorban membela tanah air',
                            ],
                            [
                                'Chauvinisme',
                                'Rasa kebangsaan berlebihan yang merendahkan bangsa lain',
                            ],
                            [
                                'Primordialisme',
                                'Kesetiaan sempit pada suku, agama, atau daerah asal',
                            ],
                            [
                                'Etnosentrisme',
                                'Anggapan budaya kelompok sendiri paling unggul',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Tonggak sejarah nasionalisme Indonesia',
                        'kolom' => [
                            'Peristiwa',
                            'Tanggal',
                            'Makna kebangsaan',
                        ],
                        'baris' => [
                            [
                                'Budi Utomo',
                                '20 Mei 1908',
                                'Awal pergerakan nasional modern',
                            ],
                            [
                                'Sumpah Pemuda',
                                '28 Oktober 1928',
                                'Satu tanah air, satu bangsa, satu bahasa persatuan',
                            ],
                            [
                                'Proklamasi kemerdekaan',
                                '17 Agustus 1945',
                                'Puncak perjuangan mewujudkan negara bangsa',
                            ],
                            [
                                'Kembali ke NKRI',
                                '17 Agustus 1950',
                                'Penegasan negara kesatuan sebagai wadah bangsa',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Nasionalisme adalah cinta dan kesetiaan kepada bangsa yang mengutamakan kepentingan bangsa di atas golongan.',
                    'Nasionalisme Indonesia bersifat terbuka dan humanis, berbeda dari chauvinisme yang merendahkan bangsa lain.',
                    'Tonggak sejarahnya: Budi Utomo 1908, Sumpah Pemuda 1928, proklamasi 1945.',
                    'Implementasinya: bangga berbahasa Indonesia, memakai produk dalam negeri, melestarikan budaya, melayani dengan jujur.',
                    'Korupsi, radikalisme, dan separatisme adalah pengingkaran nasionalisme.',
                ],
                'jebakan' => [
                    'Mengira menghina bangsa lain adalah nasionalisme; itu chauvinisme.',
                    'Mengira nasionalisme berarti menolak semua hal dari luar negeri; nasionalisme Indonesia terbuka dan selektif.',
                    'Menukar nasionalisme dengan primordialisme; kesetiaan sempit pada suku justru menghambat persatuan bangsa.',
                    'Mengira nasionalisme hanya urusan upacara; wujud utamanya adalah perilaku jujur dan mengutamakan kepentingan bangsa.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Sikap yang paling mencerminkan nasionalisme adalah …',
                        'opsi' => [
                            'Menghina budaya bangsa lain di media sosial',
                            'Bangga menggunakan bahasa Indonesia dan produk dalam negeri',
                            'Menolak berteman dengan warga negara asing',
                            'Mengutamakan kepentingan suku sendiri dalam pelayanan publik',
                            'Merasa bangsa sendiri paling unggul dari segala bangsa',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Kebanggaan pada bahasa dan produk bangsa sendiri adalah implementasi rasa kebangsaan yang sehat, tanpa merendahkan bangsa lain.',
                    ],
                    [
                        'soal' => 'Rasa kebangsaan yang berlebihan sehingga merendahkan dan memusuhi bangsa lain disebut …',
                        'opsi' => [
                            'Patriotisme',
                            'Nasionalisme',
                            'Chauvinisme',
                            'Pluralisme',
                            'Humanisme',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Chauvinisme adalah nasionalisme sempit dan berlebihan yang bertentangan dengan nilai kemanusiaan dalam Pancasila.',
                    ],
                    [
                        'soal' => 'Peristiwa yang menandai menyatunya identitas kesukuan menjadi identitas bangsa Indonesia adalah …',
                        'opsi' => [
                            'Berdirinya Budi Utomo',
                            'Sumpah Pemuda 28 Oktober 1928',
                            'Dekrit Presiden 5 Juli 1959',
                            'Supersemar 11 Maret 1966',
                            'Reformasi 21 Mei 1998',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Dalam Sumpah Pemuda, pemuda dari berbagai suku mengikrarkan satu tanah air, satu bangsa, dan satu bahasa persatuan, sehingga identitas Indonesia mengalahkan identitas kedaerahan.',
                    ],
                ],
                'tips' => 'Untuk soal nasionalisme, pilih sikap yang mencintai bangsa sendiri tanpa merendahkan bangsa lain dan tanpa mengutamakan golongan. Pilihan yang menghina bangsa lain atau membela suku sendiri adalah jebakan chauvinisme dan primordialisme.',
            ],
            [
                'judul' => 'Integritas: Kejujuran, Antikorupsi, dan Etika Publik',
                'slug' => 'integritas',
                'isi' => [
                    'Integritas adalah kesatuan antara pikiran, perkataan, dan perbuatan yang dilandasi kejujuran dan nilai moral yang kokoh, sehingga seseorang tetap berbuat benar meskipun tidak ada yang mengawasi. Bagi aparatur sipil negara, integritas bukan sekadar sifat baik, melainkan syarat mutlak kepercayaan publik. Negara yang pejabatnya tidak berintegritas akan dirugikan oleh korupsi, pelayanan publik yang buruk, dan hilangnya kepercayaan rakyat. Karena itu integritas menjadi salah satu materi TWK yang diujikan, biasanya dalam bentuk cerita dilema di tempat kerja dan peserta diminta memilih tindakan yang paling berintegritas.',
                    'Bab ini membahas subtopik integritas secara lengkap: kejujuran sebagai fondasi, nilai-nilai antikorupsi, konflik kepentingan, gratifikasi, dan etika publik. Kelimanya saling berkaitan dalam praktik. Pegawai yang jujur akan menolak gratifikasi, menghindari konflik kepentingan, dan menjaga etika publik. Sebaliknya, pelanggaran kecil yang dibiarkan, seperti menerima hadiah dari pihak yang dilayani, dapat menjadi pintu masuk korupsi yang lebih besar.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Kejujuran sebagai Fondasi Integritas',
                        'isi' => [
                            'Kejujuran berarti berkata dan bertindak sesuai kenyataan, tidak berbohong, tidak memanipulasi data, dan tidak mengambil yang bukan haknya. Dalam pekerjaan, kejujuran tampak dari laporan yang sesuai fakta, penggunaan anggaran sesuai peruntukan, pengakuan atas kesalahan, dan keberanian menyampaikan kebenaran meskipun tidak menyenangkan atasan. Orang yang jujur mungkin menghadapi kesulitan sesaat, tetapi memperoleh kepercayaan jangka panjang. Sebaliknya, ketidakjujuran kecil seperti memalsukan tanda tangan kehadiran atau menggelembungkan nota belanja adalah bibit korupsi.',
                            'Integritas menuntut konsistensi: nilai yang diucapkan sama dengan yang dilakukan, di depan publik maupun saat sendiri. Ujian integritas yang sesungguhnya justru terjadi ketika tidak ada pengawasan dan ada kesempatan berbuat curang tanpa ketahuan. Karena itu integritas tidak dapat digantikan oleh pengawasan semata. Sistem pengawasan yang baik tetap diperlukan, tetapi benteng pertama adalah karakter pribadi. Dalam soal TWK, pilihan jawaban yang berintegritas hampir selalu yang berani jujur dan menanggung risiko, bukan yang mencari aman dengan ikut-ikutan berbuat salah.',
                        ],
                    ],
                    [
                        'judul' => 'Nilai-Nilai Antikorupsi',
                        'isi' => [
                            'Korupsi adalah penyalahgunaan kekuasaan atau jabatan untuk keuntungan pribadi atau kelompok, yang merugikan keuangan negara dan masyarakat. Bentuknya antara lain suap, penggelapan, pemerasan, gratifikasi, dan penyalahgunaan wewenang. Untuk mencegahnya, ditanamkan nilai-nilai antikorupsi yang dikenal ada sembilan, yaitu jujur, peduli, mandiri, disiplin, tanggung jawab, kerja keras, sederhana, berani, dan adil. Kesembilan nilai ini saling menopang: kejujuran dan keberanian membuat seseorang menolak suap, kesederhanaan membuat seseorang tidak tergoda hidup melebihi penghasilan, dan keadilan membuat seseorang tidak membeda-bedakan dalam pelayanan.',
                            'Pemberantasan korupsi di Indonesia dilakukan antara lain oleh Komisi Pemberantasan Korupsi yang dibentuk berdasarkan Undang-Undang Nomor 30 Tahun 2002, serta kepolisian dan kejaksaan. Namun pencegahan jauh lebih penting daripada penindakan. Pencegahan dilakukan melalui pendidikan antikorupsi, transparansi anggaran, pelayanan publik yang terbuka, serta kewajiban melaporkan harta kekayaan penyelenggara negara. Bagi calon aparatur negara, memahami nilai antikorupsi bukan hanya untuk menjawab soal, tetapi untuk bekal menjaga diri sepanjang karier. Tawaran keuntungan yang tidak wajar hampir selalu merupakan awal dari jerat hukum.',
                        ],
                    ],
                    [
                        'judul' => 'Konflik Kepentingan',
                        'isi' => [
                            'Konflik kepentingan adalah situasi ketika kepentingan pribadi, keluarga, atau kelompok seorang pejabat atau pegawai berpotensi memengaruhi objektivitas dan profesionalitasnya dalam menjalankan tugas. Contohnya pejabat yang ikut memutuskan pemenang tender yang diikuti perusahaan milik keluarganya, pegawai yang menilai kinerja kerabatnya sendiri, atau pemeriksa yang memeriksa instansi tempat ia memiliki kepentingan bisnis. Meskipun keputusan akhirnya mungkin benar, adanya konflik kepentingan sudah merusak kepercayaan publik karena prosesnya tidak lagi tampak objektif.',
                            'Cara menangani konflik kepentingan adalah menghindari, mengungkapkan, dan menarik diri. Pegawai yang menyadari adanya konflik kepentingan wajib melaporkannya kepada atasan dan tidak ikut serta dalam pengambilan keputusan terkait. Ia juga tidak boleh menggunakan jabatan, informasi, atau fasilitas negara untuk kepentingan pribadi dan keluarganya. Dalam soal TWK, tindakan yang benar menghadapi konflik kepentingan hampir selalu berupa melaporkan dan mengundurkan diri dari proses pengambilan keputusan, bukan tetap ikut dengan alasan akan bersikap objektif. Objektivitas yang hanya diklaim tanpa penghindaran konflik tidak cukup menjaga integritas.',
                        ],
                    ],
                    [
                        'judul' => 'Gratifikasi dan Etika Publik',
                        'isi' => [
                            'Gratifikasi adalah pemberian dalam arti luas, meliputi uang, barang, diskon, komisi, pinjaman tanpa bunga, tiket perjalanan, fasilitas penginapan, dan fasilitas lainnya, yang diterima pegawai negeri atau penyelenggara negara. Gratifikasi yang berhubungan dengan jabatan dan berlawanan dengan kewajiban atau tugasnya dianggap suap, sebagaimana diatur dalam Undang-Undang Nomor 20 Tahun 2001 tentang Pemberantasan Tindak Pidana Korupsi. Pegawai yang menerima gratifikasi yang patut diduga berhubungan dengan jabatannya wajib melaporkannya kepada Komisi Pemberantasan Korupsi paling lambat tiga puluh hari kerja sejak diterima. Gratifikasi yang tidak berhubungan dengan jabatan, misalnya hadiah perkawinan dari keluarga, pada dasarnya bukan gratifikasi terlarang, tetapi tetap harus dijaga agar tidak menimbulkan konflik kepentingan.',
                            'Etika publik adalah standar perilaku yang wajib dijaga penyelenggara negara dalam melayani masyarakat, antara lain bersikap jujur, adil, tidak diskriminatif, menjaga kerahasiaan informasi yang dilindungi undang-undang, menggunakan aset negara hanya untuk kepentingan dinas, serta memberikan pelayanan yang cepat, tepat, dan ramah tanpa meminta imbalan. Aparatur sipil negara juga terikat kode etik dan kode perilaku, serta wajib netral dari pengaruh partai politik. Pelanggaran etika publik, seperti meminta uang pelicin untuk mempercepat layanan, adalah bentuk korupsi kecil yang merusak kepercayaan masyarakat. Prinsip sederhananya: layanan publik adalah hak masyarakat yang sudah dibiayai pajak, bukan barang dagangan pegawai.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Sembilan nilai antikorupsi',
                        'kolom' => [
                            'Nilai',
                            'Makna singkat',
                        ],
                        'baris' => [
                            [
                                'Jujur',
                                'Berkata dan bertindak sesuai kenyataan',
                            ],
                            [
                                'Peduli',
                                'Peka terhadap kepentingan masyarakat dan lingkungan',
                            ],
                            [
                                'Mandiri',
                                'Tidak bergantung dan tidak memanfaatkan orang lain secara tidak wajar',
                            ],
                            [
                                'Disiplin',
                                'Taat aturan dan tepat waktu',
                            ],
                            [
                                'Tanggung jawab',
                                'Berani menanggung akibat perbuatan dan tugas',
                            ],
                            [
                                'Kerja keras',
                                'Bersungguh-sungguh mencapai hasil yang halal',
                            ],
                            [
                                'Sederhana',
                                'Hidup sesuai kemampuan, tidak boros dan bermewah-mewahan',
                            ],
                            [
                                'Berani',
                                'Berani menolak dan melaporkan perbuatan korup',
                            ],
                            [
                                'Adil',
                                'Tidak membeda-bedakan dalam pelayanan dan keputusan',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Gratifikasi dan konflik kepentingan',
                        'kolom' => [
                            'Konsep',
                            'Penanganan yang benar',
                        ],
                        'baris' => [
                            [
                                'Gratifikasi terkait jabatan',
                                'Tolak, atau laporkan kepada KPK paling lambat 30 hari kerja',
                            ],
                            [
                                'Konflik kepentingan',
                                'Ungkapkan kepada atasan dan tarik diri dari pengambilan keputusan',
                            ],
                            [
                                'Hadiah dari keluarga untuk acara pribadi',
                                'Bukan gratifikasi terlarang selama tidak terkait jabatan',
                            ],
                            [
                                'Uang pelicin untuk mempercepat layanan',
                                'Dilarang; termasuk suap dan pelanggaran etika publik',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Integritas adalah kesesuaian pikiran, perkataan, dan perbuatan yang dilandasi kejujuran.',
                    'Sembilan nilai antikorupsi: jujur, peduli, mandiri, disiplin, tanggung jawab, kerja keras, sederhana, berani, adil.',
                    'Konflik kepentingan ditangani dengan mengungkapkan dan menarik diri dari pengambilan keputusan.',
                    'Gratifikasi terkait jabatan dianggap suap dan wajib dilaporkan kepada KPK paling lambat 30 hari kerja.',
                    'KPK dibentuk berdasarkan UU Nomor 30 Tahun 2002; gratifikasi diatur UU Nomor 20 Tahun 2001.',
                ],
                'jebakan' => [
                    'Mengira hadiah kecil dari pihak yang dilayani boleh diterima karena nilainya kecil; gratifikasi terkait jabatan tetap terlarang.',
                    'Mengira tetap ikut memutuskan perkara keluarga boleh asal objektif; yang benar adalah menarik diri.',
                    'Mengira integritas cukup ditunjukkan saat diawasi; integritas justru diuji saat tidak ada yang melihat.',
                    'Mengira uang terima kasih setelah layanan selesai adalah hal wajar; itu termasuk gratifikasi terkait jabatan.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Seorang pegawai menerima bingkisan dari perusahaan yang sedang mengikuti tender di instansinya. Tindakan yang paling berintegritas adalah …',
                        'opsi' => [
                            'Menerimanya karena hanya bingkisan kecil',
                            'Menerimanya lalu membagikannya kepada rekan kerja',
                            'Menolak atau melaporkannya sesuai ketentuan gratifikasi',
                            'Menerimanya setelah pemenang tender diumumkan',
                            'Menyimpannya tanpa memberi tahu siapa pun',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Bingkisan dari peserta tender berhubungan dengan jabatan dan berpotensi memengaruhi keputusan, sehingga harus ditolak atau dilaporkan sebagai gratifikasi.',
                    ],
                    [
                        'soal' => 'Seorang pejabat mengetahui perusahaan milik adiknya mengikuti pengadaan yang ia pimpin. Sikap yang benar adalah …',
                        'opsi' => [
                            'Tetap memimpin asal bersikap objektif',
                            'Membantu adiknya agar menang',
                            'Mengungkapkan konflik kepentingan dan menarik diri dari proses keputusan',
                            'Menyembunyikan hubungan keluarga tersebut',
                            'Menunda pengadaan tanpa alasan yang jelas',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Konflik kepentingan harus diungkapkan kepada atasan dan pejabat yang bersangkutan menarik diri dari pengambilan keputusan agar proses tetap objektif dan dipercaya publik.',
                    ],
                    [
                        'soal' => 'Berikut ini yang bukan termasuk sembilan nilai antikorupsi adalah …',
                        'opsi' => [
                            'Jujur',
                            'Sederhana',
                            'Berani',
                            'Ambisius',
                            'Adil',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Sembilan nilai antikorupsi adalah jujur, peduli, mandiri, disiplin, tanggung jawab, kerja keras, sederhana, berani, dan adil. Ambisius bukan termasuk di dalamnya.',
                    ],
                ],
                'tips' => 'Dalam soal dilema integritas, jawaban benar hampir selalu yang menolak, melaporkan, dan menarik diri dari konflik kepentingan. Pilihan yang menerima hadiah dengan alasan kecil, wajar, atau terima kasih adalah jebakan gratifikasi.',
            ],
            [
                'judul' => 'Bahasa Negara: Kata Baku, EYD, Tanda Baca, Kalimat Efektif, Imbuhan, dan Kata Serapan',
                'slug' => 'bahasa-indonesia',
                'isi' => [
                    'Bahasa Indonesia berkedudukan ganda: sebagai bahasa nasional atau bahasa persatuan, dan sebagai bahasa negara. Sebagai bahasa persatuan, ia diikrarkan dalam Sumpah Pemuda 28 Oktober 1928 dan menjadi alat pemersatu suku-suku bangsa. Sebagai bahasa negara, kedudukannya ditegaskan Pasal 36 UUD 1945 dan diatur dalam Undang-Undang Nomor 24 Tahun 2009. Fungsi bahasa negara antara lain sebagai bahasa resmi kenegaraan, bahasa pengantar pendidikan, alat perhubungan tingkat nasional, dan alat pengembangan kebudayaan, ilmu pengetahuan, serta teknologi. Karena kedudukan itu, aparatur negara wajib menggunakan bahasa Indonesia yang baik dan benar dalam surat dinas dan pelayanan publik.',
                    'Dalam TWK, materi bahasa negara diuji melalui subtopik kata baku, ejaan atau EYD, tanda baca, kalimat efektif, imbuhan, dan kata serapan. Soal-soalnya berbentuk pilihan kata yang tepat, perbaikan kalimat, dan penulisan yang sesuai kaidah. Bab ini membahas keenam subtopik itu secara eksplisit, dilengkapi contoh kata baku dan tidak baku yang paling sering muncul, agar peserta dapat menjawab dengan kaidah, bukan sekadar perasaan.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Kata Baku dan Kata Tidak Baku',
                        'isi' => [
                            'Kata baku adalah kata yang penulisan dan pengucapannya sesuai kaidah bahasa Indonesia yang ditetapkan dalam Kamus Besar Bahasa Indonesia dan Ejaan yang Disempurnakan. Kata tidak baku adalah bentuk yang menyimpang dari kaidah, biasanya karena pengaruh bahasa daerah, bahasa asing, atau kebiasaan lisan. Dalam surat resmi, karya ilmiah, dan soal ujian, yang harus dipilih adalah kata baku. Contoh pasangan yang sering diujikan: aktif bukan aktip, apotek bukan apotik, atlet bukan atlit, izin bukan ijin, jadwal bukan jadual, kualitas bukan kwalitas, kuantitas bukan kwantitas, praktik bukan praktek untuk kata benda, risiko bukan resiko, serta sistem bukan sistim.',
                            'Contoh lain yang wajib dihafal: analisis bukan analisa, sintesis bukan sintesa, hipotesis bukan hipotesa, metode bukan metoda, objek bukan obyek, subjek bukan subyek, proyek bukan projek, karier bukan karir, kompleks bukan komplek, konkret bukan kongkrit, frekuensi bukan frekwensi, dan hierarki bukan hirarki. Kata depan dan awalan juga sering diujikan: di rumah ditulis terpisah karena menunjukkan tempat, sedangkan dimakan ditulis serangkai karena awalan pasif. Demikian pula ke sekolah terpisah, sedangkan ketua dan kemari serangkai karena sudah menjadi kata yang padu. Trik menghadapi soal kata baku adalah mengingat bentuk yang sesuai KBBI, bukan bentuk yang paling sering terdengar dalam percakapan.',
                        ],
                    ],
                    [
                        'judul' => 'Ejaan yang Disempurnakan (EYD) dan Tanda Baca',
                        'isi' => [
                            'Ejaan yang Disempurnakan atau EYD adalah pedoman resmi penulisan bahasa Indonesia, yang edisi terbarunya adalah EYD Edisi Kelima yang diterbitkan pada tahun 2022. EYD mengatur pemakaian huruf, penulisan kata, pemakaian tanda baca, dan penulisan unsur serapan. Huruf kapital dipakai antara lain pada awal kalimat, nama orang, nama geografi, nama lembaga, dan nama hari serta bulan. Nama jabatan yang diikuti nama orang ditulis dengan huruf kapital, misalnya Presiden Joko Widodo, tetapi jabatan yang tidak diikuti nama dan tidak merujuk orang tertentu ditulis huruf kecil. Gelar akademik ditulis dengan tanda titik, misalnya S.Pd. dan M.Si., sedangkan singkatan nama lembaga seperti DPR dan KPU ditulis tanpa titik.',
                            'Tanda baca yang sering diujikan meliputi tanda titik, koma, titik koma, titik dua, tanda tanya, tanda seru, tanda hubung, dan tanda pisah. Tanda koma dipakai antara lain untuk memisahkan anak kalimat yang mendahului induk kalimat, memisahkan perincian, dan sebelum kata penghubung pertentangan seperti tetapi dan melainkan. Tanda titik dua dipakai sesudah kata atau ungkapan yang memerlukan pemerian, misalnya pada kalimat berikut ini. Tanda hubung dipakai untuk menyambung kata ulang, misalnya anak-anak, dan merangkai unsur kata, sedangkan tanda pisah dipakai untuk membatasi keterangan tambahan. Kesalahan tanda baca yang paling sering menjadi bahan soal adalah koma yang memisahkan subjek dan predikat, padahal koma tidak boleh diletakkan di antara subjek dan predikat kalimat.',
                        ],
                    ],
                    [
                        'judul' => 'Kalimat Efektif',
                        'isi' => [
                            'Kalimat efektif adalah kalimat yang mampu menyampaikan gagasan penulis kepada pembaca secara tepat, jelas, dan tidak menimbulkan tafsir ganda. Ciri-cirinya adalah kesatuan gagasan, kehematan kata, penekanan pada unsur penting, dan kevariasian struktur. Kesatuan berarti kalimat memiliki subjek dan predikat yang jelas serta gagasan yang padu. Kehematan berarti tidak memakai kata yang mubazir, misalnya ungkapan agar supaya cukup dipilih salah satu, demi untuk cukup demi atau untuk, dan para hadirin sekalian cukup para hadirin atau hadirin sekalian. Penekanan dapat dilakukan dengan meletakkan unsur penting di awal kalimat atau memakai partikel penegas.',
                            'Kesalahan kalimat efektif yang sering diujikan antara lain subjek ganda, subjek yang hilang karena diawali kata depan, dan penggunaan kata penghubung yang berlebihan. Contoh kalimat tidak efektif: Bagi siswa yang terlambat dilarang masuk kelas. Kalimat itu tidak memiliki subjek yang jelas karena diawali kata bagi; bentuk efektifnya adalah Siswa yang terlambat dilarang masuk kelas. Contoh lain: Karena hujan deras, maka pertandingan ditunda. Kata karena dan maka tidak boleh dipakai bersamaan; cukup Karena hujan deras, pertandingan ditunda. Peserta perlu berlatih mengenali kemubaziran dan kerancuan struktur seperti ini, karena soal perbaikan kalimat hampir selalu berkisar pada pola tersebut.',
                        ],
                    ],
                    [
                        'judul' => 'Imbuhan: Awalan, Akhiran, Sisipan, dan Konfiks',
                        'isi' => [
                            'Imbuhan adalah unsur yang ditambahkan pada kata dasar untuk membentuk kata baru dan mengubah makna atau kelas katanya. Jenisnya ada empat: awalan atau prefiks seperti me-, ber-, ter-, di-, pe-, se-, dan ke-; akhiran atau sufiks seperti -kan, -i, -an, dan -nya; sisipan atau infiks seperti -el-, -em-, dan -er- pada kata telunjuk, gemetar, dan gerigi; serta konfiks atau gabungan awalan dan akhiran seperti ke-an pada keadilan, pe-an pada pembangunan, dan ber-an pada berdatangan. Pemahaman imbuhan penting karena soal sering menanyakan makna kata berimbuhan atau bentuk kata yang tepat dalam kalimat.',
                            'Beberapa kaidah imbuhan yang sering diujikan perlu dihafal. Awalan me- berubah bentuk mengikuti bunyi awal kata dasar: mem- sebelum b, p, dan f seperti membaca dan memukul; men- sebelum d, t, dan c seperti menulis; meng- sebelum vokal, g, h, dan k seperti mengambil dan menggali; meny- sebelum s seperti menyapu; dan me- sebelum l, m, n, r, w, dan y seperti melihat. Akhiran -kan umumnya menyatakan melakukan untuk orang lain atau menyebabkan, sedangkan -i menyatakan tempat atau pengulangan. Perbedaan memper- dan diper- juga sering diujikan: memperbesar berarti membuat lebih besar, sedangkan diperbesar adalah bentuk pasifnya. Kata yang sudah berimbuhan tidak boleh diberi imbuhan ganda yang mubazir, misalnya dipersilakan sudah benar dan tidak perlu menjadi dipersilahkannya dalam konteks yang sama.',
                        ],
                    ],
                    [
                        'judul' => 'Kata Serapan',
                        'isi' => [
                            'Kata serapan adalah kata yang berasal dari bahasa asing atau bahasa daerah yang diserap ke dalam bahasa Indonesia dan disesuaikan ejaan serta lazimnya dengan kaidah bahasa Indonesia. Penyerapan dilakukan dengan beberapa cara: penyesuaian ejaan dan lafal, misalnya quality menjadi kualitas dan system menjadi sistem; penyerapan dengan penyesuaian sebagian, misalnya design menjadi desain; atau penyerapan utuh untuk istilah yang sudah sangat lazim. Bahasa sumber serapan terbanyak antara lain bahasa Belanda, Inggris, Arab, Sanskerta, dan bahasa daerah seperti Jawa dan Melayu.',
                            'Contoh kata serapan yang sudah baku antara lain aktivitas, kreativitas, efektivitas, dan produktivitas yang berakhiran -tas dari bahasa Belanda atau Inggris; serta kata berakhiran -si seperti organisasi, administrasi, dan komunikasi. Kata yang berasal dari bahasa Arab misalnya musyawarah, adil, dan hikmat telah menyatu sepenuhnya. Kaidah penulisan unsur serapan dalam EYD antara lain huruf x pada awal kata menjadi s seperti xilofon, gabungan huruf ph menjadi f seperti foto, th menjadi t seperti teori, dan akhiran -ic menjadi -ik seperti spesifik. Soal kata serapan biasanya menanyakan penulisan yang baku dari kata asing, dan jawabannya adalah bentuk yang sudah disesuaikan dengan kaidah bahasa Indonesia, bukan bentuk aslinya.',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Contoh kata baku dan tidak baku',
                        'kolom' => [
                            'Kata baku',
                            'Kata tidak baku',
                        ],
                        'baris' => [
                            [
                                'aktif',
                                'aktip',
                            ],
                            [
                                'apotek',
                                'apotik',
                            ],
                            [
                                'atlet',
                                'atlit',
                            ],
                            [
                                'izin',
                                'ijin',
                            ],
                            [
                                'jadwal',
                                'jadual',
                            ],
                            [
                                'kualitas',
                                'kwalitas',
                            ],
                            [
                                'praktik',
                                'praktek',
                            ],
                            [
                                'risiko',
                                'resiko',
                            ],
                            [
                                'sistem',
                                'sistim',
                            ],
                            [
                                'analisis',
                                'analisa',
                            ],
                            [
                                'metode',
                                'metoda',
                            ],
                            [
                                'objek',
                                'obyek',
                            ],
                            [
                                'karier',
                                'karir',
                            ],
                            [
                                'kompleks',
                                'komplek',
                            ],
                            [
                                'hierarki',
                                'hirarki',
                            ],
                        ],
                    ],
                    [
                        'judul' => 'Jenis imbuhan',
                        'kolom' => [
                            'Jenis',
                            'Contoh',
                            'Makna atau fungsi',
                        ],
                        'baris' => [
                            [
                                'Awalan me-',
                                'menulis, membaca, menyapu',
                                'Melakukan perbuatan aktif',
                            ],
                            [
                                'Awalan ber-',
                                'berlari, bekerja',
                                'Melakukan atau memiliki',
                            ],
                            [
                                'Awalan ter-',
                                'terjatuh, terbesar',
                                'Tidak sengaja atau paling',
                            ],
                            [
                                'Awalan di-',
                                'dimakan, ditulis',
                                'Bentuk pasif',
                            ],
                            [
                                'Akhiran -kan',
                                'buatkan, ambilkan',
                                'Melakukan untuk orang lain atau menyebabkan',
                            ],
                            [
                                'Akhiran -i',
                                'datangi, tulisi',
                                'Tempat atau pengulangan',
                            ],
                            [
                                'Sisipan -el-, -em-, -er-',
                                'telunjuk, gemetar, gerigi',
                                'Membentuk kata baru dari kata dasar',
                            ],
                            [
                                'Konfiks ke-an',
                                'keadilan, kebersihan',
                                'Hal atau keadaan',
                            ],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Bahasa Indonesia adalah bahasa persatuan sejak Sumpah Pemuda 1928 dan bahasa negara menurut Pasal 36 UUD 1945.',
                    'Kata baku mengikuti KBBI dan EYD; contohnya aktif, apotek, izin, jadwal, kualitas, risiko, sistem.',
                    'EYD Edisi Kelima terbit tahun 2022; koma tidak boleh memisahkan subjek dan predikat.',
                    'Kalimat efektif berciri kesatuan, kehematan, penekanan, dan kevariasian; hindari kemubaziran seperti agar supaya.',
                    'Imbuhan terdiri atas awalan, akhiran, sisipan, dan konfiks; kata serapan disesuaikan ejaannya dengan kaidah Indonesia.',
                ],
                'jebakan' => [
                    'Memilih bentuk yang sering terdengar dalam percakapan padahal tidak baku, misalnya praktek dan ijin.',
                    'Menulis kata depan di dan ke serangkai dengan kata tempat, misalnya dirumah; yang benar di rumah.',
                    'Memakai karena dan maka bersamaan dalam satu kalimat.',
                    'Mengira kalimat yang diawali bagi atau untuk tetap memiliki subjek; kata depan di awal menghilangkan subjek.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Penulisan kata baku yang benar terdapat pada kalimat …',
                        'opsi' => [
                            'Ia meminta ijin untuk tidak masuk kerja.',
                            'Jadual rapat diumumkan kemarin.',
                            'Kualitas pelayanan harus ditingkatkan.',
                            'Resiko kegagalan harus diperhitungkan.',
                            'Atlit itu berlatih setiap hari.',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Kata kualitas adalah bentuk baku. Bentuk baku lainnya adalah izin, jadwal, risiko, dan atlet.',
                    ],
                    [
                        'soal' => 'Kalimat berikut yang paling efektif adalah …',
                        'opsi' => [
                            'Bagi peserta yang terlambat dilarang mengikuti ujian.',
                            'Karena hujan deras, maka acara ditunda.',
                            'Agar supaya berhasil, ia belajar dengan tekun.',
                            'Peserta yang terlambat dilarang mengikuti ujian.',
                            'Para hadirin sekalian dimohon berdiri.',
                        ],
                        'kunci' => 'D',
                        'pembahasan' => 'Kalimat tersebut memiliki subjek dan predikat yang jelas serta hemat kata. Pilihan lain mengandung subjek yang hilang atau kemubaziran kata.',
                    ],
                    [
                        'soal' => 'Kata berimbuhan yang penulisannya benar adalah …',
                        'opsi' => [
                            'Menyapu lantai setiap pagi',
                            'Mengsapu lantai setiap pagi',
                            'Mensapu lantai setiap pagi',
                            'Menyapukan lantai setiap pagi saja yang benar',
                            'Mesapu lantai setiap pagi',
                        ],
                        'kunci' => 'A',
                        'pembahasan' => 'Awalan me- sebelum kata dasar sapu berubah menjadi meny- dan huruf s luluh, sehingga bentuknya menyapu.',
                    ],
                ],
                'tips' => 'Latih tiga hal: hafalkan pasangan kata baku yang sering keluar, kenali kemubaziran dalam kalimat, dan ingat perubahan awalan me- mengikuti bunyi awal kata dasar. Tiga hal ini mencakup sebagian besar soal bahasa.',
            ],
            [
                'judul' => 'Ideologi, Norma, Asal-Usul & Kedudukan Pancasila',
                'slug' => 'ideologi-norma-kedudukan-pancasila',
                'isi' => [
                    'Istilah ideologi berasal dari bahasa Yunani, yaitu idea (melihat) dan logos (pengetahuan atau teori). Secara umum, ideologi adalah kumpulan konsep bersistem yang dijadikan asas, pendapat, dan arah tujuan kelangsungan hidup berbangsa dan bernegara.',
                    'Selain memahami Pancasila secara historis, peserta SKD CPNS wajib menguasai perbandingan jenis-jenis ideologi dunia, pembagian norma dalam masyarakat, perbedaan ideologi terbuka dan tertutup, asal-usul (causa) Pancasila, serta delapan kedudukan Pancasila.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Jenis-Jenis Ideologi Dunia',
                        'isi' => [
                            'Liberalisme menekankan kebebasan individu dan kesetaraan anggota masyarakat, di mana hak individu tidak boleh dicampuri negara. Sosialisme memandang manusia sebagai makhluk kreatif yang mencapai kebahagiaan melalui kerja sama; hak milik pribadi dibatasi dan negara berperan memeratakan keadilan.',
                            'Fundamentalisme menetapkan agama sebagai hukum politik dalam dunia modern. Marxisme (Komunisme) mengutamakan kebersamaan tanpa mengakui hak milik pribadi, berprinsip materialisme yang menyangkal unsur rohani dan Tuhan, serta berciri satu partai, otoriter, dan monopoli. Sementara itu, Nasionalisme tidak membedakan ras atau suku dan menempatkan persatuan bangsa di atas kepentingan individu.',
                        ],
                    ],
                    [
                        'judul' => 'Empat Jenis Norma dan Ciri Ideologi Terbuka vs Tertutup',
                        'isi' => [
                            'Dalam kehidupan bermasyarakat berlaku empat norma: (1) Norma Agama yang bersumber dari kitab suci ciptaan Tuhan, (2) Norma Kesusilaan yang berasal dari suara hati manusia tentang baik dan buruk berdasarkan kebenaran serta keadilan, (3) Norma Kesopanan dari adat dan kebiasaan pergaulan antarmanusia, serta (4) Norma Hukum yang dibuat penguasa negara/lembaga resmi dan bersifat memaksa serta mengikat.',
                            'Pancasila adalah ideologi terbuka: merupakan kekayaan rohani, moral, dan budaya yang digali dari masyarakat sendiri, menghargai pluralitas, bersifat fleksibel (tidak mutlak), dan isinya tidak langsung operasional. Sebaliknya, ideologi tertutup bukan cita-cita masyarakat melainkan dipaksakan penguasa, bersifat totaliter, tidak menghormati HAM, langsung operasional secara otoriter, serta meniadakan pluralisme dan menguasai informasi maupun pendidikan.',
                        ],
                    ],
                    [
                        'judul' => 'Sejarah Perumusan, Tiga Rumusan & Asal-Usul Pancasila',
                        'isi' => [
                            'Istilah Pancasila berasal dari bahasa Sanskerta (Panca = lima, Sila = dasar/asas) dan dipopulerkan Ir. Soekarno pada pidato sidang BPUPKI 1 Juni 1945. Usulan dasar negara dalam sidang pertama BPUPKI (29 Mei–1 Juni 1945) disampaikan oleh Muh. Yamin (29 Mei), Prof. Dr. Soepomo (31 Mei), dan Ir. Soekarno (1 Juni). Pembahasan dilanjutkan oleh Panitia Delapan dan Panitia Sembilan yang melahirkan rancangan Pembukaan UUD 1945 pada 22 Juni 1945—disebut Mukaddimah (Soekarno), Piagam Jakarta (M. Yamin), dan Gentlemen’s Agreement (Sukiman Wirjosandjojo).',
                            'Sebelum disahkan PPKI pada 18 Agustus 1945, dua hal penting diubah: sila pertama "Ketuhanan, dengan kewajiban menjalankan syariat Islam bagi pemeluk-pemeluknya" menjadi "Ketuhanan Yang Maha Esa", serta syarat presiden "orang Islam" menjadi "orang Indonesia asli" (Pasal 6 ayat 1 UUD 1945). Secara kausalitas, Pancasila memiliki Causa Materialis (bahan dari adat, budaya, agama bangsa Indonesia), Causa Formalis (bentuk rumusan oleh BPUPKI dalam Pembukaan UUD 1945), dan Causa Efisien (pengesahan sah sebagai dasar negara oleh PPKI).',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Kedudukan Pancasila dalam Kehidupan Berbangsa dan Bernegara',
                        'kolom' => ['Kedudukan Pancasila', 'Arti & Penjelasan'],
                        'baris' => [
                            ['Dasar Negara (Falsafah Negara)', 'Dasar dalam mengatur pemerintahan dan penyelenggaraan negara.'],
                            ['Kepribadian Bangsa Indonesia', 'Sikap mental dan tingkah laku bangsa Indonesia yang mempunyai ciri khas tersendiri.'],
                            ['Pandangan Hidup (Way of Life)', 'Petunjuk arah seluruh kegiatan kehidupan guna mengatur kehidupan berbangsa dan bernegara.'],
                            ['Cita-Cita dan Tujuan Bangsa', 'Mewujudkan masyarakat Indonesia yang adil, makmur, dan berjiwa Pancasila.'],
                            ['Perjanjian Luhur Bangsa Indonesia', 'Kesepakatan dan konsensus luhur seluruh bangsa Indonesia sebagai dasar negara.'],
                            ['Ideologi Negara', 'Gagasan fundamental hidup bernegara milik seluruh bangsa Indonesia, bukan milik rezim tertentu.'],
                            ['Sumber dari Segala Sumber Hukum', 'Tempat pembentuk hukum menimba unsur dasar dan ketentuan bagi setiap peraturan perundang-undangan.'],
                            ['Jiwa Bangsa Indonesia', 'Lahirnya Pancasila bersamaan dengan adanya bangsa Indonesia itu sendiri.'],
                        ],
                    ],
                    [
                        'judul' => 'Makna Lambang Negara Burung Garuda Pancasila',
                        'kolom' => ['Bagian pada Burung Garuda', 'Makna'],
                        'baris' => [
                            ['Warna kuning emas', 'Bangsa yang besar dan berjiwa sejati (keagungan).'],
                            ['Kepala menoleh ke kanan', 'Dianggap sebagai arah kebaikan dan kebenaran.'],
                            ['Jumlah bulu sayap (masing-masing 17)', 'Melambangkan tanggal 17 Proklamasi Kemerdekaan dan dinamika menjunjung nama baik bangsa.'],
                            ['Jumlah bulu ekor (8)', 'Melambangkan bulan ke-8 (Agustus).'],
                            ['Jumlah bulu pangkal ekor / bawah perisai (19)', 'Melambangkan dua angka awal tahun 1945.'],
                            ['Jumlah bulu leher (45)', 'Melambangkan dua angka akhir tahun 1945 (17-8-1945).'],
                            ['Pita Bhinneka Tunggal Ika', 'Berbeda-beda tetapi tetap satu jua.'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Ideologi Pancasila adalah ideologi terbuka: digali dari masyarakat, menghargai pluralitas, fleksibel, dan tidak otoriter.',
                    'Tiga asal-usul Pancasila: Causa Materialis (bangsa/budaya Indonesia), Causa Formalis (BPUPKI), Causa Efisien (PPKI).',
                    'Tiga rumusan historis Pancasila: Pidato 1 Juni 1945 (Soekarno), Piagam Jakarta 22 Juni 1945 (Panitia Sembilan), dan Pembukaan UUD 1945 18 Agustus 1945 (PPKI).',
                    'Jumlah bulu Garuda Pancasila: 17 (sayap), 8 (ekor), 19 (pangkal ekor), 45 (leher) = 17-8-1945.',
                ],
                'jebakan' => [
                    'Tertukar antara Causa Formalis (BPUPKI yang merumuskan) dan Causa Efisien (PPKI yang mengesahkan).',
                    'Mengira ideologi terbuka langsung bersifat operasional secara kaku; padahal ideologi terbuka tidak langsung operasional dan perlu dijabarkan dalam peraturan.',
                    'Lupa nama lain Piagam Jakarta menurut Sukiman Wirjosandjojo, yaitu Gentlemen’s Agreement.',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Asal mula yang meningkatkan Pancasila dari calon dasar negara menjadi Pancasila yang sah sebagai dasar negara disebut causa efisien, yang diperankan oleh …',
                        'opsi' => [
                            'BPUPKI',
                            'PPKI',
                            'Panitia Sembilan',
                            'Kongres Pemuda II',
                            'MPRS',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Causa efisien (asal mula karya) adalah PPKI yang mengesahkan Pancasila pada 18 Agustus 1945. BPUPKI adalah causa formalis.',
                    ],
                    [
                        'soal' => 'Pancasila sebagai tempat setiap pembentuk hukum di Indonesia mengambil unsur-unsur dasar bagi peraturan hukum yang dibuat menggambarkan kedudukan Pancasila sebagai …',
                        'opsi' => [
                            'Kepribadian bangsa',
                            'Perjanjian luhur',
                            'Sumber dari segala sumber hukum',
                            'Jiwa bangsa Indonesia',
                            'Pandangan hidup',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'Setiap pembentuk peraturan perundang-undangan wajib bersumber pada nilai Pancasila karena kedudukannya sebagai sumber dari segala sumber hukum.',
                    ],
                ],
                'tips' => 'Hafalkan kata kunci cepat: Materialis = bahan (adat/budaya), Formalis = bentuk (BPUPKI), Efisien = pengesahan (PPKI). Untuk norma, bedakan sanksinya: Hukum = memaksa/tegas oleh negara, Kesusilaan = suara hati.',
            ],
            [
                'judul' => 'Konstitusi, Perkembangan UUD 1945 & Peta Bab Pasal UUD 1945',
                'slug' => 'konstitusi-peta-bab-uud-1945',
                'isi' => [
                    'Secara etimologis, konstitusi berasal dari kata constitution (Inggris), constituere (Latin: mendirikan), constituer (Prancis: membentuk), dan dustus (Hukum Islam: kumpulan faedah pengatur masyarakat). Secara terminologis, konstitusi adalah keseluruhan peraturan tertulis maupun tidak tertulis yang mengatur secara mengikat cara suatu pemerintahan diselenggarakan.',
                    'Urgensi konstitusi dalam negara hukum adalah menciptakan pembatasan kekuasaan (paham konstitusionalisme), membagi wewenang lembaga negara, serta melindungi hak asasi manusia agar penguasa tidak bertindak sewenang-wenang.',
                ],
                'subbab' => [
                    [
                        'judul' => 'Nilai, Macam, Unsur & Paham Konstitusionalisme',
                        'isi' => [
                            'Berdasarkan nilainya, konstitusi dibagi menjadi tiga: Nilai Normatif (resmi diterima dan nyata dilaksanakan dalam masyarakat), Nilai Nominal (berlaku secara hukum tetapi tidak sempurna atau sebagian pasal tidak berlaku menyeluruh), dan Nilai Semantik (berlaku hanya sebagai alat kepentingan penguasa).',
                            'Menurut C.F. Strong, konstitusi dibedakan atas konstitusi tertulis (seperti UUD 1945) dan tidak tertulis/konvensi (kebiasaan ketatanegaraan yang diakui berulang dan tidak bertentangan dengan UUD, contoh: Inggris). Secara sifatnya ada konstitusi fleksibel (mudah diubah) dan rigid/kaku (sulit diubah). Dalam perubahan konstitusi dikenal dua sistem: Renewal (pembaruan menyeluruh ala Eropa Kontinental/Belanda-Jerman) dan Amandemen (perubahan dengan tetap mempertahankan naskah asli ala Anglo-Saxon/AS-Indonesia).',
                        ],
                    ],
                    [
                        'judul' => 'Periodisasi Perkembangan UUD di Indonesia (1945–Amandemen)',
                        'isi' => [
                            'Periode UUD 1945 awal (18/8/1945–27/12/1949) belum berjalan penuh karena fokus mempertahankan kemerdekaan. Periode Konstitusi RIS (27/12/1949–17/8/1950) mengubah sistem pemerintahan menjadi parlementer. Periode UUDS 1950 (17/8/1950–5/7/1959) menganut demokrasi liberal namun tidak sesuai kepribadian bangsa.',
                            'Dekrit Presiden 5 Juli 1959 memberlakukan kembali UUD 1945 dan membubarkan Konstituante (Pra-Orba 1959–1966), meski terjadi penyimpangan seperti pengangkatan Presiden seumur hidup oleh MPRS. Pada masa Orde Baru (1966–1999), UUD 1945 dijalankan tanpa diubah dan perubahan disyaratkan lewat referendum (TAP MPR No. IV/MPR/1983). Pada masa Reformasi (1999–2002), UUD 1945 diamandemen empat kali guna menyempurnakan kedaulatan rakyat, HAM, dan negara hukum.',
                        ],
                    ],
                    [
                        'judul' => 'Empat Pokok Pikiran Pembukaan UUD 1945 (TAP MPRS No. XX/MPRS/1966)',
                        'isi' => [
                            'Pokok Pikiran Pertama: Negara melindungi segenap bangsa Indonesia dan seluruh tumpah darah Indonesia berdasar asas persatuan dan kesatuan (penjabaran Sila ke-3). Pokok Pikiran Kedua: Negara hendak mewujudkan keadilan sosial bagi seluruh rakyat Indonesia (penjabaran Sila ke-5).',
                            'Pokok Pikiran Ketiga: Negara yang berkedaulatan rakyat berdasarkan atas kerakyatan dan permusyawaratan/perwakilan (penjabaran Sila ke-4). Pokok Pikiran Keempat: Negara berdasarkan atas Ketuhanan Yang Maha Esa menurut dasar kemanusiaan yang adil dan beradab (penjabaran Sila ke-1 dan ke-2).',
                        ],
                    ],
                ],
                'tabel' => [
                    [
                        'judul' => 'Perbandingan UUD 1945 Sebelum dan Sesudah Amandemen',
                        'kolom' => ['Aspek', 'Sebelum Amandemen', 'Sesudah Amandemen (1999–2002)'],
                        'baris' => [
                            ['Struktur Isi', 'Batang Tubuh: 16 Bab, 37 Pasal, 65 Ayat', 'Pasal-Pasal: 20 Bab, 73 Pasal, 194 Ayat'],
                            ['Aturan Peralihan & Tambahan', '4 Pasal Aturan Peralihan, 2 Ayat Aturan Tambahan', '3 Pasal Aturan Peralihan, 2 Pasal Aturan Tambahan'],
                            ['Bagian Penjelasan', 'Ada Penjelasan UUD 1945', 'Penjelasan ditiadakan'],
                        ],
                    ],
                    [
                        'judul' => 'Jadwal Pengesahan Empat Kali Amandemen UUD 1945',
                        'kolom' => ['Tahap Sidang MPR', 'Tanggal Pengesahan', 'Pasal yang Diamandemen / Ditambah'],
                        'baris' => [
                            ['Amandemen I (SU MPR 14–21 Okt 1999)', '19 Oktober 1999', '5, 7, 9, 13, 14, 15, 17, 20, 21'],
                            ['Amandemen II (ST MPR 7–18 Ags 2000)', '18 Agustus 2000', '18, 18A, 18B, 19, 20A, 22A, 22B, 25E/25, 26, 27, 28A–28J, 30, 36A–36C'],
                            ['Amandemen III (ST MPR 1–9 Nov 2001)', '9 November 2001', '1, 3, 6, 6A, 7A, 7B, 7C, 8, 11, 17, 22C, 22D, 22E, 23, 23A–23G, 24, 24A–24C'],
                            ['Amandemen IV (ST MPR 1–11 Ags 2002)', '11 Agustus 2002', '2, 6A, 8, 11, 16 (DPA dihapus), 23B/D, 24, 25A, 31, 32, 33, 34, 37, Aturan Peralihan & Tambahan'],
                        ],
                    ],
                    [
                        'judul' => 'Peta Lengkap Bab dan Pasal-Pasal UUD 1945 Hasil Amandemen',
                        'kolom' => ['BAB', 'Tentang', 'Pasal-Pasal'],
                        'baris' => [
                            ['I', 'Bentuk dan Kedaulatan Negara', '1'],
                            ['II', 'Majelis Permusyawaratan Rakyat', '2, 3'],
                            ['III', 'Kekuasaan Pemerintahan Negara', '4, 5, 6, 6A, 7, 7A, 7B, 7C, 8, 9, 10, 11, 12, 13, 14, 15, 16'],
                            ['IV', 'DPA (dihapus)', '-'],
                            ['V', 'Kementerian Negara', '17'],
                            ['VI', 'Pemerintahan Daerah', '18, 18A, 18B'],
                            ['VII', 'Dewan Perwakilan Rakyat', '19, 20, 20A, 21, 22, 22A, 22B'],
                            ['VII A', 'Dewan Perwakilan Daerah', '22C, 22D'],
                            ['VII B', 'Pemilihan Umum', '22E'],
                            ['VIII', 'Keuangan', '23, 23A, 23B, 23C, 23D'],
                            ['VIII A', 'Badan Pemeriksa Keuangan', '23E, 23F, 23G'],
                            ['IX', 'Kekuasaan Kehakiman', '24, 24A, 24B, 24C, 25'],
                            ['IX A', 'Wilayah Negara', '25A'],
                            ['X', 'Warga Negara dan Penduduk', '26, 27, 28'],
                            ['X A', 'Hak Asasi Manusia', '28A, 28B, 28C, 28D, 28E, 28F, 28G, 28H, 28I, 28J'],
                            ['XI', 'Agama', '29'],
                            ['XII', 'Pertahanan dan Keamanan Negara', '30'],
                            ['XIII', 'Pendidikan dan Kebudayaan', '31, 32'],
                            ['XIV', 'Perekonomian dan Kesejahteraan Sosial', '33, 34'],
                            ['XV', 'Bendera, Bahasa, Lambang, dan Lagu Kebangsaan', '35, 36, 36A, 36B, 36C'],
                            ['XVI', 'Perubahan Undang-Undang Dasar', '37'],
                            ['Aturan Peralihan', 'Ketentuan Peralihan', 'Pasal I, II, dan III'],
                            ['Aturan Tambahan', 'Ketentuan Tambahan', 'Pasal I dan II'],
                        ],
                    ],
                ],
                'gambar' => [],
                'poin_penting' => [
                    'Nilai konstitusi: Normatif (nyata berlaku), Nominal (sebagian tidak berlaku efektif), Semantik (hanya alat penguasa).',
                    'Indonesia menganut sistem perubahan Amandemen (naskah asli Pembukaan tetap dipertahankan), bukan Renewal.',
                    'Pasca-amandemen: UUD 1945 terdiri atas 20 Bab (termasuk bab sisipan VII A, VII B, VIII A, IX A, X A dan BAB IV dihapus), 73 Pasal, 194 Ayat.',
                    'Empat Pokok Pikiran Pembukaan UUD 1945 berurutan: Sila 3 → Sila 5 → Sila 4 → Sila 1 & 2.',
                ],
                'jebakan' => [
                    'Tertukar jumlah BAB UUD 1945 setelah amandemen: meski angka Romawi berakhir di XVI, jumlah total bab aktif adalah 20 Bab karena ada bab sisipan (VII A, VII B, VIII A, IX A, X A) dan BAB IV DPA dihapus.',
                    'Mengira Pokok Pikiran Kedua Pembukaan UUD 1945 adalah Sila ke-2; yang benar Pokok Pikiran Kedua adalah Keadilan Sosial (Sila ke-5).',
                ],
                'contoh_soal_list' => [
                    [
                        'soal' => 'Konstitusi yang menurut hukum berlaku, tetapi dalam kenyataannya tidak berlaku sempurna bagi seluruh wilayah atau pasal tertentu disebut memiliki nilai …',
                        'opsi' => [
                            'Normatif',
                            'Nominal',
                            'Semantik',
                            'Fleksibel',
                            'Rigid',
                        ],
                        'kunci' => 'B',
                        'pembahasan' => 'Nilai nominal berarti konstitusi berlaku secara hukum (de jure), tetapi tidak sempurna dilaksanakan secara nyata (de facto).',
                    ],
                    [
                        'soal' => 'Berdasarkan peta BAB UUD 1945 hasil amandemen, ketentuan mengenai Badan Pemeriksa Keuangan (BPK) diatur pada …',
                        'opsi' => [
                            'BAB VII B Pasal 22E',
                            'BAB VIII Pasal 23',
                            'BAB VIII A Pasal 23E, 23F, 23G',
                            'BAB IX Pasal 24',
                            'BAB IV (dihapus)',
                        ],
                        'kunci' => 'C',
                        'pembahasan' => 'BPK diatur pada BAB VIII A Pasal 23E, 23F, dan 23G UUD 1945.',
                    ],
                ],
                'tips' => 'Hafalkan trik urutan Pokok Pikiran Pembukaan UUD 1945 dengan angka: 3 - 5 - 4 - 1&2. Untuk BAB sisipan hasil amandemen, ingat pola "7A-7B-8A-9A-10A" (DPD, Pemilu, BPK, Wilayah Negara, HAM).',
            ],
        ];
    }
}
