<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD Aman - Dashboard Uji Keamanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="mb-3">Portal Uji Keamanan Sistem Akademik (SIAKAD)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <!-- POIN 5: KRIPTOGRAFI (Registrasi dengan Hashing & AES-256) -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Poin 5: Registrasi Mahasiswa (Argon2id + AES-256)</div>
                <div class="card-body">
                    <form action="/register-mhs" method="POST">
                        @csrf
                        <input type="text" name="name" class="form-control mb-2" placeholder="Nama Lengkap" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                        <input type="text" name="nim" class="form-control mb-2" placeholder="NIM (Contoh: 220101)" required>
                        <input type="text" name="nik" class="form-control mb-2" placeholder="NIK (Akan dienkripsi AES-256)" required>
                        <button class="btn btn-primary w-100">Simpan Data Terenkripsi</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- POIN 1, 2, 3, 4: UJI AKSES & KEAMANAN -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-dark text-white">Uji Poin 1, 3, & 4</div>
                <div class="card-body d-grid gap-2">
                    <a href="/biometric-login" class="btn btn-info text-white">Poin 4: Buka Login Biometrik Wajah</a>
                    <a href="/dosen/input-nilai" class="btn btn-danger">Poin 1: Uji Coba Akses Halaman Dosen (403 Forbidden)</a>
                    <form action="/test-rate-limit" method="POST">
                        @csrf
                        <button class="btn btn-warning w-100">Poin 3: Klik >5x untuk Uji Availability (429 Too Many Requests)</button>
                    </form>
                </div>
            </div>

            <!-- POIN 2: INTEGRITY (Update IPK + Audit Log) -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Poin 2: Update IPK (Tercatat di Audit Log)</div>
                <div class="card-body">
                    <form action="/update-ipk/1" method="POST">
                        @csrf
                        <input type="text" name="ipk_baru" class="form-control mb-2" placeholder="Masukkan IPK Baru (misal: 3.85)" required>
                        <button class="btn btn-success w-100">Update IPK Mahasiswa ID #1</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL AUDIT LOG (POIN 2) -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-secondary text-white">Riwayat Audit Log (Bukti Poin 2: Integrity)</div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aksi</th>
                        <th>IPK Lama</th>
                        <th>IPK Baru</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->created_at }}</td>
                        <td>{{ $log->aksi }}</td>
                        <td>{{ $log->data_lama }}</td>
                        <td>{{ $log->data_baru }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>