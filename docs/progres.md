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