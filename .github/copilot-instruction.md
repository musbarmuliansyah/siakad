# Token desain SIAKAD (dikunci)

Dokumen ini adalah satu-satunya sumber nilai visual. Dilarang menduplikasi
nilainya di dokumen lain atau di view.

Seluruh warna, font, ukuran teks, bobot huruf, radius, dan bayangan HANYA
boleh berasal dari token di bawah. Dilarang memakai warna bawaan Tailwind
(blue-500, indigo-600, dst.), nilai hex atau rgb di luar daftar ini, nilai
arbitrer seperti text-[15px] atau rounded-[10px], atau font selain yang
ditetapkan. Jika butuh nilai baru, berhenti dan tanyakan, jangan menambah
sendiri.

## Prinsip tampilan
- Hierarki dibentuk oleh jarak, ukuran, dan bobot huruf, bukan oleh kotak,
  garis tebal, atau warna latar.
- Satu-satunya pemisah adalah garis 1px berwarna border-default.
- Teks sekunder lebih kecil dan lebih redup dari teks utama. Angka penting
  adalah satu-satunya teks besar di dalam kartu.
- Sudut membulat dan ruang kosong lega. Kepadatan informasi datang dari
  tabel, bukan dari kartu yang dijejalkan.

## Font
- Satu keluarga: Inter (variable), self-hosted lewat paket npm
  @fontsource-variable/inter. Tanpa Google Fonts atau CDN.
- Fallback: ui-sans-serif, system-ui, "Segoe UI", Roboto, Arial, sans-serif
- Tidak ada font kedua. NIM, kode MK, dan angka memakai Inter dengan
  tabular-nums.
- Skala ukuran (hanya ini):

| Token        | Ukuran / tinggi baris | Penggunaan                                         |
|--------------|-----------------------|----------------------------------------------------|
| text-caption | 12px / 16px           | Keterangan, header kolom, badge, chip, baris kedua sel |
| text-body    | 13px / 20px           | Isi, tabel, input, tombol, judul kartu, item menu  |
| text-section | 14px / 20px           | Judul dialog dan judul bagian pada form            |
| text-page    | 16px / 24px           | Judul halaman (h1) di topbar                       |
| text-metric  | 28px / 36px           | Angka ringkasan pada kartu metrik                  |

- Bobot huruf: normal 400, medium 500, semibold 600. Tanpa bold 700 ke atas.
  - 400: isi dan keterangan
  - 500: judul kartu, label, item menu aktif, tombol, badge
  - 600: judul halaman, judul dialog, angka metrik
- Teks berbahasa Indonesia ditulis sentence case. Tanpa huruf kapital semua.

## Palet warna

Netral (permukaan, teks, border):

| Token          | Hex     | Penggunaan                                                           |
|----------------|---------|----------------------------------------------------------------------|
| surface-page   | #F8FAFC | Latar halaman, latar sidebar, header strip seksi, hover baris tabel  |
| surface-card   | #FFFFFF | Panel utama, kartu, dialog, input, item navigasi aktif               |
| surface-muted  | #F1F5F9 | Hover item menu, jalur progress bar, batang grafik non-aktif, avatar, area nonaktif |
| border-default | #E2E8F0 | Semua border dan pemisah                                             |
| border-strong  | #CBD5E1 | Border input saat hover                                              |
| text-primary   | #0F172A | Teks utama dan judul                                                 |
| text-secondary | #475569 | Teks pendukung, label, keterangan, ikon navigasi non-aktif           |
| text-muted     | #64748B | Placeholder dan teks nonaktif saja                                   |

Primer (satu-satunya warna aksen):

| Token       | Hex     | Penggunaan                                                       |
|-------------|---------|------------------------------------------------------------------|
| primary-50  | #EFF6FF | Baris atau chip terpilih                                         |
| primary-100 | #DBEAFE | Border pada elemen terpilih                                      |
| primary-500 | #3B82F6 | Cincin fokus (focus ring) saja                                   |
| primary-700 | #1E40AF | Hover tautan                                                     |
| primary-800 | #1E3A8A | Tombol utama, tautan, ikon navigasi aktif, isi progress bar, batang grafik terkini, badge hitungan notifikasi |
| primary-900 | #172554 | Hover tombol utama                                               |

Status (selalu dipasangkan dengan teks, tidak hanya warna):

| Status                              | Latar   | Teks    | Border  |
|-------------------------------------|---------|---------|---------|
| success (disetujui, lunas, aktif)   | #DCFCE7 | #166534 | #BBF7D0 |
| warning (menunggu, belum terdaftar) | #FEF9C3 | #854D0E | #FEF08A |
| danger (ditolak, menunggak, error)  | #FEE2E2 | #991B1B | #FECACA |
| neutral (nonaktif, draft, peran)    | #F1F5F9 | #475569 | #E2E8F0 |

Aturan pemakaian warna:
- Warna primer hanya untuk aksi utama, tautan, ikon navigasi aktif, dan data
  yang disorot. Tidak untuk dekorasi, latar seksi, atau judul.
- Satu halaman hanya boleh punya satu tombol primer. Aksi lain memakai tombol
  sekunder: latar surface-card, border border-default, teks text-primary.
- Tombol berbahaya (hapus, tolak): latar danger-text (#991B1B), teks putih.
- Warna status hanya untuk badge, pesan validasi, dan alert.
- Grafik dan visual data satu warna: data utama atau terkini primary-800,
  sisanya surface-muted. Dilarang grafik multiwarna.
- Tidak ada gradien dan tidak ada mode gelap pada tahap ini.

## Bentuk, bayangan, dan spasi

Radius (hanya ini):
- 8px (rounded-md): input, tombol, chip, item navigasi, item dropdown
- 12px (rounded-lg): kartu
- 16px (rounded-xl): panel utama aplikasi, dialog
- Penuh (rounded-full): badge, avatar, progress bar, badge hitungan

Bayangan (hanya ini):
- shadow-nav: item navigasi aktif saja
- shadow-overlay: dropdown dan dialog saja
- Kartu, tabel, dan tombol tidak memakai bayangan

Border selalu 1px solid border-default.

Spasi (kelipatan 4px):
- Padding kartu: 20px (desktop), 16px (mobile)
- Jarak antar kartu: 16px
- Padding konten halaman: 24px (desktop), 16px (mobile)
- Jarak panel utama dari tepi layar (desktop): 8px di atas, kanan, bawah

Ukuran komponen:
- Tinggi tombol dan input: 36px (desktop), 44px (mobile)
- Item navigasi: 36px. Topbar: 56px. Chip: 28px. Badge: 22px. Avatar: 32px.
- Header kolom tabel: 36px. Baris tabel: 44px (satu baris), 56px (dua baris).
- Sidebar: 240px, 64px saat diciutkan
- Ikon: Lucide 16px (14px di dalam chip dan badge), stroke 1.75

## Implementasi di resources/css/app.css (Tailwind v4)
```css
@import "tailwindcss";
@import "@fontsource-variable/inter";

@theme {
  --font-sans: "Inter Variable", ui-sans-serif, system-ui, "Segoe UI", Roboto, Arial, sans-serif;

  /* Hapus palet bawaan agar nilai di luar token tidak bisa dipakai */
  --color-*: initial;
  --color-white: #FFFFFF;
  --color-surface-page: #F8FAFC;
  --color-surface-card: #FFFFFF;
  --color-surface-muted: #F1F5F9;
  --color-border-default: #E2E8F0;
  --color-border-strong: #CBD5E1;
  --color-text-primary: #0F172A;
  --color-text-secondary: #475569;
  --color-text-muted: #64748B;

  --color-primary-50: #EFF6FF;
  --color-primary-100: #DBEAFE;
  --color-primary-500: #3B82F6;
  --color-primary-700: #1E40AF;
  --color-primary-800: #1E3A8A;
  --color-primary-900: #172554;

  --color-success-bg: #DCFCE7;
  --color-success-text: #166534;
  --color-success-border: #BBF7D0;
  --color-warning-bg: #FEF9C3;
  --color-warning-text: #854D0E;
  --color-warning-border: #FEF08A;
  --color-danger-bg: #FEE2E2;
  --color-danger-text: #991B1B;
  --color-danger-border: #FECACA;
  --color-neutral-bg: #F1F5F9;
  --color-neutral-text: #475569;
  --color-neutral-border: #E2E8F0;

  --text-*: initial;
  --text-caption: 0.75rem;
  --text-caption--line-height: 1rem;
  --text-body: 0.8125rem;
  --text-body--line-height: 1.25rem;
  --text-section: 0.875rem;
  --text-section--line-height: 1.25rem;
  --text-page: 1rem;
  --text-page--line-height: 1.5rem;
  --text-metric: 1.75rem;
  --text-metric--line-height: 2.25rem;

  --font-weight-*: initial;
  --font-weight-normal: 400;
  --font-weight-medium: 500;
  --font-weight-semibold: 600;

  --radius-*: initial;
  --radius-md: 8px;
  --radius-lg: 12px;
  --radius-xl: 16px;

  --shadow-*: initial;
  --shadow-nav: 0 1px 2px rgb(15 23 42 / 0.04);
  --shadow-overlay: 0 4px 12px rgb(15 23 42 / 0.08);
}

@layer base {
  *, ::after, ::before, ::backdrop, ::file-selector-button {
    border-color: var(--color-border-default);
  }
  body {
    @apply bg-surface-page text-text-primary font-sans text-body antialiased;
  }
  table, .tabular { font-variant-numeric: tabular-nums; }
}
```
Kelas yang boleh dipakai hanya turunan token, misalnya `bg-surface-card`,
`text-text-secondary`, `border-border-default`, `text-metric`,
`font-medium`, `rounded-lg`, `shadow-nav`.

## Pemeriksaan wajib sebelum setiap commit
Kedua perintah ini harus tidak mengeluarkan hasil apa pun:
```bash
grep -rnE '#[0-9A-Fa-f]{3,8}\b|rgb\(|hsl\(|\[#|text-\[|rounded-\[|shadow-\[' resources/views resources/js
grep -rnE '\b(bg|text|border|ring|fill|stroke|from|to|via)-(slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)-[0-9]' resources
```
Laporkan hasilnya pada deskripsi commit.