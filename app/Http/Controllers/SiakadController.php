<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class SiakadController extends Controller
{
    private function hitungJarakEuclidean(array $desc1, array $desc2): float
    {
        if (count($desc1) !== count($desc2) || count($desc1) === 0) {
            return 999.0;
        }
        $sum = 0.0;
        for ($i = 0; $i < count($desc1); $i++) {
            $diff = (float)$desc1[$i] - (float)$desc2[$i];
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }

    // HALAMAN LOGIN UMUM (MAHASISWA & DOSEN)
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view()->exists('auth.login') ? view('auth.login') : view('login');
    }

    // HALAMAN LOGIN KHUSUS ADMIN (HANYA DIAKSES VIA URL /admin/login)
    public function showAdminLogin()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('auth.admin-login');
    }

    // PROSES LOGIN UMUM (MENOLAK ADMIN AGAR ADMIN HANYA BISA MASUK DARI URL KHUSUS)
    public function processLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = strtolower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login gagal! Coba lagi dalam {$seconds} detik."
            ])->withInput();
        }

        $user = User::where('email', $request->email)->first();
        if ($user && $user->role === 'admin') {
            return back()->withErrors([
                'email' => 'Akses ditolak. Akun Administrator hanya dapat masuk melalui URL Portal Admin khusus.'
            ])->withInput();
        }

        if (Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        RateLimiter::hit($throttleKey, 60);
        return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->withInput();
    }

    // PROSES LOGIN KHUSUS ADMIN
    public function processAdminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = 'admin|' . strtolower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan gagal! Coba lagi dalam {$seconds} detik."
            ])->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->role !== 'admin') {
            RateLimiter::hit($throttleKey, 60);
            return back()->withErrors([
                'email' => 'Kredensial tidak valid atau akun ini bukan Administrator.'
            ])->withInput();
        }

        if (Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            DB::table('audit_logs')->insert([
                'user_id' => $user->id,
                'aksi' => "Login Portal Rahasia Admin ({$user->email})",
                'data_lama' => '-',
                'data_baru' => 'Terautentikasi via URL Admin',
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            return redirect('/dashboard');
        }

        RateLimiter::hit($throttleKey, 60);
        return back()->withErrors(['email' => 'Email atau kata sandi Administrator salah.'])->withInput();
    }

    public function requestPasswordReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar pada sistem SIAKAD. Pastikan email akademik Anda benar.'
            ]);
        }

        DB::table('password_reset_requests')->insert([
            'email' => $request->email,
            'keterangan' => $request->keterangan ?? 'Permintaan reset kata sandi dari halaman login',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => $user->id,
            'aksi' => "Permintaan Reset Password ({$user->email})",
            'data_lama' => '-',
            'data_baru' => 'Menunggu Persetujuan Administrator',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', "Permintaan reset kata sandi untuk {$request->email} telah dikirim ke Administrator.");
    }

    public function resolvePasswordReset(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $reqData = DB::table('password_reset_requests')->where('id', $id)->first();
        if (!$reqData) {
            return back()->withErrors(['reset' => 'Permintaan reset tidak ditemukan.']);
        }

        $targetUser = User::where('email', $reqData->email)->first();
        if ($targetUser) {
            $targetUser->update([
                'password' => Hash::make($request->new_password),
            ]);
        }

        DB::table('password_reset_requests')->where('id', $id)->update([
            'status' => 'resolved',
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'aksi' => "Admin Reset Password ({$reqData->email})",
            'data_lama' => 'Status: Pending',
            'data_baru' => 'Password Diperbarui (Argon2id)',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', "Password baru untuk {$reqData->email} berhasil diatur (Argon2id)!");
    }

    public function loginWithFace(Request $request)
    {
        $request->validate([
            'descriptor' => 'required|array|size:128',
        ]);

        $inputDescriptor = $request->descriptor;
        $registeredUsers = User::whereNotNull('face_descriptor')->get();

        if ($registeredUsers->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Belum ada akun yang mendaftarkan Biometrik Wajah di sistem.'
            ], 404);
        }

        $matchedUser = null;
        $lowestDistance = 999.0;

        foreach ($registeredUsers as $candidate) {
            $savedDescriptor = json_decode($candidate->face_descriptor, true);
            if (!is_array($savedDescriptor)) {
                continue;
            }
            $distance = $this->hitungJarakEuclidean($savedDescriptor, $inputDescriptor);
            if ($distance < $lowestDistance) {
                $lowestDistance = $distance;
                $matchedUser = $candidate;
            }
        }

        if ($matchedUser && $lowestDistance < 0.42) {
            if ($matchedUser->role === 'admin' && !$request->boolean('is_admin_portal')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun Administrator hanya diizinkan login melalui URL Portal Admin khusus.'
                ], 403);
            }

            if ($matchedUser->role !== 'admin' && $request->boolean('is_admin_portal')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Wajah ini bukan milik Administrator sistem.'
                ], 403);
            }

            Auth::login($matchedUser);
            $request->session()->regenerate();

            DB::table('audit_logs')->insert([
                'user_id' => $matchedUser->id,
                'aksi' => "Login Biometrik Wajah Berhasil ({$matchedUser->name} - Jarak: " . number_format($lowestDistance, 3) . ")",
                'data_lama' => '-',
                'data_baru' => 'Terautentikasi 1:1 Biometrik',
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'redirect' => '/dashboard'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => "Wajah tidak dikenali atau belum terdaftar! (Skor kemiripan: " . number_format($lowestDistance, 3) . " >= 0.42)."
        ], 401);
    }

    public function saveFaceDescriptor(Request $request)
    {
        $request->validate(['descriptor' => 'required|array|size:128']);
        $currentUser = Auth::user();
        $newDescriptor = $request->descriptor;

        $otherUsers = User::whereNotNull('face_descriptor')
            ->where('id', '!=', $currentUser->id)
            ->get();

        foreach ($otherUsers as $other) {
            $otherDescriptor = json_decode($other->face_descriptor, true);
            if (!is_array($otherDescriptor)) {
                continue;
            }
            $distance = $this->hitungJarakEuclidean($otherDescriptor, $newDescriptor);
            if ($distance < 0.45) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Registrasi Ditolak! Wajah ini sudah terdaftar pada akun lain ({$other->name} - {$other->email}). Aturan keamanan: 1 Wajah hanya untuk 1 Akun."
                ], 409);
            }
        }

        $currentUser->update(['face_descriptor' => json_encode($newDescriptor)]);

        DB::table('audit_logs')->insert([
            'user_id' => $currentUser->id,
            'aksi' => "Registrasi Biometrik Wajah Unik ({$currentUser->name})",
            'data_lama' => 'Belum Terdaftar / Diperbarui',
            'data_baru' => '128-Point Vektor Wajah Unik Tersimpan',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Biometrik wajah berhasil dikunci khusus untuk akun {$currentUser->name} ({$currentUser->email})!"
        ]);
    }

    public function dashboard(?string $section = null)
    {
        $user = Auth::user();
        $section = $section ?? 'beranda';

        if (in_array($section, ['pengelola', 'permintaan-reset', 'audit'], true) && $user->role !== 'admin') {
            abort(404);
        }

        if (DB::table('mata_kuliahs')->count() === 0) {
            DB::table('mata_kuliahs')->insert([
                [
                    'kode_mk' => 'IF301',
                    'nama_mk' => 'Keamanan Informasi & Kriptografi',
                    'sks' => 3,
                    'bobot_tugas' => 20,
                    'bobot_uts' => 25,
                    'bobot_uas' => 35,
                    'bobot_praktikum' => 20,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_mk' => 'IF302',
                    'nama_mk' => 'Pemrograman Web Lanjut',
                    'sks' => 4,
                    'bobot_tugas' => 25,
                    'bobot_uts' => 20,
                    'bobot_uas' => 30,
                    'bobot_praktikum' => 25,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        $currentMahasiswa = null;
        if ($user->role === 'mahasiswa') {
            $currentMahasiswa = Mahasiswa::where('user_id', $user->id)->first();
            if ($currentMahasiswa) {
                $mahasiswas = Mahasiswa::with('user')
                    ->where('prodi', $currentMahasiswa->prodi)
                    ->where('semester', $currentMahasiswa->semester)
                    ->where('kelas', $currentMahasiswa->kelas)
                    ->latest()
                    ->get();
            } else {
                $mahasiswas = collect();
            }
        } else {
            $mahasiswas = Mahasiswa::with('user')->latest()->get();
        }

        $mataKuliahs = DB::table('mata_kuliahs')->get();

        $staffUsers = $user->role === 'admin'
            ? User::whereIn('role', ['admin', 'dosen', 'tu'])->latest()->get()
            : collect();

        $resetRequests = $user->role === 'admin'
            ? DB::table('password_reset_requests')->where('status', 'pending')->latest()->get()
            : collect();

        $nilaiQuery = DB::table('nilais')
            ->join('mahasiswas', 'nilais.mahasiswa_id', '=', 'mahasiswas.id')
            ->join('users', 'mahasiswas.user_id', '=', 'users.id')
            ->join('mata_kuliahs', 'nilais.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->select(
                'nilais.*',
                'mahasiswas.nim',
                'users.name as nama_mahasiswa',
                'mata_kuliahs.kode_mk',
                'mata_kuliahs.nama_mk',
                'mata_kuliahs.sks'
            );

        if ($user->role === 'mahasiswa' && $currentMahasiswa) {
            $nilaiQuery->where('nilais.mahasiswa_id', $currentMahasiswa->id);
        }
        $nilais = $nilaiQuery->latest('nilais.updated_at')->get();

        $presensiQuery = DB::table('presensis')
            ->join('mahasiswas', 'presensis.mahasiswa_id', '=', 'mahasiswas.id')
            ->join('users', 'mahasiswas.user_id', '=', 'users.id')
            ->join('mata_kuliahs', 'presensis.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->select(
                'presensis.*',
                'mahasiswas.nim',
                'users.name as nama_mahasiswa',
                'mata_kuliahs.nama_mk'
            );

        if ($user->role === 'mahasiswa' && $currentMahasiswa) {
            $presensiQuery->where('presensis.mahasiswa_id', $currentMahasiswa->id);
        }
        $presensis = $presensiQuery->latest('presensis.created_at')->limit(15)->get();

        $logs = $user->role === 'admin'
            ? DB::table('audit_logs')
                ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
                ->select('audit_logs.*', 'users.name as actor_name')
                ->latest('audit_logs.created_at')
                ->get()
            : collect();

        return view('dashboard', compact(
            'user',
            'currentMahasiswa',
            'mahasiswas',
            'staffUsers',
            'resetRequests',
            'mataKuliahs',
            'nilais',
            'presensis',
            'logs',
            'section'
        ));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,dosen,tu',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'aksi' => "Tambah Akun Pengelola ({$request->name} - " . strtoupper($request->role) . ")",
            'data_lama' => '-',
            'data_baru' => "Email: {$request->email} | Hash: Argon2id",
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', "Akun {$request->name} berhasil ditambahkan.");
    }

    public function updateUser(Request $request, $id)
    {
        $targetUser = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $targetUser->id,
            'role' => 'required|in:admin,dosen,tu',
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }
        $targetUser->update($updateData);

        return back()->with('success', "Data akun {$request->name} berhasil diperbarui.");
    }

    public function destroyUser(Request $request, $id)
    {
        $targetUser = User::findOrFail($id);
        if ($targetUser->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun sendiri!']);
        }
        $targetUser->delete();
        return back()->with('success', "Akun pengelola berhasil dihapus.");
    }

    public function storeMahasiswa(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nim' => 'required|string|unique:mahasiswas,nim',
            'jurusan' => 'required|string',
            'prodi' => 'required|string',
            'semester' => 'required|integer|min:1|max:8',
            'kelas' => 'required|string|max:10',
            'nik' => 'required|digits:16',
            'ipk' => 'required|numeric|min:0|max:4.00',
        ]);

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $newUser->id,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'kelas' => $request->kelas,
            'nik_encrypted' => $request->nik,
            'ipk' => $request->ipk,
        ]);

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'aksi' => "Tambah Mahasiswa ({$request->nim} - {$request->prodi} Smt {$request->semester}/{$request->kelas})",
            'data_lama' => '-',
            'data_baru' => "Argon2id + AES-256 | Kelas: {$request->prodi} - {$request->semester}{$request->kelas}",
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', "Mahasiswa {$request->name} berhasil ditambahkan ke {$request->prodi} Semester {$request->semester} Kelas {$request->kelas}!");
    }

    public function updateMahasiswa(Request $request, $id)
    {
        $mhs = Mahasiswa::with('user')->findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|unique:mahasiswas,nim,' . $mhs->id,
            'jurusan' => 'required|string',
            'prodi' => 'required|string',
            'semester' => 'required|integer|min:1|max:8',
            'kelas' => 'required|string|max:10',
            'ipk' => 'required|numeric|min:0|max:4.00',
            'password' => 'nullable|string|min:6',
        ]);

        $userData = ['name' => $request->name];
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        $mhs->user->update($userData);

        $mhs->update([
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'kelas' => $request->kelas,
            'ipk' => $request->ipk,
        ]);

        return back()->with('success', "Data mahasiswa {$request->name} berhasil diperbarui.");
    }

    public function destroyMahasiswa(Request $request, $id)
    {
        $mhs = Mahasiswa::with('user')->findOrFail($id);
        $infoMhs = "{$mhs->nim} - {$mhs->user->name}";
        $mhs->user->delete();

        DB::table('audit_logs')->insert([
            'user_id' => Auth::id(),
            'aksi' => "Hapus Data Mahasiswa ({$infoMhs})",
            'data_lama' => $infoMhs,
            'data_baru' => 'DIHAPUS',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', "Data mahasiswa {$infoMhs} telah dihapus.");
    }

    public function updateBobot(Request $request, $id)
    {
        $request->validate([
            'bobot_tugas' => 'required|integer|min:0|max:100',
            'bobot_uts' => 'required|integer|min:0|max:100',
            'bobot_uas' => 'required|integer|min:0|max:100',
            'bobot_praktikum' => 'required|integer|min:0|max:100',
        ]);

        $total = $request->bobot_tugas + $request->bobot_uts + $request->bobot_uas + $request->bobot_praktikum;
        if ($total !== 100) {
            return back()->withErrors([
                'bobot' => "Validasi Gagal: Total bobot saat ini {$total}%. Harus tepat 100%!"
            ]);
        }

        DB::table('mata_kuliahs')->where('id', $id)->update([
            'bobot_tugas' => $request->bobot_tugas,
            'bobot_uts' => $request->bobot_uts,
            'bobot_uas' => $request->bobot_uas,
            'bobot_praktikum' => $request->bobot_praktikum,
            'updated_at' => now(),
        ]);

        return back()->with('success', "Bobot penilaian berhasil diperbarui (Total 100%).");
    }

    public function storeNilai(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
            'nilai_praktikum' => 'required|numeric|min:0|max:100',
        ]);

        $mk = DB::table('mata_kuliahs')->where('id', $request->mata_kuliah_id)->first();
        $mhs = Mahasiswa::with('user')->findOrFail($request->mahasiswa_id);

        $nilaiAkhir = ($request->nilai_tugas * ($mk->bobot_tugas / 100))
                    + ($request->nilai_uts * ($mk->bobot_uts / 100))
                    + ($request->nilai_uas * ($mk->bobot_uas / 100))
                    + ($request->nilai_praktikum * ($mk->bobot_praktikum / 100));

        if ($nilaiAkhir >= 85) { $grade = 'A'; $bobotMutu = 4.00; }
        elseif ($nilaiAkhir >= 75) { $grade = 'B'; $bobotMutu = 3.00; }
        elseif ($nilaiAkhir >= 65) { $grade = 'C'; $bobotMutu = 2.00; }
        elseif ($nilaiAkhir >= 50) { $grade = 'D'; $bobotMutu = 1.00; }
        else { $grade = 'E'; $bobotMutu = 0.00; }

        DB::table('nilais')->updateOrInsert(
            ['mahasiswa_id' => $mhs->id, 'mata_kuliah_id' => $mk->id],
            [
                'nilai_tugas' => $request->nilai_tugas,
                'nilai_uts' => $request->nilai_uts,
                'nilai_uas' => $request->nilai_uas,
                'nilai_praktikum' => $request->nilai_praktikum,
                'nilai_akhir' => round($nilaiAkhir, 2),
                'grade' => $grade,
                'bobot_mutu' => $bobotMutu,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $rekapNilai = DB::table('nilais')
            ->join('mata_kuliahs', 'nilais.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->where('nilais.mahasiswa_id', $mhs->id)
            ->select('nilais.bobot_mutu', 'mata_kuliahs.sks')
            ->get();

        $totalSks = $rekapNilai->sum('sks');
        $totalMutu = $rekapNilai->sum(fn($item) => $item->bobot_mutu * $item->sks);
        $ipkBaru = $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.00;

        $mhs->update(['ipk' => $ipkBaru]);

        return back()->with('success', "Nilai {$mhs->user->name} tersimpan (Grade {$grade}). IPK otomatis menjadi " . number_format($ipkBaru, 2) . "!");
    }

    public function storePresensi(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'pertemuan_ke' => 'required|integer|min:1|max:16',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'jumlah_jam' => 'required|integer|min:1|max:8',
        ]);

        $mhs = Mahasiswa::with('user')->findOrFail($request->mahasiswa_id);
        $mk = DB::table('mata_kuliahs')->where('id', $request->mata_kuliah_id)->first();

        DB::table('presensis')->insert([
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mk->id,
            'pertemuan_ke' => $request->pertemuan_ke,
            'status' => $request->status,
            'jumlah_jam' => $request->jumlah_jam,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $totalAlpa = DB::table('presensis')
            ->where('mahasiswa_id', $mhs->id)
            ->where('status', 'Alpa')
            ->sum('jumlah_jam');

        $jamKompensasi = $totalAlpa * 2;
        if ($totalAlpa > 24) { $statusAkademik = 'DROP OUT (DO) - Alpa > 24 Jam'; }
        elseif ($totalAlpa > 16) { $statusAkademik = 'Surat Peringatan 3 (SP3) & Wajib Kompensasi'; }
        elseif ($totalAlpa >= 12) { $statusAkademik = 'Surat Peringatan 2 (SP2) & Kompensasi'; }
        elseif ($totalAlpa >= 8) { $statusAkademik = 'Surat Peringatan 1 (SP1) & Kompensasi'; }
        elseif ($totalAlpa > 0) { $statusAkademik = 'Wajib Kompensasi (' . $jamKompensasi . ' Jam)'; }
        else { $statusAkademik = 'Aktif (Aman)'; }

        $mhs->update([
            'total_jam_alpa' => $totalAlpa,
            'jam_kompensasi' => $jamKompensasi,
            'status_akademik' => $statusAkademik,
        ]);

        return back()->with('success', "Presensi {$mhs->user->name} dicatat. Status: {$statusAkademik}");
    }

    public function logout(Request $request)
    {
        $wasAdmin = Auth::check() && Auth::user()->role === 'admin';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect($wasAdmin ? '/admin/login' : '/login');
    }
}