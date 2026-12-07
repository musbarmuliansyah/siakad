<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AkademikController extends Controller
{
    // Simulasi Register Mahasiswa (Poin 5: Bcrypt + AES-256)
    public function storeMahasiswa(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hashing Bcrypt
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $user->id,
            'nim' => $request->nim,
            'nik_encrypted' => $request->nik, // Otomatis dienkripsi AES-256 oleh Model
            'ipk' => 3.50,
        ]);

        return back()->with('success', 'Data mahasiswa tersimpan dengan enkripsi!');
    }

    // Khusus Dosen: Update IPK + Pencatatan Audit Log (Poin 2: Integrity)
    public function updateIpk(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $ipkLama = $mhs->ipk;

        $mhs->update(['ipk' => $request->ipk_baru]);

        // Catat ke Audit Log agar perubahan tidak bisa disangkal (Non-repudiation & Integrity)
        DB::table('audit_logs')->insert([
            'user_id' => Auth::id() ?? 1,
            'aksi' => "Perubahan IPK NIM {$mhs->nim}",
            'data_lama' => $ipkLama,
            'data_baru' => $request->ipk_baru,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'IPK diperbarui dan tercatat di Audit Log.');
    }
}