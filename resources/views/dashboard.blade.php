@php
    $pageTitles = [
        'beranda' => 'Beranda',
        'mahasiswa' => 'Data mahasiswa',
        'nilai' => 'Nilai',
        'presensi' => 'Presensi',
        'biometrik' => 'Biometrik',
        'pengelola' => 'Akun pengelola',
        'permintaan-reset' => 'Permintaan reset',
        'audit' => 'Audit aktivitas',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitles[$section] }} | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
</head>
<body class="siakad-dashboard">
    <div class="siakad-layout">
        <aside class="siakad-sidebar">
            <div class="siakad-brand">
                <strong>SIAKAD</strong>
                <span>Portal akademik</span>
            </div>
            <nav class="siakad-nav" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" @if($section === 'beranda') aria-current="page" @endif>Beranda</a>
                <a href="{{ route('dashboard', ['section' => 'mahasiswa']) }}" @if($section === 'mahasiswa') aria-current="page" @endif>Data mahasiswa</a>
                <a href="{{ route('dashboard', ['section' => 'nilai']) }}" @if($section === 'nilai') aria-current="page" @endif>Nilai</a>
                <a href="{{ route('dashboard', ['section' => 'presensi']) }}" @if($section === 'presensi') aria-current="page" @endif>Presensi</a>
                @if($user->role === 'admin')
                    <a href="{{ route('dashboard', ['section' => 'pengelola']) }}" @if($section === 'pengelola') aria-current="page" @endif>Akun pengelola</a>
                    @if($resetRequests->count() > 0)
                        <a href="{{ route('dashboard', ['section' => 'permintaan-reset']) }}" @if($section === 'permintaan-reset') aria-current="page" @endif>Permintaan reset</a>
                    @endif
                    <a href="{{ route('dashboard', ['section' => 'audit']) }}" @if($section === 'audit') aria-current="page" @endif>Audit aktivitas</a>
                @endif
                <a href="{{ route('dashboard', ['section' => 'biometrik']) }}" @if($section === 'biometrik') aria-current="page" @endif>Biometrik</a>
            </nav>
        </aside>

        <div class="siakad-main">
            <header class="siakad-topbar">
                <div class="siakad-topbar-title">
                    <h1>{{ $pageTitles[$section] }}</h1>
                    <span>{{ $section === 'beranda' && $user->role === 'mahasiswa' && $currentMahasiswa ? $currentMahasiswa->prodi . ' · Semester ' . $currentMahasiswa->semester : ($section === 'beranda' ? 'Ringkasan layanan akademik' : 'Portal akademik') }}</span>
                </div>
                <div class="siakad-topbar-actions">
                    <div class="siakad-user-meta">
                        <strong>{{ $user->name }}</strong>
                        <span>{{ $user->role }}</span>
                    </div>
                    <button type="button" onclick="openRegisterFaceModal()" @if(in_array($section, ['beranda', 'biometrik'], true)) aria-describedby="biometric-status" @endif>
                        {{ $user->face_descriptor ? 'Perbarui biometrik' : 'Daftarkan biometrik' }}
                    </button>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </header>

    <main id="ringkasan" class="siakad-content">

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="siakad-alert siakad-alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="siakad-alert siakad-alert-danger">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($section === 'beranda')
        <!-- BANNER INFO KELAS KHUSUS MAHASISWA -->
        @if($user->role === 'mahasiswa' && $currentMahasiswa)
        <section class="siakad-panel student-context flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5">
            <div>
                <span class="student-context-label">
                    {{ $currentMahasiswa->jurusan }}
                </span>
                <h2>{{ $currentMahasiswa->prodi }} — Semester {{ $currentMahasiswa->semester }} (Kelas {{ $currentMahasiswa->kelas }})</h2>
                <p>Data pada halaman ini mengikuti ruang kelas Anda.</p>
            </div>
            <div class="student-context-gpa">
                <span>IPK kumulatif</span>
                <strong>{{ number_format($currentMahasiswa->ipk, 2) }}</strong>
            </div>
        </section>
        @endif

        <!-- Ringkasan Statistik (Tanpa Rata-Rata IPK) -->
        <section class="siakad-summary" aria-label="Ringkasan akun">
            <div>
                <span>
                    {{ $user->role === 'mahasiswa' ? 'Mahasiswa Sekelas' : 'Total Mahasiswa' }}
                </span>
                <strong>{{ $mahasiswas->count() }}</strong>
            </div>
            <div id="profil">
                <span>Status biometrik</span>
                <strong id="biometric-status" class="siakad-badge {{ $user->face_descriptor ? 'siakad-badge-success' : 'siakad-badge-warning' }}">
                    {{ $user->face_descriptor ? 'Terdaftar' : 'Belum terdaftar' }}
                </strong>
            </div>
            <div>
                <span>Peran pengguna</span>
                <strong class="siakad-badge siakad-badge-neutral">
                    {{ $user->role }}
                </strong>
            </div>
        </section>
        @endif

        @if($section === 'permintaan-reset' && $user->role === 'admin')
        <section id="permintaan-reset" class="siakad-panel overflow-hidden">
            <div class="siakad-section-header">
                <h2>Permintaan reset kata sandi</h2>
                <p>Permintaan perubahan kata sandi yang menunggu penanganan administrator.</p>
            </div>
            @if($resetRequests->count() > 0)
            <div class="space-y-2 p-5">
                @foreach($resetRequests as $req)
                <form action="/admin/reset-password/{{ $req->id }}" method="POST" class="siakad-reset-form bg-surface-card p-3 border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    @csrf
                    <div>
                        <p class="font-semibold">{{ $req->email }} <span class="font-normal">({{ $req->created_at }})</span></p>
                        <p >{{ $req->keterangan }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" name="new_password" required minlength="6" placeholder="Ketik sandi baru...">
                        <button type="submit">
                            Reset Sandi
                        </button>
                    </div>
                </form>
                @endforeach
            </div>
            @else
            <p class="p-5">Tidak ada permintaan reset kata sandi yang menunggu.</p>
            @endif
        </section>
        @endif

        <!-- KHUSUS ADMIN: MODUL PENGELOLA SISTEM (CRUD AKUN DOSEN, ADMIN & TU) -->
        @if($section === 'pengelola' && $user->role === 'admin')
        <section id="pengelola" class="siakad-panel overflow-hidden">
            <div class="siakad-section-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold">Pengelola Akun Sistem (Dosen, Admin & Staf TU)</h2>
                    <p >Kelola akun dosen, administrator, dan staf tata usaha.</p>
                </div>
                <button onclick="document.getElementById('modalTambahUser').classList.remove('hidden')">
                    Tambah pengelola
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead >
                        <tr>
                            <th class="px-6 py-3">Nama Pengelola</th>
                            <th class="px-6 py-3">Email Login</th>
                            <th class="px-6 py-3">Hak Akses (Role)</th>
                            <th class="px-6 py-3">Biometrik</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($staffUsers as $stf)
                        <tr >
                            <td class="px-6 font-semibold">{{ $stf->name }}</td>
                            <td class="px-6">{{ $stf->email }}</td>
                            <td class="px-6">
                                <span class="siakad-badge siakad-badge-neutral">
                                    {{ $stf->role }}
                                </span>
                            </td>
                            <td class="px-6">
                                <span class="siakad-badge {{ $stf->face_descriptor ? 'siakad-badge-success' : 'siakad-badge-warning' }}">
                                    {{ $stf->face_descriptor ? 'Terdaftar' : 'Belum terdaftar' }}
                                </span>
                            </td>
                            <td class="px-6">
                                <div class="flex items-center gap-2">
                                    <button onclick="openEditUserModal({{ $stf->id }}, '{{ addslashes($stf->name) }}', '{{ $stf->email }}', '{{ $stf->role }}')">
                                        Edit
                                    </button>
                                    @if($stf->id !== $user->id)
                                    <form action="/admin/user/{{ $stf->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun pengelola ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button >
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
        </section>
        @endif

        <!-- TABEL DAFTAR KELAS & MAHASISWA -->
        @if($section === 'mahasiswa')
        <section id="mahasiswa" class="siakad-panel overflow-hidden">
            <div class="siakad-section-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold">
                        {{ $user->role === 'mahasiswa' ? 'Daftar Mahasiswa Kelas ' . ($currentMahasiswa->prodi ?? '') . ' (' . ($currentMahasiswa->semester ?? '') . ($currentMahasiswa->kelas ?? '') . ')' : 'Data Akademik, Kelas & Status Kompensasi Mahasiswa' }}
                    </h2>
                    <p >Pengelompokan berdasarkan Jurusan, Program Studi, Semester, dan Kelas.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if($user->role === 'admin')
                        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')">
                            Tambah mahasiswa
                        </button>
                    @endif

                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead >
                        <tr>
                            <th class="px-5 py-3">NIM</th>
                            <th class="px-5 py-3">Nama Mahasiswa</th>
                            <th class="px-5 py-3">Jurusan / Prodi / Kelas</th>
                            <th class="px-5 py-3">NIK</th>
                            <th class="px-5 py-3">IPK</th>
                            <th class="px-5 py-3">Status SP / Kompensasi</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($mahasiswas as $mhs)
                        <tr >
                            <td class="px-5 py-4 font-semibold">{{ $mhs->nim }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ $mhs->user->name ?? '-' }}</p>
                                <p >{{ $mhs->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-semibold">{{ $mhs->prodi }}</span><br>
                                <span >{{ $mhs->jurusan }} • <strong>Smt {{ $mhs->semester }} / Kelas {{ $mhs->kelas }}</strong></span>
                            </td>
                            <td class="px-5 py-4">
                                @if(in_array($user->role, ['admin', 'dosen']))
                                    {{ $mhs->nik_encrypted }}
                                @else
                                    {{ substr($mhs->nik_encrypted, 0, 4) . '••••••••' . substr($mhs->nik_encrypted, -4) }}
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="siakad-number">
                                    {{ number_format($mhs->ipk, 2) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @php $st = $mhs->status_akademik ?? 'Aktif (Aman)'; @endphp
                                <span class="siakad-badge {{ str_contains($st, 'DO') || str_contains($st, 'SP3') ? 'siakad-badge-danger' : (str_contains($st, 'SP') || str_contains($st, 'Kompensasi') ? 'siakad-badge-warning' : 'siakad-badge-success') }}">
                                    {{ $st }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if($user->role === 'admin')
                                    <div class="flex items-center gap-2">
                                        <button onclick="openEditModal({{ $mhs->id }}, '{{ addslashes($mhs->user->name) }}', '{{ $mhs->nim }}', '{{ $mhs->jurusan }}', '{{ $mhs->prodi }}', '{{ $mhs->semester }}', '{{ $mhs->kelas }}', '{{ $mhs->ipk }}')"
                                            class="font-semibold">
                                            Edit
                                        </button>
                                        <form action="/admin/mahasiswa/{{ $mhs->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span >Hanya lihat</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        @endif

        <!-- TABEL RINCIAN NILAI KOMPONEN & KONVERSI GRADE (TANPA BOBOT PENILAIAN MATA KULIAH) -->
        @if($section === 'nilai')
        <section id="nilai" class="siakad-panel overflow-hidden">
            <div class="siakad-section-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2>Rincian Nilai Komponen & Konversi Grade</h2>
                    <p>Kalkulasi otomatis Nilai Akhir, Huruf Mutu, dan IPK Kumulatif.</p>
                </div>
                @if($user->role === 'dosen')
                <button onclick="document.getElementById('modalNilai').classList.remove('hidden')">
                    Input nilai
                </button>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead >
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
                    <tbody class="divide-y">
                        @forelse($nilais as $n)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $n->nama_mahasiswa }}</td>
                            <td class="px-4 py-3">{{ $n->kode_mk }} ({{ $n->sks }} SKS)</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_tugas, 1) }}</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_uts, 1) }}</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_uas, 1) }}</td>
                            <td class="px-4 py-3">{{ number_format($n->nilai_praktikum, 1) }}</td>
                            <td class="px-4 py-3 siakad-number">{{ number_format($n->nilai_akhir, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="siakad-badge siakad-badge-neutral">{{ $n->grade }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center">Belum ada data nilai yang diinput.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @endif

        @if($section === 'presensi')
        <div id="presensi" class="siakad-dashboard-grid grid grid-cols-1 gap-6">
            <section class="siakad-panel overflow-hidden">
                <div class="siakad-section-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2>Riwayat Presensi Perkuliahan</h2>
                        <p>Pencatatan Hadir, Izin, Sakit, dan Alpa per jam pertemuan.</p>
                    </div>
                    @if($user->role === 'dosen')
                    <button onclick="document.getElementById('modalPresensi').classList.remove('hidden')">
                        Catat presensi
                    </button>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead >
                            <tr>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3">Pertemuan</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($presensis as $p)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $p->nama_mahasiswa }}</td>
                                <td class="px-4 py-3">Ke-{{ $p->pertemuan_ke }} ({{ $p->nama_mk }})</td>
                                <td class="px-4 py-3">
                                    <span class="siakad-badge {{ $p->status === 'Alpa' ? 'siakad-badge-danger' : ($p->status === 'Hadir' ? 'siakad-badge-success' : 'siakad-badge-warning') }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $p->jumlah_jam }} Jam</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center">Belum ada catatan presensi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        @endif

        @if($section === 'audit' && $user->role === 'admin')
        <section id="audit" class="siakad-panel overflow-hidden">
            <div class="siakad-section-header">
                <h2>Jejak Audit Aktivitas Sistem</h2>
                <p>Rekam jejak otomatis sistem (Akses Khusus Admin).</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Aktivitas</th>
                            <th class="px-4 py-3">Hasil Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($logs->take(15) as $log)
                        <tr>
                            <td class="px-4 py-3">{{ $log->created_at }}</td>
                            <td class="px-4 py-3 font-medium">{{ $log->aksi }}</td>
                            <td class="px-4 py-3">{{ $log->data_baru }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center">Belum ada aktivitas tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @endif

        @if($section === 'biometrik')
        <section id="profil" class="siakad-panel overflow-hidden">
            <div class="siakad-section-header">
                <h2>Biometrik wajah</h2>
                <p>Periksa status pendaftaran dan kelola verifikasi wajah akun.</p>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5">
                <div>
                    <span class="student-context-label">Status saat ini</span>
                    <p id="biometric-status" class="siakad-badge {{ $user->face_descriptor ? 'siakad-badge-success' : 'siakad-badge-warning' }}">
                        {{ $user->face_descriptor ? 'Terdaftar' : 'Belum terdaftar' }}
                    </p>
                </div>
                <button type="button" onclick="openRegisterFaceModal()">
                    {{ $user->face_descriptor ? 'Perbarui biometrik' : 'Daftarkan biometrik' }}
                </button>
            </div>
        </section>
        @endif

    </main>
        </div>
    </div>

    @if($user->role === 'mahasiswa')
        <nav class="siakad-bottom-nav" aria-label="Navigasi mahasiswa">
            <a href="{{ route('dashboard') }}" @if($section === 'beranda') aria-current="page" @endif>Beranda</a>
            <a href="{{ route('dashboard', ['section' => 'mahasiswa']) }}" @if($section === 'mahasiswa') aria-current="page" @endif>Kelas</a>
            <a href="{{ route('dashboard', ['section' => 'nilai']) }}" @if($section === 'nilai') aria-current="page" @endif>Nilai</a>
            <a href="{{ route('dashboard', ['section' => 'presensi']) }}" @if($section === 'presensi') aria-current="page" @endif>Presensi</a>
            <a href="{{ route('dashboard', ['section' => 'biometrik']) }}" @if($section === 'biometrik') aria-current="page" @endif>Biometrik</a>
        </nav>
    @endif

    <!-- MODAL REGISTRASI WAJAH -->
    <div id="modalRegisterFace" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50">
        <div class="bg-surface-card max-w-md w-full p-6">
            <h3 class="font-semibold mb-1">Registrasi Biometrik Wajah</h3>
            <p id="regFaceStatus" class="mb-4">Memuat model pengenalan wajah...</p>
            <div class="relative overflow-hidden aspect-video mb-4 flex items-center justify-center">
                <video id="videoRegister" width="640" height="480" autoplay muted playsinline class="w-full h-full object-cover"></video>
            </div>
            <div class="flex justify-center gap-2">
                <button type="button" onclick="closeRegisterFaceModal()" class="px-4 py-2 font-semibold">Batal</button>
                <button type="button" id="btnSaveFace" disabled onclick="captureAndSaveFace()" class="button-primary disabled:opacity-50">
                    Rekam & Simpan Wajah
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL KHUSUS ADMIN -->
    @if($user->role === 'admin')
    <!-- MODAL TAMBAH MAHASISWA -->
    <div id="modalTambah" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50 overflow-y-auto">
        <div class="bg-surface-card max-w-lg w-full p-6 my-8">
            <h3 class="font-semibold mb-1">Tambah Data Mahasiswa & Penempatan Kelas</h3>
            <p class="mb-4">Tentukan Jurusan, Program Studi, Semester, Kelas, serta kata sandi login.</p>
            <form action="/admin/mahasiswa" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border" placeholder="Rina Marlina">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">NIM</label>
                        <input type="text" name="nim" required class="w-full px-3 py-2 border" placeholder="220101002">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Jurusan</label>
                    <select id="tambahJurusan" name="jurusan" onchange="updateProdiOptions('tambahJurusan', 'tambahProdi')" required class="w-full px-3 py-2 border bg-surface-card">
                        <option value="Teknik Mesin">1. Jurusan Teknik Mesin</option>
                        <option value="Teknik Sipil">2. Jurusan Teknik Sipil</option>
                        <option value="Teknik Elektro">3. Jurusan Teknik Elektro</option>
                        <option value="Teknik Komputer dan Informatika" selected>4. Jurusan Teknik Komputer dan Informatika</option>
                        <option value="Akuntansi">5. Jurusan Akuntansi</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Program Studi</label>
                    <select id="tambahProdi" name="prodi" required class="w-full px-3 py-2 border bg-surface-card"></select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Semester</label>
                        <select name="semester" required class="w-full px-3 py-2 border bg-surface-card">
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}">Semester {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Kelas</label>
                        <select name="kelas" required class="w-full px-3 py-2 border bg-surface-card">
                            <option value="A">Kelas A</option>
                            <option value="B">Kelas B</option>
                            <option value="C">Kelas C</option>
                            <option value="D">Kelas D</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">IPK Awal</label>
                        <input type="number" step="0.01" name="ipk" value="0.00" required class="w-full px-3 py-2 border">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Email Akademik</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 border" placeholder="rina@kampus.ac.id">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">NIK (16 Digit - AES-256)</label>
                        <input type="text" name="nik" maxlength="16" required class="w-full px-3 py-2 border" placeholder="1271012345678902">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Password Login Mahasiswa (Argon2id)</label>
                    <div class="relative has-password-toggle">
                        <input type="password" id="passTambahMhs" name="password" required minlength="6"
                            class="w-full px-3 py-2 pr-10 border" placeholder="Minimal 6 karakter">
                        <button type="button" onclick="togglePasswordVisibility('passTambahMhs', this)"
                            class="password-toggle absolute inset-y-0 right-0 px-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" class="button-primary">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MAHASISWA -->
    <div id="modalEdit" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50 overflow-y-auto">
        <div class="bg-surface-card max-w-lg w-full p-6 my-8">
            <h3 class="font-semibold mb-4">Edit Data & Kelas Mahasiswa</h3>
            <form id="formEdit" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Nama Lengkap</label>
                        <input type="text" id="editName" name="name" required class="w-full px-3 py-2 border">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">NIM</label>
                        <input type="text" id="editNim" name="nim" required class="w-full px-3 py-2 border">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Jurusan</label>
                    <select id="editJurusan" name="jurusan" onchange="updateProdiOptions('editJurusan', 'editProdi')" required class="w-full px-3 py-2 border bg-surface-card">
                        <option value="Teknik Mesin">1. Jurusan Teknik Mesin</option>
                        <option value="Teknik Sipil">2. Jurusan Teknik Sipil</option>
                        <option value="Teknik Elektro">3. Jurusan Teknik Elektro</option>
                        <option value="Teknik Komputer dan Informatika">4. Jurusan Teknik Komputer dan Informatika</option>
                        <option value="Akuntansi">5. Jurusan Akuntansi</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Program Studi</label>
                    <select id="editProdi" name="prodi" required class="w-full px-3 py-2 border bg-surface-card"></select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Semester</label>
                        <select id="editSemester" name="semester" required class="w-full px-3 py-2 border bg-surface-card">
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}">Semester {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Kelas</label>
                        <select id="editKelas" name="kelas" required class="w-full px-3 py-2 border bg-surface-card">
                            <option value="A">Kelas A</option>
                            <option value="B">Kelas B</option>
                            <option value="C">Kelas C</option>
                            <option value="D">Kelas D</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">IPK</label>
                        <input type="number" step="0.01" id="editIpk" name="ipk" required class="w-full px-3 py-2 border">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Reset Password Baru (Opsional)</label>
                    <div class="relative has-password-toggle">
                        <input type="password" id="passEditMhs" name="password" minlength="6"
                            class="w-full px-3 py-2 pr-10 border" placeholder="Kosongkan jika tidak diubah">
                        <button type="button" onclick="togglePasswordVisibility('passEditMhs', this)"
                            class="password-toggle absolute inset-y-0 right-0 px-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" class="button-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH PENGELOLA SISTEM -->
    <div id="modalTambahUser" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50">
        <div class="bg-surface-card max-w-md w-full p-6">
            <h3 class="font-semibold mb-1">Tambah Akun Pengelola Sistem</h3>
            <form action="/admin/user" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email Login</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 border">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Peran / Hak Akses (Role)</label>
                    <select name="role" required class="w-full px-3 py-2 border">
                        <option value="dosen">Dosen</option>
                        <option value="tu">Bagian Tata Usaha (TU)</option>
                        <option value="admin">Admin Akademik</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Password Login</label>
                    <div class="relative has-password-toggle">
                        <input type="password" id="passTambahUser" name="password" required minlength="6"
                            class="w-full px-3 py-2 pr-10 border">
                        <button type="button" onclick="togglePasswordVisibility('passTambahUser', this)"
                            class="password-toggle absolute inset-y-0 right-0 px-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalTambahUser').classList.add('hidden')" class="px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" class="button-primary">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENGELOLA SISTEM -->
    <div id="modalEditUser" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50">
        <div class="bg-surface-card max-w-md w-full p-6">
            <h3 class="font-semibold mb-4">Edit Akun Pengelola Sistem</h3>
            <form id="formEditUser" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" id="editUserName" name="name" required class="w-full px-3 py-2 border">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email Login</label>
                    <input type="email" id="editUserEmail" name="email" required class="w-full px-3 py-2 border">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Role</label>
                    <select id="editUserRole" name="role" required class="w-full px-3 py-2 border">
                        <option value="dosen">Dosen</option>
                        <option value="tu">Bagian Tata Usaha (TU)</option>
                        <option value="admin">Admin Akademik</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Reset Password Baru (Opsional)</label>
                    <div class="relative has-password-toggle">
                        <input type="password" id="passEditUser" name="password" minlength="6"
                            class="w-full px-3 py-2 pr-10 border">
                        <button type="button" onclick="togglePasswordVisibility('passEditUser', this)"
                            class="password-toggle absolute inset-y-0 right-0 px-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalEditUser').classList.add('hidden')" class="px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" class="button-primary">Simpan Perubahan</button>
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
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                </svg>`;
            } else {
                input.type = 'password';
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>`;
            }
        }
    </script>
    @endif

    <!-- MODAL KHUSUS DOSEN -->
    @if($user->role === 'dosen')
    <div id="modalNilai" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50">
        <div class="bg-surface-card max-w-md w-full p-6">
            <h3 class="font-semibold mb-1">Input Nilai Komponen Mahasiswa</h3>
            <p class="mb-4">Nilai akhir & IPK dihitung otomatis sesuai persentase bobot mata kuliah.</p>
            <form action="/dosen/nilai" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">Pilih Mahasiswa</label>
                    <select name="mahasiswa_id" required class="w-full px-3 py-2 border">
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->user->name }} ({{ $mhs->prodi }} {{ $mhs->semester }}{{ $mhs->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Pilih Mata Kuliah</label>
                    <select name="mata_kuliah_id" required class="w-full px-3 py-2 border">
                        @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Nilai Tugas / Kuis (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_tugas" required class="w-full px-3 py-2 border">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nilai UTS (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_uts" required class="w-full px-3 py-2 border">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nilai UAS Teori (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_uas" required class="w-full px-3 py-2 border">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nilai Praktikum / Lab (0-100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_praktikum" required class="w-full px-3 py-2 border">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalNilai').classList.add('hidden')" class="px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" class="button-primary">Hitung & Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalPresensi" class="hidden fixed inset-0 flex items-center justify-center p-4 z-50">
        <div class="bg-surface-card max-w-md w-full p-6">
            <h3 class="font-semibold mb-1">Pencatatan Presensi Mahasiswa</h3>
            <p class="mb-4">Akumulasi Alpa ≥8 jam memicu SP1, ≥12 jam SP2, >16 jam SP3, dan >24 jam DO.</p>
            <form action="/dosen/presensi" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block font-semibold mb-1">Mahasiswa</label>
                    <select name="mahasiswa_id" required class="w-full px-3 py-2 border">
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->user->name }} ({{ $mhs->prodi }} {{ $mhs->semester }}{{ $mhs->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Mata Kuliah</label>
                    <select name="mata_kuliah_id" required class="w-full px-3 py-2 border">
                        @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div>
                        <label class="block font-semibold mb-1">Pertemuan</label>
                        <input type="number" min="1" max="16" name="pertemuan_ke" value="1" required class="w-full px-3 py-2 border">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Status</label>
                        <select name="status" required class="w-full px-3 py-2 border">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alpa">Alpa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Jumlah Jam</label>
                        <input type="number" min="1" max="8" name="jumlah_jam" value="4" required class="w-full px-3 py-2 border">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalPresensi').classList.add('hidden')" class="px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" class="button-primary">Simpan Presensi</button>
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