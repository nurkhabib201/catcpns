# DESIGN.md — Apple-Inspired Tabler UI System (CATCPNS)

## 1. Design Philosophy
Sistem desain ini memadukan **Apple Human Interface Guidelines (Clarity, Deference, Depth)** dengan komponen **Tabler UI** sehingga pengalaman latihan CAT CPNS terasa bersih, fokus, tenang, dan modern.

- **Clarity**: Tipografi tegas dengan kontras tinggi (`#1D1D1F` di atas `#FFFFFF` / `#F5F5F7`), hirarki angka skor dan timer menggunakan `tabular-nums`.
- **Deference**: Permukaan kartu berwarna putih bersih dengan garis batas tipis (*hairline border*) `rgba(0, 0, 0, 0.06)`, memberi ruang penuh bagi teks soal dan pembahasan.
- **Depth**: Navbar *frosted glass* (`backdrop-filter: saturate(180%) blur(20px)`), bayangan lembut terdifusi, serta transisi halus saat hover atau memilih jawaban.

---

## 2. Color Tokens

| Token | Value | Usage |
| :--- | :--- | :--- |
| `--apple-bg` | `#F5F5F7` | Latar belakang halaman utama |
| `--apple-surface` | `#FFFFFF` | Kartu soal, paket, dashboard, modal |
| `--apple-glass` | `rgba(255, 255, 255, 0.78)` | Navbar sticky & header ujian |
| `--apple-border` | `rgba(0, 0, 0, 0.07)` | Garis batas kartu & pembatas |
| `--apple-text` | `#1D1D1F` | Teks utama & judul |
| `--apple-text-secondary` | `#6E6E73` | Subjudul, metadata, keterangan |
| `--apple-blue` | `#007AFF` | Aksi utama, fokus aktif, kategori **TWK** |
| `--apple-indigo` | `#5856D6` | Kategori **TIU** |
| `--apple-teal` | `#00A896` | Kategori **TKP** |
| `--apple-green` | `#34C759` | Lulus ambang batas, jawaban benar |
| `--apple-orange` | `#FF9500` | Status ragu-ragu, peringatan |
| `--apple-red` | `#FF3B30` | Belum lulus ambang batas, aksi hapus/selesai |

---

## 3. Typography
- **Font Stack**: `-apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Inter", system-ui, sans-serif`
- **Headings**: `letter-spacing: -0.025em`, `font-weight: 700`
- **Timers & Scores**: `font-variant-numeric: tabular-nums` agar angka tidak bergeser saat timer berjalan.

---

## 4. Shape, Elevation & Components
- **Cards**: `border-radius: 18px`, `border: 1px solid var(--apple-border)`, `box-shadow: 0 2px 16px rgba(0, 0, 0, 0.035)`.
- **Interactive Cards**: `transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease`, hover mengangkat `-2px`.
- **Segmented Control** (Tab TWK / TIU / TKP): Container `background: rgba(118, 118, 128, 0.12)`, `border-radius: 12px`, `padding: 4px`; item aktif berlatar `#FFFFFF` dengan `box-shadow: 0 2px 6px rgba(0,0,0,0.08)`.
- **Buttons**:
  - Primary / CTA Landing: `border-radius: 980px` (pill) atau `12px` pada tombol form/aplikasi.
  - Focus Ring: `0 0 0 4px rgba(0, 122, 255, 0.18)`.
- **Exam Option Cards**: `border-radius: 14px`, padding nyaman, state terpilih dengan border `#007AFF` dan tint `rgba(0, 122, 255, 0.07)`.
- **CAT Number Grid**: Tombol bulat-kotak `40x40px` (`border-radius: 11px`), status warna jelas (Hijau = dijawab, Oranye = ragu-ragu, Abu-abu = belum).

---
## Update Gen Z (2026-12-30)
Tema `public/css/genz-theme.css` menimpa token di atas: ink gelap `#10101c`,
gradien indigo-violet-pink, aksen lime/teal, font Plus Jakarta Sans, kartu
radius 20px, tombol pill, sidebar gelap, hero mesh-gradient, auth gelap.
Teks landing dipangkas singkat, responsif HP, `prefers-reduced-motion` dihormati.
