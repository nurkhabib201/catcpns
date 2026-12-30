---
name: apple-tabler-ui
description: >-
  Panduan menerapkan tema Apple-inspired di atas Tabler UI sesuai DESIGN.md
  untuk halaman Simulasi CPNS (Landing, Auth, Dashboard, Paket, dan CAT Ujian).
---

# Apple-Inspired Tabler UI Skill

Gunakan skill ini setiap kali membuat atau memodifikasi tampilan Blade di proyek `simulasicpns` agar konsisten dengan [DESIGN.md](../../../DESIGN.md).

## Aturan Utama

1. **Selalu muat stylesheet tema**
   Pastikan `layouts/app.blade.php` dan `layouts/guest.blade.php` memuat:
   `<link rel="stylesheet" href="{{ asset('css/apple-theme.css') }}" />`
   setelah CSS Tabler UI.

2. **Permukaan & Latar Belakang**
   - Latar halaman menggunakan `--apple-bg` (`#F5F5F7`), bukan putih polos untuk area dashboard/paket.
   - Kartu menggunakan class standar `.card` (otomatis mendapat `border-radius: 18px`, hairline border, dan shadow lembut).
   - Navbar menggunakan `.apple-navbar` dengan efek frosted glass (`backdrop-filter: blur(20px)`).

3. **Navigasi Kategori (TWK / TIU / TKP)**
   - Gunakan `.apple-segmented` untuk tab kategori agar tampil seperti Segmented Control macOS/iOS.
   - Warna kategori konsisten: TWK (`azure`/`#007AFF`), TIU (`indigo`/`#5856D6`), TKP (`teal`/`#00A896`).

4. **Halaman Ujian CAT**
   - Timer menggunakan `.apple-timer` dengan `tabular-nums`.
   - Opsi jawaban menggunakan `.option-card` dengan `border-radius: 14px`.
   - Hindari clutter visual: fokuskan perhatian peserta pada teks soal dan 5 opsi jawaban.
