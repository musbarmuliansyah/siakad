## Token desain (dikunci, dilarang menambah atau mengubah)

Seluruh warna dan font HANYA boleh berasal dari token di bawah. Dilarang
memakai warna bawaan Tailwind (blue-500, indigo-600, dst.), nilai hex di
luar daftar ini, atau font selain yang ditetapkan. Jika butuh nilai baru,
berhenti dan tanyakan, jangan menambah sendiri.

### Font
- Satu keluarga: Inter (variable), self-hosted lewat paket npm
  @fontsource-variable/inter, diimpor di resources/js/app.js atau app.css.
  Tanpa Google Fonts atau CDN.
- Fallback: ui-sans-serif, system-ui, "Segoe UI", Roboto, Arial, sans-serif
- Tidak ada font kedua (tanpa serif, tanpa monospace dekoratif). NIM, kode MK,
  dan angka tabel memakai Inter dengan tabular-nums.
- Skala ukuran (hanya ini):
  - Teks isi dan tabel: 14px / line-height 20px, weight 400
  - Teks kecil (keterangan, label tabel): 12px / 16px, weight 500
  - Judul seksi: 16px / 24px, weight 600
  - Judul halaman: 20px / 28px, weight 600
  - Angka ringkasan (IPK, SKS): 24px / 32px, weight 600
- Weight yang boleh dipakai: 400, 500, 600. Tanpa bold 700 atau lebih.

### Palet warna

Netral (permukaan, teks, border):
| Token             | Hex     | Penggunaan                              |
|-------------------|---------|-----------------------------------------|
| surface-page      | #F8FAFC | Latar halaman                           |
| surface-card      | #FFFFFF | Kartu, tabel, dialog, input             |
| surface-muted     | #F1F5F9 | Header tabel, baris hover, area nonaktif|
| border-default    | #E2E8F0 | Border kartu, tabel, input              |
| border-strong     | #CBD5E1 | Border input saat hover                 |
| text-primary      | #0F172A | Teks utama dan judul                    |
| text-secondary    | #475569 | Teks pendukung, label                   |
| text-muted        | #64748B | Placeholder dan teks nonaktif saja      |

Primer (satu-satunya warna aksen):
| Token        | Hex     | Penggunaan                                  |
|--------------|---------|---------------------------------------------|
| primary-50   | #EFF6FF | Latar item sidebar aktif, baris terpilih    |
| primary-100  | #DBEAFE | Border pada elemen terpilih                 |
| primary-500  | #3B82F6 | Cincin fokus (focus ring) saja              |
| primary-700  | #1E40AF | Hover tautan                                |
| primary-800  | #1E3A8A | Tombol utama, tautan, teks item aktif       |
| primary-900  | #172554 | Hover tombol utama                          |

Status (selalu dipasangkan dengan teks, tidak hanya warna):
| Status          | Latar    | Teks     | Border   |
|-----------------|----------|----------|----------|
| success (disetujui, lunas) | #DCFCE7 | #166534 | #BBF7D0 |
| warning (menunggu)         | #FEF9C3 | #854D0E | #FEF08A |
| danger (ditolak, menunggak, error) | #FEE2E2 | #991B1B | #FECACA |
| neutral (nonaktif, draft)  | #F1F5F9 | #475569 | #E2E8F0 |

Aturan pemakaian warna:
- Warna primer hanya untuk aksi utama, tautan, dan status terpilih. Tidak
  untuk dekorasi, latar seksi, atau judul.
- Satu halaman hanya boleh punya satu tombol primer. Aksi lain memakai tombol
  sekunder: latar surface-card, border border-default, teks text-primary.
- Tombol berbahaya (hapus, tolak): latar danger-text (#991B1B), teks putih.
- Warna status hanya untuk badge, pesan validasi, dan alert. Tidak untuk
  dekorasi.
- Tidak ada mode gelap pada tahap ini.

### Bentuk dan spasi
- Radius: 6px (input, tombol, badge), 8px (kartu, dialog). Tidak ada nilai lain.
- Bayangan: tidak dipakai, kecuali dialog dan dropdown yang boleh memakai
  0 4px 12px rgba(15, 23, 42, 0.08)
- Border selalu 1px solid border-default
- Skala spasi kelipatan 4px. Padding kartu 16px (mobile) dan 24px (desktop).
- Tinggi kontrol (input, tombol): 36px desktop, 44px mobile

### Implementasi di resources/css/app.css (Tailwind v4)
```css
@import "tailwindcss";
@import "@fontsource-variable/inter";

@theme {
  --font-sans: "Inter Variable", ui-sans-serif, system-ui, "Segoe UI", Roboto, Arial, sans-serif;

  /* Hapus seluruh palet bawaan agar warna di luar token tidak bisa dipakai */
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

  --radius-sm: 6px;
  --radius-md: 8px;
}

@layer base {
  body {
    @apply bg-surface-page text-text-primary font-sans text-sm;
  }
  table, .tabular { font-variant-numeric: tabular-nums; }
}
```
Dengan `--color-*: initial`, kelas seperti `bg-blue-500` tidak akan
menghasilkan apa pun, sehingga pelanggaran mudah terdeteksi. Gunakan hanya
kelas turunan token, misalnya `bg-primary-800`, `text-text-secondary`,
`border-border-default`, `bg-success-bg text-success-text`.