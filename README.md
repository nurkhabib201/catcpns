# CATCPNS

Latihan CAT SKD CPNS: TWK, TIU, TKP, SKD gabungan. Laravel 12 + MySQL.

> Nama tampil aplikasi: **CATCPNS**. Nama folder XAMPP boleh tetap
> `simulasicpns` (alamat `http://localhost/simulasicpns` tidak berubah);
> kalau `.env` lama masih `APP_NAME="Simulasi CPNS"`, ganti jadi
> `APP_NAME="CATCPNS"`.

## Buka langsung di XAMPP (tanpa `php artisan serve`)

1. Taruh folder proyek di `D:\xampp\htdocs\simulasicpns`.
2. Nyalakan **Apache** + **MySQL** di XAMPP.
3. Sekali saja di folder proyek:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

4. Di `.env` sesuaikan database, lalu:

   ```env
   APP_URL=http://localhost/simulasicpns
   ```

5. Buka **http://localhost/simulasicpns** — langsung jalan, tanpa `php artisan serve`.

Syarat Apache: modul `mod_rewrite` aktif dan `AllowOverride All` untuk folder
`htdocs` (bawaan XAMPP biasanya sudah begitu). `.htaccess` di root meneruskan
request ke Laravel dan aset ke `public/`, sekaligus memblokir `.env` dan
folder internal.

## Production

Cara paling aman: **document root domain diarahkan ke folder `public/`**.
Kalau hosting tidak bisa, root `.htaccess` + `index.php` di proyek ini tetap
menjalankan aplikasi dari folder proyek dan memblokir file sensitif.

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate   # hanya sekali, jangan diganti setelah live
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

`.env` production:

```env
APP_NAME="CATCPNS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainkamu.id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=rahasia
SESSION_SECURE_COOKIE=true
```

- Folder `storage/` dan `bootstrap/cache/` harus bisa ditulis web server.
- Jangan commit/upload `.env`. Akun demo hanya tampil saat `APP_ENV=local`;
  ganti/hapus akun demo sebelum live.
- Update berikutnya: upload file baru, jalankan `php artisan migrate --force`,
  lalu ulangi tiga perintah `*:cache` di atas.

## Semua gratis + iklan tiap 20 soal

Semua paket dan fitur gratis untuk peserta yang login. Tidak ada checkout,
upgrade, atau paket berbayar. Pendapatan dari Google AdSense: iklan tampil
setelah soal ke-20, 40, 60, dan seterusnya (tryout 110 soal = sekitar
5 iklan), bisa ditutup untuk lanjut, dan timer ujian berhenti selama
iklan tampil (maksimal 3 menit per jeda). Frekuensi bisa diubah Admin
(5–100 soal). Iklan tambahan ada di landing, dashboard, dan halaman
hasil. Donasi tidak popup: cukup menu Donasi dan ajakan kecil yang bisa
ditutup di halaman hasil.

Aktifkan AdSense setelah domain production disetujui Google:

1. Daftar di Google AdSense, tambahkan domain production, tunggu disetujui.
2. Buat unit iklan Display, salin Client ID (`ca-pub-...`) dan Slot ID.
3. Isi Client ID + Slot ujian di **Admin → Pengaturan Integrasi → Google
   AdSense** (bukan `.env`). Slot landing/dashboard/hasil boleh diisi
   unit sendiri, kosong berarti memakai slot ujian.

Selama ID kosong: di lokal tampil contoh ruang iklan, di production tidak ada
kotak kosong dan ujian berjalan tanpa jeda iklan. Jangan klik iklan sendiri
atau menyuruh peserta mengklik iklan.

## Donasi (link manual + QRIS Sumopod)

Halaman **`/donasi`** bisa dibuka di luar login maupun di dalam login
(menu Donasi di landing dan sidebar peserta/admin). Semua fitur tetap
gratis; donasi sukarela, tidak membuka fitur khusus.

**Link manual (tulis sendiri):** login admin → **Pengaturan & Sistem →
Pengaturan Donasi** → isi link donasi + pesan → Simpan. Tombol
"Buka Link Donasi" membuka link itu. Link kosong = tampil
"Donasi belum dibuka".

**QRIS Sumopod (opsional):** nominal bebas mulai Rp1.000, payment link
dibuat server-side, status lunas masuk lewat webhook terverifikasi
(token `X-Webhook-Token` dan/atau signature Svix). Mode, API key, dan
token/secret webhook dipasang di **Admin -> Pengaturan Integrasi ->
Sumopod**; jangan taruh API key di frontend/GitHub/chat.

Selama API key kosong, QRIS tampil "belum aktif" dan link manual tetap
jalan. Setelah tes sandbox beres, ganti mode ke Live + API key live di
Pengaturan Integrasi.

### Subdomain + akun Sumopod domain utama: bisa diikutkan

CATCPNS di **catcpns.mikaylatech.web.id** bisa memakai akun Sumopod yang
sama dengan domain terdaftar **mikaylatech.web.id** — tidak perlu akun
baru. API key yang sama dipasang di Pengaturan Integrasi subdomain.

**Webhook sudah ada di `mikaylatech.web.id/webhook`? Jangan ditimpa.**
Order donasi CATCPNS selalu berawalan `CATCPNS-DONASI-`, jadi satu webhook
pusat bisa memilah berdasarkan prefix itu. Dua pilihan:

1. **Webhook kedua (paling simpel bila Sumopod mengizinkan):** tambahkan
   `https://catcpns.mikaylatech.web.id/donasi/webhook` sebagai webhook
   tambahan, webhook lama tidak disentuh.
2. **Router pusat (bila webhook hanya satu):** URL terdaftar di Sumopod
   tetap `https://mikaylatech.web.id/webhook`, tapi handler di alamat itu
   diganti contoh router di `docs/examples/` (`webhook-router.php` atau
   `webhook-router.mjs`). Router meneruskan body + header token/Svix apa
   adanya: order `CATCPNS-*` ke
   `https://catcpns.mikaylatech.web.id/donasi/webhook`, sisanya (POS dll)
   ke handler lama yang dipindah ke URL internal, mis.
   `https://mikaylatech.web.id/webhook-pos` (atur `POS_WEBHOOK_URL`).
   Event `payment.test` diteruskan ke keduanya. Verifikasi token/signature
   tetap dilakukan masing-masing aplikasi tujuan; token di Pengaturan Integrasi CATCPNS
   harus sama dengan token webhook Sumopod yang sudah ada.

Return URL otomatis memakai subdomain:
`https://catcpns.mikaylatech.web.id/donasi?status=terima-kasih`
(diatur aplikasi, pastikan `APP_URL` subdomain benar).

**Bila webhook telat:** halaman terima kasih mengecek status otomatis
tiap 5 detik dan ada tombol **Cek Status** manual. Sumopod tidak punya
API cek status pembayaran, jadi status hanya berubah saat webhook masuk
— bila sudah bayar tapi status belum berubah, kirim ulang webhook dari
tab Webhooks di dashboard Sumopod, atau admin cek pembayaran masuk di
dashboard Sumopod lalu klik **Tandai Lunas** di Pengaturan Donasi.

## Login Google, Cloudflare, dan Biometrik (Setting Admin, bukan .env)

Semua aturan integrasi dipasang dari **Admin → Pengaturan & Sistem →
Pengaturan Integrasi**: Google, Cloudflare Turnstile, Sumopod, AdSense,
donasi, biometrik/passkey, dan SMTP email reset password. `.env` hanya untuk `APP_KEY` dan database
dasar Laravel. Secret (Google Client Secret, Turnstile Secret, API key
dan token Sumopod, password SMTP) tersimpan **terenkripsi** di database (Crypt/APP_KEY),
hanya bisa diisi role Admin, field-nya masked, dan **tidak pernah
ditampilkan utuh lagi** setelah disimpan (kosongkan = tetap pakai yang
tersimpan). Secret tidak masuk log dan dikecualikan dari file backup;
setelah restore backup, pasang ulang secret di Pengaturan Integrasi.
Jangan ganti `APP_KEY` sembarangan: secret lama tidak bisa dibuka lagi.

**Login Google:** Google Cloud Console → OAuth consent screen (External)
→ Credentials → OAuth Client ID tipe **Web application** → Authorized
redirect URI persis
`https://catcpns.mikaylatech.web.id/auth/google/callback` → salin Client
ID + Client Secret ke Pengaturan Integrasi. Selama kosong, tombol Google
tampil "belum aktif". Akun hanya ditautkan/dibuat bila email Google
terverifikasi.

**Cloudflare Turnstile:** dashboard Cloudflare → Turnstile → tambah
widget untuk `catcpns.mikaylatech.web.id` → salin Site Key + Secret Key
ke Pengaturan Integrasi. Aktif di login, daftar, lupa/reset password,
dan donasi publik. Selama Site Key kosong, form jalan tanpa captcha;
di XAMPP lokal tampil kotak jujur "Captcha Cloudflare belum aktif —
isi Site Key di Admin" agar kelihatan tempatnya, sedangkan di
production kotak itu disembunyikan. Begitu Site Key diisi, widget
Turnstile asli tampil di login, daftar, dan lupa/reset password.

**Biometrik / Passkey (login 1 klik):** atur aktif/nonaktif, RP ID
(`catcpns.mikaylatech.web.id`), dan nama aplikasi di Pengaturan
Integrasi. Tiap peserta mengaktifkan di **Pengaturan Akun** masing-masing
(tombol "Aktifkan Biometrik di Perangkat Ini"), lalu login berikutnya
cukup tombol sidik jari **Masuk Biometrik** di bawah tombol Masuk +
sidik jari/wajah/PIN perangkat.
Wajib HTTPS production (localhost boleh untuk tes) dan browser/perangkat
yang mendukung passkey; bila tidak mendukung, tombol nonaktif jujur.
Jalankan `php artisan migrate --force` sekali untuk tabel passkey.

**Email / SMTP lupa password:** isi kartu **Email / SMTP Reset Password**
di Pengaturan Integrasi: host, port, enkripsi, username, password/app
password, email pengirim (From), dan nama pengirim. Contoh Gmail:
host `smtp.gmail.com`, port `587`, enkripsi TLS, username alamat Gmail,
password memakai **App Password** Google (bukan password akun). Selama
SMTP kosong, halaman lupa password jujur menampilkan "Email reset belum
aktif" dan tidak pura-pura mengirim. Setelah terisi, tombol
**Kirim Link Reset** mengirim link reset ke email peserta.


## Upload ke VPS: catcpns.mikaylatech.web.id

1. **DNS:** buat record `A` `catcpns` → IP VPS (atau `CNAME` ke domain
   utama). Tunggu propagasi.
2. **Upload:** salin folder proyek ke VPS, misal
   `/var/www/catcpns` (tanpa `.env` lokal, `vendor`, `node_modules`).
3. **Dependency + .env production:**

   ```bash
   cd /var/www/catcpns
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```

   ```env
   APP_NAME="CATCPNS"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://catcpns.mikaylatech.web.id
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=catcpns
   DB_USERNAME=user_database
   DB_PASSWORD=<redacted>
   SESSION_SECURE_COOKIE=true
   ```

4. **Database + izin folder:**

   ```bash
   php artisan migrate --force
   php artisan storage:link
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 775 storage bootstrap/cache
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Web server — document root ke `public/`:**

   Nginx (`/etc/nginx/sites-available/catcpns`):

   ```nginx
   server {
       listen 80;
       server_name catcpns.mikaylatech.web.id;
       root /var/www/catcpns/public;
       index index.php;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/run/php/php8.2-fpm.sock; # sesuaikan versi PHP
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

   ```bash
   sudo ln -s /etc/nginx/sites-available/catcpns /etc/nginx/sites-enabled/
   sudo nginx -t && sudo systemctl reload nginx
   ```

   Apache (alternatif): `DocumentRoot /var/www/catcpns/public` dengan
   `AllowOverride All`, aktifkan `mod_rewrite`, lalu reload Apache.

6. **SSL gratis:**

   ```bash
   sudo certbot --nginx -d catcpns.mikaylatech.web.id
   # Apache: sudo certbot --apache -d catcpns.mikaylatech.web.id
   ```

7. **Sumopod:** webhook lama `https://mikaylatech.web.id/webhook` jangan
   ditimpa. Tambahkan webhook kedua
   `https://catcpns.mikaylatech.web.id/donasi/webhook` bila Sumopod
   mengizinkan, atau pasang router pusat `docs/examples/webhook-router.*`
   di handler `/webhook` domain utama (handler lama dipindah ke URL
   internal, mis. `/webhook-pos`). Salin token webhook yang sudah ada ke
   Admin → Pengaturan Integrasi → Sumopod,
   lalu tes donasi nominal kecil dan cek status berubah jadi Lunas di
   admin → Pengaturan Donasi. Tes juga pembayaran POS lama tetap masuk.

Update berikutnya: upload file baru, `composer install --no-dev`,
`php artisan migrate --force`, ulangi tiga `*:cache`, reload PHP-FPM
bila perlu. Ganti/hapus akun demo sebelum live.


## Statistik Pengunjung & Akun

Footer publik menampilkan **Pengunjung Hari ini / Bulan ini / Tahun ini**.
Angkanya saling terkait: pengunjung hari ini ikut menambah bulan ini dan
tahun ini. Satu orang dihitung satu kali per hari (hash IP + browser,
IP mentah tidak disimpan; bot/crawler umum, aset, API, dan webhook tidak
dihitung).

Dashboard Admin menampilkan pengunjung hari/bulan/tahun/total, peserta yang
daftar hari/bulan/tahun ini, total akun, serta jumlah akun peserta dan Admin.

Setelah upload versi ini, jalankan sekali:

```bash
php artisan migrate --force
```

Migrasi membuat tabel `visitor_visits`. Sebelum migrasi dijalankan halaman
tetap bisa dibuka dan angka pengunjung tampil 0.

## Dashboard Keamanan Admin

**Admin → Dashboard Keamanan** menampilkan kejadian hari ini, grafik 7 hari,
jenis serangan, waktu, IP masked (hash, bukan IP mentah), endpoint, dan
status diblokir: DDoS/lonjakan request, CSRF/XSRF, SQL injection, XSS,
path traversal/LFI, command injection, SSRF, upload berbahaya, brute force
login, integritas file/ransomware, serta percobaan bobol QRIS (webhook palsu,
signature/token gagal, order tidak cocok, nominal diubah, replay, dan ubah
status dari browser).

Aturan diatur Admin: batas request/menit, durasi blokir IP, banned login bila
gagal **lebih dari 5x** (default) selama **15 menit** (default), berlaku
password, Google, dan passkey/biometrik. Admin bisa membuka banned.
Query memakai Eloquent/parameterized; nominal QRIS disimpan server dan webhook
Sumopod wajib token/signature cocok. Webhook Sumopod sah tidak diblokir
rate-limit. Integritas file inti dipantau hash-nya dan upload executable
diberi alert tanpa dihapus otomatis; perbarui baseline hanya setelah update
resmi. Rate limit aplikasi bukan pengganti Cloudflare/firewall VPS untuk
DDoS besar.

Setelah upload versi ini jalankan `php artisan migrate --force` sekali
(tabel `login_lockouts`, `file_integrity_baselines`, kolom hash keamanan).

## Undian soal anti-berulang

Mulai ujian tidak lagi memakai soal tetap dari paket yang dipilih. Soal
diundi acak dari seluruh bank soal: SKD gabungan 110 soal dengan komposisi
TWK 30, TIU 35, TKP 45; paket kategori tunggal diundi dari bank kategori
itu sejumlah soal paketnya. Dalam satu sesi teks soal tidak berulang
(dedupe teks ternormalisasi, jadi salinan teks yang sama di paket lain
tidak ikut dua kali), dan soal yang belum pernah dilihat peserta
didahulukan — soal lama hanya dipakai lagi bila stok soal unik yang belum
dilihat sudah habis. Urutan tampil sesi disimpan di kolom
`exam_answers.position`; sesi lama tanpa position tetap bisa dibuka.

Catatan stok: jumlah baris bank soal besar, tetapi teks uniknya jauh lebih
sedikit (template seeder dipakai ulang antar-paket, terutama TKP). Bila
teks unik satu kategori tidak cukup untuk kuota, sisa kuota diisi salinan
teks secara bergiliran agar jumlah soal tetap utuh. Menambah soal berteks
baru di Bank Soal akan langsung memperbanyak variasi undian.

Untuk itu tersedia `UniqueQuestionBankSeeder`: menambah 1.350 soal TKP,
450 soal TKP gaya pendek (stem 1-2 kalimat pola bank soal TKP klasik:
integritas/antikorupsi, profesionalisme/kepemimpinan/pelayanan, dan
pengembangan diri/sosial/keuangan pribadi), 360 soal TKP gaya pendek
jejaring kerja/komunikasi/konflik/empati tim dan pelayanan publik, dan
930 soal TWK, 450 soal TWK gaya skenario-analisis (stem situasi
nyata 2-3 kalimat, opsi berupa kesimpulan/analisis paling
komprehensif), dan 700 soal TIU verbal & logika (sinonim, antonim,
analogi kata, negasi/silogisme, penalaran analitis, deret
angka/huruf), dan 900 soal HOTS tingkat lanjut (TWK/TIU/TKP masing-masing 300: skenario multi-langkah analisis pasal/nilai, numerik & logika kompleks, dilema dua nilai baik bertabrakan) berteks unik (data di
`database/seeders/data/unique_tkp.json`, `unique_tkp_pendek.json`,
`unique_tkp_jejaring.json`, `unique_twk.json`,
`unique_twk_skenario.json`, `unique_tiu_verbal.json`,
`unique_twk_hots.json`, `unique_tiu_hots.json`, dan
`unique_tkp_hots.json`), cukup untuk ±54 tryout gabungan tanpa
pengulangan TKP. Soal disimpan di
paket bank internal bernomor 241 ke atas dengan `is_active=false`,
sehingga tidak tampil di daftar paket peserta dan tidak bisa dimulai
langsung, tetapi tetap ikut terundi. Total stok teks unik sesudah
seeder ini: TWK 1.716, TIU 2.244, TKP 2.473.

Setelah upload versi ini jalankan sekali:

```bash
php artisan migrate --force   # menambah kolom exam_answers.position
php artisan db:seed --class=UniqueQuestionBankSeeder --force
```

Seeder bank soal unik bersifat idempoten (aman dijalankan berulang, tidak
menggandakan soal) dan juga ikut berjalan lewat `DatabaseSeeder`.

## Materi Belajar & Tryout Kedinasan

Menu **Materi** di navbar (dropdown) dan sidebar peserta membuka halaman
materi publik: `/materi`, `/materi/twk`, `/materi/tiu`, `/materi/tkp`,
`/materi/kedinasan`, dan `/materi/lainnya`. Materi ditulis lengkap dan
detail mengikuti kisi-kisi SKD: TWK 17 bab (empat konsensus kebangsaan,
Pancasila, lambang negara Garuda, UUD 1945, NKRI, Bhinneka Tunggal Ika,
lembaga negara, demokrasi, sejarah, bela negara, nasionalisme, integritas,
bahasa negara), TIU 13 bab (verbal, numerik, logika, figural), TKP 10 bab
(enam aspek resmi: pelayanan publik, jejaring kerja, sosial budaya,
adaptasi TIK, profesionalisme, anti radikalisme, plus integritas dan
strategi skor), Kedinasan 4 bab, Lainnya 2 bab. Setiap bab berisi
penjelasan panjang per subbab, tabel ringkasan, gambar/diagram
(`public/images/materi/`), poin penting, jebakan ujian, minimal dua contoh
soal berpembahasan, dan tips. Data bab TWK/TIU/TKP ada di
`app/Support/Materi/{Twk,Tiu,Tkp}Materi.php`; kategori dan bab kedinasan/
lainnya di `app/Support/MateriContent.php`. Menambah bab cukup menambah
elemen array bab; menambah kategori baru cukup menambah data kategori +
route. Di HP bab tampil bisa dilipat/buka-tutup dan tabel bisa digeser
menyamping. Hero landing dan halaman materi menampilkan gambar ASN
berseragam KORPRI (`public/images/asn-korpri.webp`).

**Tryout Kedinasan** (5 paket, kategori `KEDINASAN`) hanya tampil dan bisa
dikerjakan setelah login di tab "Tryout Kedinasan" daftar paket. Komposisi
sama SKD: TWK 30, TIU 35, TKP 45, 100 menit, passing grade 311
(TWK 65, TIU 80, TKP 166), undian acak anti-berulang dari bank yang sama.
Paket dibuat seeder idempoten, jalankan sekali setelah upload:

```bash
php artisan db:seed --class=KedinasanPackageSeeder --force
```


## Artikel

Fitur artikel publik untuk menarik pengunjung di luar simulasi CAT:
info CPNS, tips SKD, karier ASN, info kampus, beasiswa, peluang kerja,
teknologi & AI, tips & trik, motivasi, dan kisah inspiratif.

- Publik: `/artikel`, `/artikel/kategori/{slug}`, `/artikel/{slug}`,
  dan `/sitemap.xml` (termasuk artikel terbit). Hanya artikel berstatus
  terbit dengan tanggal terbit yang sudah lewat yang tampil.
- Admin: menu **Artikel** di sidebar — *Semua Artikel*, *Tulis Artikel*,
  *Kategori Artikel*. Admin bisa membuat/mengubah/menghapus artikel dan
  kategori, mengatur status draft/terbit/terjadwal, artikel unggulan,
  gambar sampul, dan meta SEO. Kategori yang masih memiliki artikel
  tidak bisa dihapus.

Setelah upload versi ini, jalankan sekali:

```bash
php artisan migrate --force
php artisan storage:link   # untuk gambar sampul artikel
php artisan db:seed --class=ArticleSeeder --force
```

Seeder bersifat idempoten (aman dijalankan berulang): membuat 12 kategori
dan 8 artikel contoh orisinal. `php artisan migrate --seed` juga menjalankan
seeder artikel lewat `DatabaseSeeder`. Sebelum migrasi dijalankan, halaman
depan tetap bisa dibuka (section artikel disembunyikan otomatis).

Isi artikel mendukung format sederhana: baris kosong = paragraf baru,
`## Subjudul`, `- butir daftar`, `**tebal**`. HTML mentah di-escape
demi keamanan.
