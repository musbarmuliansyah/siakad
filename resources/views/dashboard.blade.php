<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - SIAKAD Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800">

    <!-- Navbar -->
    <nav class="bg-slate-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-xl font-bold tracking-tight">SIAKAD<span class="text-blue-400">.ac.id</span></span>
                <span class="hidden sm:inline-block text-xs bg-slate-800 border border-slate-700 px-2.5 py-1 rounded-md text-slate-300">
                    Portal Akademik Terpadu
                </span>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" onclick="openRegisterFaceModal()"
                    class="bg-indigo-600 hover:bg-indigo-700 text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center gap-1.5">
                    <span>📷</span> {{ $user->face_descriptor ? 'Perbarui Wajah' : 'Daftarkan Wajah' }}
                </button>

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold leading-none">{{ $user->name }}</p>
                    <span class="text-[11px] uppercase tracking-wider font-bold {{ $user->role === 'admin' ? 'text-amber-400' : ($user->role === 'dosen' ? 'text-emerald-400' : 'text-blue-400') }}">
                        {{ $user->role }}
                    </span>
                </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="bg-red-600 hover:bg-red-700 text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- BANNER INFO KELAS KHUSUS MAHASISWA -->
        @if($user->role === 'mahasiswa' && $currentMahasiswa)
        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white p-5 rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider bg-white/20 px-2.5 py-1 rounded-md font-semibold">
                    {{ $currentMahasiswa->jurusan }}
                </span>
                <h2 class="text-xl font-bold mt-2">{{ $currentMahasiswa->prodi }} — Semester {{ $currentMahasiswa->semester }} (Kelas {{ $currentMahasiswa->kelas }})</h2>
                <p class="text-xs text-blue-100 mt-1">Anda terhubung ke ruang kelas Anda. Daftar mahasiswa di bawah hanya menampilkan anggota kelas Anda.</p>
            </div>
            <div class="bg-white/10 px-4 py-3 rounded-xl text-right">
                <span class="text-xs text-blue-200 block">IPK Kumulatif Anda</span>
                <span class="text-2xl font-bold">{{ number_format($currentMahasiswa->ipk, 2) }}</span>
            </div>
        </div>
        @endif

        <!-- Ringkasan Statistik (Tanpa Rata-Rata IPK) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    {{ $user->role === 'mahasiswa' ? 'Mahasiswa Sekelas' : 'Total Mahasiswa' }}
                </span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $mahasiswas->count() }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Biometrik</span>
                <p class="text-lg font-bold mt-1 {{ $user->face_descriptor ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $user->face_descriptor ? '✓ Wajah Terdaftar' : 'Belum Terdaftar' }}
                </p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Peran Pengguna</span>
                <p class="text-2xl font-bold capitalize {{ $user->role === 'admin' ? 'text-amber-600' : ($user->role === 'dosen' ? 'text-emerald-600' : 'text-blue-600') }} mt-1">
                    {{ $user->role }}
                </p>
            </div>
        </div>

        <!-- KHUSUS ADMIN: NOTIFIKASI PERMINTAAN RESET PASSWORD -->
        @if($user->role === 'admin' && $resetRequests->count() > 0)
        <div class="bg-amber-50 border border-amber-300 rounded-2xl p-5 shadow-sm">
            <h3 class="font-bold text-amber-900 text-sm mb-1">🔔 Permintaan Reset Kata Sandi Masuk ({{ $resetRequests->count() }})</h3>
            <p class="text-xs text-amber-800 mb-3">Pengguna berikut melaporkan lupa kata sandi dari halaman login. Tetapkan kata sandi baru untuk mereka:</p>
            <div class="space-y-2">
                @foreach($resetRequests as $req)
                <form action="/admin/reset-password/{{ $req->id }}" method="POST" class="bg-white p-3 rounded-xl border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    @csrf
                    <div>
                        <p class="text-xs font-bold text-slate-800">{{ $req->email }} <span class="text-slate-400 font-normal">({{ $req->created_at }})</span></p>
                        <p class="text-[11px] text-slate-500">{{ $req->keterangan }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" name="new_password" required minlength="6" placeholder="Ketik sandi baru..." class="px-3 py-1.5 text-xs border rounded-lg">
                        <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                            Reset Sandi
                        </button>
                    </div>
                </form>
                @endforeach
            </div>
        </div>
        @endif

        <!-- KHUSUS ADMIN: MODUL PENGELOLA SISTEM (CRUD AKUN DOSEN, ADMIN & TU) -->
        @if($user->role === 'admin')
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-900 text-white">
                <div>
                    <h2 class="font-bold">Pengelola Akun Sistem (Dosen, Admin & Staf TU)</h2>
                    <p class="text-xs text-slate-300">Manajemen kredensial pengelola sistem dengan hashing kata sandi Argon2id.</p>
                </div>
                <button onclick="document.getElementById('modalTambahUser').classList.remove('hidden')"
                    class="bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold px-4 py-2 rounded-xl transition">
                    + Tambah Pengelola Sistem
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">Nama Pengelola</th>
                            <th class="px-6 py-3">Email Login</th>
                            <th class="px-6 py-3">Hak Akses (Role)</th>
                            <th class="px-6 py-3">Biometrik</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($staffUsers as $stf)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-semibold text-slate-800">{{ $stf->name }}</td>
                            <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $stf->email }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold uppercase
                                    {{ $stf->role === 'admin' ? 'bg-amber-100 text-amber-800' : ($stf->role === 'dosen' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $stf->role }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-xs">{{ $stf->face_descriptor ? '✓ Terdaftar' : 'Belum' }}</td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-2">
                                    <button onclick="openEditUserModal({{ $stf->id }}, '{{ addslashes($stf->name) }}', '{{ $stf->email }}', '{{ $stf->role }}')"
                                        class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                        Edit
                                    </button>
                                    @if($stf->id !== $user->id)
                                    <form action="/admin/user/{{ $stf->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun pengelola ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- TABEL DAFTAR KELAS & MAHASISWA -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-800">
                        {{ $user->role === 'mahasiswa' ? 'Daftar Mahasiswa Kelas ' . ($currentMahasiswa->prodi ?? '') . ' (' . ($currentMahasiswa->semester ?? '') . ($currentMahasiswa->kelas ?? '') . ')' : 'Data Akademik, Kelas & Status Kompensasi Mahasiswa' }}
                    </h2>
                    <p class="text-xs text-slate-500">Pengelompokan berdasarkan Jurusan, Program Studi, Semester, dan Kelas.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if($user->role === 'admin')
                        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
                            class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                            + Mahasiswa
                        </button>
                    @endif

                    @if($user->role === 'dosen')
                        <button onclick="document.getElementById('modalPresensi').classList.remove('hidden')"
                            class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                            + Catat Presensi
                        </button>
                        <button onclick="document.getElementById('modalNilai').classList.remove('hidden')"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                            + Input Nilai
                        </button>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3">NIM</th>
                            <th class="px-5 py-3">Nama Mahasiswa</th>
                            <th class="px-5 py-3">Jurusan / Prodi / Kelas</th>
                            <th class="px-5 py-3">NIK (AES-256)</th>
                            <th class="px-5 py-3">IPK</th>
                            <th class="px-5 py-3">Status SP / Kompensasi</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($mahasiswas as $mhs)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-mono font-semibold text-slate-700">{{ $mhs->nim }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ $mhs->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $mhs->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <span class="font-bold text-slate-800">{{ $mhs->prodi }}</span><br>
                                <span class="text-slate-500">{{ $mhs->jurusan }} • <strong>Smt {{ $mhs->semester }} / Kelas {{ $mhs->kelas }}</strong></span>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">
                                @if(in_array($user->role, ['admin', 'dosen']))
                                    {{ $mhs->nik_encrypted }}
                                @else
                                    {{ substr($mhs->nik_encrypted, 0, 4) . '••••••••' . substr($mhs->nik_encrypted, -4) }}
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-bold">
                                    {{ number_format($mhs->ipk, 2) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @php $st = $mhs->status_akademik ?? 'Aktif (Aman)'; @endphp
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold
                                    {{ str_contains($st, 'DO') || str_contains($st, 'SP3') ? 'bg-red-100 text-red-700' : (str_contains($st, 'SP') || str_contains($st, 'Kompensasi') ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $st }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if($user->role === 'admin')
                                    <div class="flex items-center gap-2">
                                        <button onclick="openEditModal({{ $mhs->id }}, '{{ addslashes($mhs->user->name) }}', '{{ $mhs->nim }}', '{{ $mhs->jurusan }}', '{{ $mhs->prodi }}', '{{ $mhs->semester }}', '{{ $mhs->kelas }}', '{{ $mhs->ipk }}')"
                                            class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                            Edit
                                        </button>
                                        <form action="/admin/mahasiswa/{{ $mhs->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Hanya Lihat</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL RINCIAN NILAI KOMPONEN & KONVERSI GRADE (TANPA BOBOT PENILAIAN MATA KULIAH) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Rincian Nilai Komponen & Konversi Grade</h3>
                <p class="text-xs text-slate-500">Kalkulasi otomatis Nilai Akhir, Huruf Mutu, dan IPK Kumulatif.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase">
                        <tr>
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">Mata Kuliah</th>
                            <th class="px-4 py-3">Tugas</th>
                            <th class="px-4 py-3">UTS</th>
                            <th class="px-4 py-3">UAS</th>
                            <th class="px-4 py-3">Praktikum</th>
                            <th class="px-4 py-3">Akhir</th>
                            <th class="px-4 py-3">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($nilais as $n)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $n->nama_mahasiswa }}</td>
                            <td class="px-4 py-3">{{ $n->kode_mk }} ({{ $n->sks }} SKS)</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_tugas, 1) }}</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_uts, 1) }}</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_uas, 1) }}</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_praktikum, 1) }}</td>
                            <td class="px-4 py-3 font-bold text-indigo-700">{{ number_format($n->nilai_akhir, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded font-bold bg-emerald-100 text-emerald-800">{{ $n->grade }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-slate-400">Belum ada data nilai yang diinput.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL LOG PRESENSI & JEJAK AUDIT (JEJAK AUDIT HANYA TAMPIL UNTUK ADMIN) -->
        <div class="grid grid-cols-1 {{ $user->role === 'admin' ? 'lg:grid-cols-2' : '' }} gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="font-bold text-slate-800">Riwayat Presensi Perkuliahan</h2>
                    <p class="text-xs text-slate-500">Pencatatan Hadir, Izin, Sakit, dan Alpa per jam pertemuan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 uppercase">
                            <tr>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3">Pertemuan</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($presensis as $p)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $p->nama_mahasiswa }}</td>
                                <td class="px-4 py-3">Ke-{{ $p->pertemuan_ke }} ({{ $p->nama_mk }})</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded font-bold {{ $p->status === 'Alpa' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-mono">{{ $p->jumlah_jam }} Jam</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-slate-400">Belum ada catatan presensi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($user->role === 'admin')
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="font-bold text-slate-800">Jejak Audit Aktivitas Sistem</h2>
                    <p class="text-xs text-slate-500">Rekam jejak otomatis sistem (Akses Khusus Admin).</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 uppercase">
                            <tr>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Aktivitas</th>
                                <th class="px-4 py-3">Hasil Perubahan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($logs->take(15) as $log)
                            <tr>
                                <td class="px-4 py-3 text-slate-500">{{ $log->created_at }}</td>
                                <td class="px-4 py-3 font-medium">{{ $log->aksi }}</td>
                                <td class="px-4 py-3 text-emerald-600 font-mono">{{ $log->data_baru }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-slate-400">Belum ada aktivitas tercatat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

    </main>

    <!-- MODAL REGISTRASI WAJAH -->
    <div id="modalRegisterFace" class="hidden fixed inset-0 bg-slate-900/75 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl text-center">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Registrasi Biometrik Wajah</h3>
            <p id="regFaceStatus" class="text-xs text-slate-500 mb-4">Memuat model pengenalan wajah...</p>
            <div class="relative rounded-xl overflow-hidden bg-slate-950 aspect-video mb-4 flex items-center justify-center">
                <video id="videoRegister" width="640" height="480" autoplay muted playsinline class="w-full h-full object-cover"></video>
            </div>
            <div class="flex justify-center gap-2">
                <button type="button" onclick="closeRegisterFaceModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                <button type="button" id="btnSaveFace" disabled onclick="captureAndSaveFace()" class="px-5 py-2 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 rounded-xl">
                    Rekam & Simpan Wajah
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL KHUSUS ADMIN -->
    @if($user->role === 'admin')
    <!-- MODAL TAMBAH MAHASISWA -->
    <div id="modalTambah" class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl my-8">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Tambah Data Mahasiswa & Penempatan Kelas</h3>
            <p class="text-xs text-slate-500 mb-4">Tentukan Jurusan, Program Studi, Semester, Kelas, serta kata sandi login.</p>
            <form action="/admin/mahasiswa" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 text-sm border rounded-xl" placeholder="Rina Marlina">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIM</label>
                        <input type="text" name="nim" required class="w-full px-3 py-2 text-sm border rounded-xl" placeholder="220101002">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jurusan</label>
                    <select id="tambahJurusan" name="jurusan" onchange="updateProdiOptions('tambahJurusan', 'tambahProdi')" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white">
                        <option value="Teknik Mesin">1. Jurusan Teknik Mesin</option>
                        <option value="Teknik Sipil">2. Jurusan Teknik Sipil</option>
                        <option value="Teknik Elektro">3. Jurusan Teknik Elektro</option>
                        <option value="Teknik Komputer dan Informatika" selected>4. Jurusan Teknik Komputer dan Informatika</option>
                        <option value="Akuntansi">5. Jurusan Akuntansi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Program Studi</label>
                    <select id="tambahProdi" name="prodi" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white"></select>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Semester</label>
                        <select name="semester" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white">
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}">Semester {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                        <select name="kelas" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white">
                            <option value="A">Kelas A</option>
                            <option value="B">Kelas B</option>
                            <option value="C">Kelas C</option>
                            <option value="D">Kelas D</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">IPK Awal</label>
                        <input type="number" step="0.01" name="ipk" value="0.00" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Akademik</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 text-sm border rounded-xl" placeholder="rina@kampus.ac.id">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 Digit - AES-256)</label>
                        <input type="text" name="nik" maxlength="16" required class="w-full px-3 py-2 text-sm border rounded-xl" placeholder="1271012345678902">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Login Mahasiswa (Argon2id)</label>
                    <div class="relative">
                        <input type="password" id="passTambahMhs" name="password" required minlength="6"
                            class="w-full px-3 py-2 pr-10 text-sm border rounded-xl" placeholder="Minimal 6 karakter">
                        <button type="button" onclick="togglePasswordVisibility('passTambahMhs', this)"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 rounded-xl">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MAHASISWA -->
    <div id="modalEdit" class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl my-8">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Edit Data & Kelas Mahasiswa</h3>
            <form id="formEdit" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="editName" name="name" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIM</label>
                        <input type="text" id="editNim" name="nim" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jurusan</label>
                    <select id="editJurusan" name="jurusan" onchange="updateProdiOptions('editJurusan', 'editProdi')" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white">
                        <option value="Teknik Mesin">1. Jurusan Teknik Mesin</option>
                        <option value="Teknik Sipil">2. Jurusan Teknik Sipil</option>
                        <option value="Teknik Elektro">3. Jurusan Teknik Elektro</option>
                        <option value="Teknik Komputer dan Informatika">4. Jurusan Teknik Komputer dan Informatika</option>
                        <option value="Akuntansi">5. Jurusan Akuntansi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Program Studi</label>
                    <select id="editProdi" name="prodi" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white"></select>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Semester</label>
                        <select id="editSemester" name="semester" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white">
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}">Semester {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                        <select id="editKelas" name="kelas" required class="w-full px-3 py-2 text-sm border rounded-xl bg-white">
                            <option value="A">Kelas A</option>
                            <option value="B">Kelas B</option>
                            <option value="C">Kelas C</option>
                            <option value="D">Kelas D</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">IPK</label>
                        <input type="number" step="0.01" id="editIpk" name="ipk" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Reset Password Baru (Opsional)</label>
                    <div class="relative">
                        <input type="password" id="passEditMhs" name="password" minlength="6"
                            class="w-full px-3 py-2 pr-10 text-sm border rounded-xl" placeholder="Kosongkan jika tidak diubah">
                        <button type="button" onclick="togglePasswordVisibility('passEditMhs', this)"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH PENGELOLA SISTEM -->
    <div id="modalTambahUser" class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Tambah Akun Pengelola Sistem</h3>
            <form action="/admin/user" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 text-sm border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 text-sm border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Peran / Hak Akses (Role)</label>
                    <select name="role" required class="w-full px-3 py-2 text-sm border rounded-xl">
                        <option value="dosen">Dosen</option>
                        <option value="tu">Bagian Tata Usaha (TU)</option>
                        <option value="admin">Admin Akademik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Login</label>
                    <div class="relative">
                        <input type="password" id="passTambahUser" name="password" required minlength="6"
                            class="w-full px-3 py-2 pr-10 text-sm border rounded-xl">
                        <button type="button" onclick="togglePasswordVisibility('passTambahUser', this)"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalTambahUser').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-slate-900 rounded-xl">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENGELOLA SISTEM -->
    <div id="modalEditUser" class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Edit Akun Pengelola Sistem</h3>
            <form id="formEditUser" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="editUserName" name="name" required class="w-full px-3 py-2 text-sm border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login</label>
                    <input type="email" id="editUserEmail" name="email" required class="w-full px-3 py-2 text-sm border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
                    <select id="editUserRole" name="role" required class="w-full px-3 py-2 text-sm border rounded-xl">
                        <option value="dosen">Dosen</option>
                        <option value="tu">Bagian Tata Usaha (TU)</option>
                        <option value="admin">Admin Akademik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Reset Password Baru (Opsional)</label>
                    <div class="relative">
                        <input type="password" id="passEditUser" name="password" minlength="6"
                            class="w-full px-3 py-2 pr-10 text-sm border rounded-xl">
                        <button type="button" onclick="togglePasswordVisibility('passEditUser', this)"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalEditUser').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const dataJurusanProdi = {
            "Teknik Mesin": [
                "D3 Teknik Mesin",
                "D3 Teknik Konversi Energi",
                "D4 Teknologi Rekayasa Pengelasan dan Fabrikasi",
                "D4 Teknologi Rekayasa Energi Terbarukan",
                "D4 Teknologi Rekayasa Manufaktur",
                "D4 Teknologi Rekayasa Kimia Industri"
            ],
            "Teknik Sipil": [
                "D3 Teknik Sipil",
                "D4 Teknik Perancangan Jalan dan Jembatan",
                "D4 Manajemen Rekayasa Konstruksi Gedung"
            ],
            "Teknik Elektro": [
                "D3 Teknik Listrik",
                "D3 Teknik Elektronika",
                "D3 Teknik Telekomunikasi",
                "D4 Teknologi Rekayasa Otomasi Industri"
            ],
            "Teknik Komputer dan Informatika": [
                "D3 Manajemen Informatika",
                "D3 Teknik Komputer",
                "D4 Teknologi Rekayasa Perangkat Lunak",
                "D4 Teknologi Rekayasa Multimedia Grafis"
            ],
            "Akuntansi": [
                "D3 Akuntansi",
                "D3 Keuangan dan Perbankan",
                "D4 Akuntansi Keuangan Publik",
                "D4 Perbankan Syariah",
                "S2 Magister Terapan Sistem Informasi Akuntansi"
            ]
        };

        function updateProdiOptions(jurusanSelectId, prodiSelectId, selectedProdi = null) {
            const jurusan = document.getElementById(jurusanSelectId).value;
            const prodiSelect = document.getElementById(prodiSelectId);
            const listProdi = dataJurusanProdi[jurusan] || [];

            prodiSelect.innerHTML = '';
            listProdi.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.text = p;
                if (selectedProdi && selectedProdi === p) {
                    opt.selected = true;
                }
                prodiSelect.appendChild(opt);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateProdiOptions('tambahJurusan', 'tambahProdi');
        });

        function openEditModal(id, name, nim, jurusan, prodi, semester, kelas, ipk) {
            document.getElementById('formEdit').action = '/admin/mahasiswa/' + id;
            document.getElementById('editName').value = name;
            document.getElementById('editNim').value = nim;
            document.getElementById('editJurusan').value = jurusan;
            updateProdiOptions('editJurusan', 'editProdi', prodi);
            document.getElementById('editSemester').value = semester;
            document.getElementById('editKelas').value = kelas;
            document.getElementById('editIpk').value = ipk;
            document.getElementById('modalEdit').classList.remove('hidden');
        }

        function openEditUserModal(id, name, email, role) {
            document.getElementById('formEditUser').action = '/admin/user/' + id;
            document.getElementById('editUserName').value = name;
            document.getElementById('editUserEmail').value = email;
            document.getElementById('editUserRole').value = role;
            document.getElementById('modalEditUser').classList.remove('hidden');
        }

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-blue-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                </svg>`;
            } else {
                input.type = 'password';
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>`;
            }
        }
    </script>
    @endif

    <!-- MODAL KHUSUS DOSEN -->
    @if($user->role === 'dosen')
    <div id="modalNilai" class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Input Nilai Komponen Mahasiswa</h3>
            <p class="text-xs text-slate-500 mb-4">Nilai akhir & IPK dihitung otomatis sesuai persentase bobot mata kuliah.</p>
            <form action="/dosen/nilai" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Mahasiswa</label>
                    <select name="mahasiswa_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->user->name }} ({{ $mhs->prodi }} {{ $mhs->semester }}{{ $mhs->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Mata Kuliah</label>
                    <select name="mata_kuliah_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Tugas / Kuis (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_tugas" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai UTS (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_uts" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai UAS Teori (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_uas" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Praktikum / Lab (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_praktikum" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalNilai').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl">Hitung & Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalPresensi" class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Pencatatan Presensi Mahasiswa</h3>
            <p class="text-xs text-slate-500 mb-4">Akumulasi Alpa ≥8 jam memicu SP1, ≥12 jam SP2, >16 jam SP3, dan >24 jam DO.</p>
            <form action="/dosen/presensi" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mahasiswa</label>
                    <select name="mahasiswa_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->user->name }} ({{ $mhs->prodi }} {{ $mhs->semester }}{{ $mhs->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mata Kuliah</label>
                    <select name="mata_kuliah_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl">
                        @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pertemuan</label>
                        <input type="number" min="1" max="16" name="pertemuan_ke" value="1" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" required class="w-full px-3 py-2 text-sm border rounded-xl">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alpa">Alpa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Jam</label>
                        <input type="number" min="1" max="8" name="jumlah_jam" value="4" required class="w-full px-3 py-2 text-sm border rounded-xl">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalPresensi').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl">Simpan Presensi</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        const MODEL_URL = 'https://justadudewhohacks.github.io/face-api.js/models';
        let streamReg = null;

        async function openRegisterFaceModal() {
            document.getElementById('modalRegisterFace').classList.remove('hidden');
            const statusEl = document.getElementById('regFaceStatus');
            const btnSave = document.getElementById('btnSaveFace');

            try {
                statusEl.innerText = 'Memuat model biometrik wajah...';
                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                    faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                    faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);

                streamReg = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } });
                const video = document.getElementById('videoRegister');
                video.srcObject = streamReg;
                await video.play();

                btnSave.disabled = false;
                statusEl.innerText = 'Kamera siap! Klik "Rekam & Simpan Wajah".';
            } catch (err) {
                statusEl.innerText = 'Gagal membuka kamera: ' + err.message;
            }
        }

        function closeRegisterFaceModal() {
            if (streamReg) streamReg.getTracks().forEach(track => track.stop());
            document.getElementById('modalRegisterFace').classList.add('hidden');
        }

        async function captureAndSaveFace() {
            const statusEl = document.getElementById('regFaceStatus');
            const btnSave = document.getElementById('btnSaveFace');
            const video = document.getElementById('videoRegister');

            btnSave.disabled = true;
            statusEl.innerText = 'Memindai titik wajah...';

            try {
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth || 640;
                canvas.height = video.videoHeight || 480;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

                const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.45 });
                const detection = await faceapi.detectSingleFace(canvas, options).withFaceLandmarks().withFaceDescriptor();

                if (!detection) {
                    statusEl.innerText = 'Wajah tidak terdeteksi! Dekatkan wajah ke kamera.';
                    btnSave.disabled = false;
                    return;
                }

                const response = await fetch('/profile/face', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ descriptor: Array.from(detection.descriptor) })
                });

                const result = await response.json();
                if (response.ok && result.status === 'success') {
                    closeRegisterFaceModal();
                    alert(result.message);
                    window.location.reload();
                } else {
                    statusEl.innerText = 'Gagal menyimpan: ' + (result.message || 'Server error');
                    btnSave.disabled = false;
                }
            } catch (error) {
                statusEl.innerText = 'Terjadi kesalahan: ' + error.message;
                btnSave.disabled = false;
            }
        }
    </script>
</body>
</html>