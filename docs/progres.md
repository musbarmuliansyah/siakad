# Catatan progres

## 7 Desember 2026 — Penyelarasan desain antarmuka

### Acuan dan temuan
- `docs/desain.md` menjadi sumber nilai visual utama karena dokumen tersebut menyatakan sebagai satu-satunya sumber token.
- `.github/copilot-instruction.md` masih memuat salinan aturan visual versi lama yang tidak sepenuhnya sama dengan desain terbaru. Nilai visual pada implementasi mengikuti `docs/desain.md`; aturan yang tidak bertentangan tetap dipertahankan.
- Rute admin menggunakan `resources/views/auth/admin-login.blade.php`. `resources/views/admin-login.blade.php` adalah tampilan lama yang tidak dirujuk rute dan berisi gaya serta font eksternal, sehingga dihapus agar tidak tertukar dengan halaman aktif.
- `resources/views/welcome.blade.php` dan `resources/views/siakad_portal.blade.php` adalah salinan portal uji lama yang tidak dirujuk rute. Keduanya memuat kelas warna lama dan form menuju endpoint yang tidak tersedia, sehingga dihapus.

### Perubahan
- Menyelaraskan token tipografi, bentuk, bayangan, navigasi, tabel, status, dan kontrol responsif di `resources/css/app.css`.
- Menata ulang badge status di dashboard dan memperbaiki susunan form modal pada layar sempit.
- Menjaga action form, nama field, route, percabangan Blade, dan alur JavaScript yang telah ada.
- Menyesuaikan halaman login dan login admin agar memakai komponen desain yang sama; font Inter tetap dimuat lokal.
- Tidak menambahkan tautan atau halaman akademik yang belum tersedia di sistem.

### Validasi
- `npm run build` berhasil.
- `php artisan view:clear` dan `php artisan view:cache` berhasil setelah pembersihan view.
- Kedua pemeriksaan wajib pada `docs/desain.md` tidak menemukan hasil di `resources/views`, `resources/js`, maupun seluruh `resources`.
- Browser: `/login` dan `/admin/login` mengembalikan halaman login; dashboard dan dialog tambah mahasiswa diuji di desktop serta mobile. Topbar tetap 56px, tombol/input 36px di desktop dan 44px di mobile, field dialog menjadi satu kolom di layar sempit, dan tidak ada overflow horizontal.

## 7 Desember 2026 — Pemisahan halaman menu dashboard

- Setiap item sidebar kini menuju URL dashboard tersendiri: beranda, mahasiswa, nilai, presensi, biometrik, serta menu admin.
- Dashboard hanya merender konten untuk menu aktif; judul halaman dan penanda navigasi ikut berubah.
- Aksi input nilai dan presensi ditempatkan pada halaman masing-masing. Aksi formulir tetap mengembalikan pengguna ke halaman asal.
- Halaman pengelola, permintaan reset, dan audit dibatasi untuk admin; permintaan reset tanpa antrean menampilkan keadaan kosong.
- `php artisan test --filter=DashboardNavigationTest` lulus (2 tes, 24 assertions). Kompilasi Blade dan uji klik navigasi browser juga berhasil.
- `php artisan test` menjalankan tes baru dengan sukses, tetapi tes contoh lama gagal karena mengharapkan `/` berstatus 200, sedangkan rute root yang sudah ada mengalihkan ke `/login` (302). Tes dan rute lama tersebut tidak diubah dalam pekerjaan ini.

## 7 Desember 2026 — Data demo dashboard

- `DatabaseSeeder` menyediakan 5 data mahasiswa, 8 nilai, 5 presensi, dan 5 akun pengelola agar semua menu terkait berisi contoh data.
- Data memakai `updateOrCreate`/`updateOrInsert` agar seeder aman dijalankan ulang; nilai akhir, grade, dan IPK dihitung sesuai bobot mata kuliah.
- Jalankan `php artisan db:seed` untuk mengisi database lokal. Kredensial tambahan hanya untuk demo dan harus diganti sebelum penggunaan produksi.
- `php artisan test --filter='DatabaseSeederTest|DashboardNavigationTest'` lulus (3 tes, 36 assertions).