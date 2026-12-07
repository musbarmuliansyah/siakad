<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'jurusan',
        'prodi',
        'semester',
        'kelas',
        'nik_encrypted',
        'ipk',
        'total_jam_alpa',
        'jam_kompensasi',
        'status_akademik',
    ];

    protected $casts = [
        'nik_encrypted' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}