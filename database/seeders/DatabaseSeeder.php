<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // These credentials are for local demos only; rotate them before production use.
        $staffAccounts = [
            ['name' => 'Administrator DSTI', 'email' => 'admin@kampus.ac.id', 'password' => 'admin123', 'role' => 'admin'],
            ['name' => 'Dr. Samsul, M.Kom.', 'email' => 'dosen@kampus.ac.id', 'password' => 'dosen123', 'role' => 'dosen'],
            ['name' => 'Admin Akademik', 'email' => 'admin.akademik@kampus.ac.id', 'password' => 'password123', 'role' => 'admin'],
            ['name' => 'Dosen Informatika', 'email' => 'dosen.informatika@kampus.ac.id', 'password' => 'password123', 'role' => 'dosen'],
            ['name' => 'Dosen Akuntansi', 'email' => 'dosen.akuntansi@kampus.ac.id', 'password' => 'password123', 'role' => 'dosen'],
        ];

        foreach ($staffAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }

        $studentData = [
            [
                'name' => 'Musbar',
                'email' => 'musbar@kampus.ac.id',
                'password' => '220101001',
                'nim' => '220101001',
                'nik' => '1271012345678901',
                'ipk' => 3.75,
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'mahasiswa002@kampus.ac.id',
                'password' => 'password123',
                'nim' => '220101002',
                'nik' => '1271012345678902',
                'ipk' => 3.00,
            ],
            [
                'name' => 'Nabila Putri',
                'email' => 'mahasiswa003@kampus.ac.id',
                'password' => 'password123',
                'nim' => '220101003',
                'nik' => '1271012345678903',
                'ipk' => 3.00,
            ],
            [
                'name' => 'Farhan Ramadhan',
                'email' => 'mahasiswa004@kampus.ac.id',
                'password' => 'password123',
                'nim' => '220101004',
                'nik' => '1271012345678904',
                'ipk' => 2.00,
            ],
            [
                'name' => 'Siti Aisyah',
                'email' => 'mahasiswa005@kampus.ac.id',
                'password' => 'password123',
                'nim' => '220101005',
                'nik' => '1271012345678905',
                'ipk' => 4.00,
            ],
        ];

        $mahasiswasByNim = [];
        foreach ($studentData as $student) {
            $user = User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make($student['password']),
                    'role' => 'mahasiswa',
                ]
            );

            $mahasiswasByNim[$student['nim']] = Mahasiswa::updateOrCreate(
                ['nim' => $student['nim']],
                [
                    'user_id' => $user->id,
                    'jurusan' => 'Teknik Komputer dan Informatika',
                    'prodi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                    'semester' => 5,
                    'kelas' => 'A',
                    'nik_encrypted' => $student['nik'],
                    'ipk' => $student['ipk'],
                ]
            );
        }

        $courseData = [
            ['kode_mk' => 'IF303', 'nama_mk' => 'Basis Data Lanjut', 'sks' => 3, 'bobot_tugas' => 20, 'bobot_uts' => 25, 'bobot_uas' => 35, 'bobot_praktikum' => 20],
            ['kode_mk' => 'IF304', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'bobot_tugas' => 25, 'bobot_uts' => 20, 'bobot_uas' => 30, 'bobot_praktikum' => 25],
            ['kode_mk' => 'IF305', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'bobot_tugas' => 20, 'bobot_uts' => 30, 'bobot_uas' => 30, 'bobot_praktikum' => 20],
            ['kode_mk' => 'IF306', 'nama_mk' => 'Interaksi Manusia dan Komputer', 'sks' => 3, 'bobot_tugas' => 25, 'bobot_uts' => 25, 'bobot_uas' => 25, 'bobot_praktikum' => 25],
            ['kode_mk' => 'IF307', 'nama_mk' => 'Pengembangan Aplikasi Bergerak', 'sks' => 3, 'bobot_tugas' => 20, 'bobot_uts' => 20, 'bobot_uas' => 40, 'bobot_praktikum' => 20],
        ];

        $mataKuliahsByCode = [];
        foreach ($courseData as $course) {
            $mataKuliah = DB::table('mata_kuliahs')
                ->where('kode_mk', $course['kode_mk'])
                ->first();

            if (!$mataKuliah) {
                DB::table('mata_kuliahs')->insert(array_merge($course, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));

                $mataKuliah = DB::table('mata_kuliahs')
                    ->where('kode_mk', $course['kode_mk'])
                    ->first();
            }

            $mataKuliahsByCode[$course['kode_mk']] = $mataKuliah;
        }

        $gradeSamples = [
            ['nim' => '220101001', 'kode_mk' => 'IF303', 'scores' => ['tugas' => 90, 'uts' => 90, 'uas' => 90, 'praktikum' => 90]],
            ['nim' => '220101001', 'kode_mk' => 'IF304', 'scores' => ['tugas' => 90, 'uts' => 90, 'uas' => 90, 'praktikum' => 90]],
            ['nim' => '220101001', 'kode_mk' => 'IF305', 'scores' => ['tugas' => 90, 'uts' => 90, 'uas' => 90, 'praktikum' => 90]],
            ['nim' => '220101001', 'kode_mk' => 'IF306', 'scores' => ['tugas' => 80, 'uts' => 80, 'uas' => 80, 'praktikum' => 80]],
            ['nim' => '220101002', 'kode_mk' => 'IF304', 'scores' => ['tugas' => 82, 'uts' => 82, 'uas' => 82, 'praktikum' => 82]],
            ['nim' => '220101003', 'kode_mk' => 'IF305', 'scores' => ['tugas' => 75, 'uts' => 75, 'uas' => 75, 'praktikum' => 75]],
            ['nim' => '220101004', 'kode_mk' => 'IF306', 'scores' => ['tugas' => 65, 'uts' => 65, 'uas' => 65, 'praktikum' => 65]],
            ['nim' => '220101005', 'kode_mk' => 'IF307', 'scores' => ['tugas' => 95, 'uts' => 95, 'uas' => 95, 'praktikum' => 95]],
        ];

        foreach ($gradeSamples as $sample) {
            $mataKuliah = $mataKuliahsByCode[$sample['kode_mk']];
            $scores = $sample['scores'];
            $nilaiAkhir = ($scores['tugas'] * ($mataKuliah->bobot_tugas / 100))
                + ($scores['uts'] * ($mataKuliah->bobot_uts / 100))
                + ($scores['uas'] * ($mataKuliah->bobot_uas / 100))
                + ($scores['praktikum'] * ($mataKuliah->bobot_praktikum / 100));

            if ($nilaiAkhir >= 85) {
                $grade = 'A';
                $bobotMutu = 4.00;
            } elseif ($nilaiAkhir >= 75) {
                $grade = 'B';
                $bobotMutu = 3.00;
            } elseif ($nilaiAkhir >= 65) {
                $grade = 'C';
                $bobotMutu = 2.00;
            } elseif ($nilaiAkhir >= 50) {
                $grade = 'D';
                $bobotMutu = 1.00;
            } else {
                $grade = 'E';
                $bobotMutu = 0.00;
            }

            DB::table('nilais')->updateOrInsert(
                [
                    'mahasiswa_id' => $mahasiswasByNim[$sample['nim']]->id,
                    'mata_kuliah_id' => $mataKuliah->id,
                ],
                [
                    'nilai_tugas' => $scores['tugas'],
                    'nilai_uts' => $scores['uts'],
                    'nilai_uas' => $scores['uas'],
                    'nilai_praktikum' => $scores['praktikum'],
                    'nilai_akhir' => round($nilaiAkhir, 2),
                    'grade' => $grade,
                    'bobot_mutu' => $bobotMutu,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $attendanceSamples = [
            ['nim' => '220101001', 'kode_mk' => 'IF303', 'pertemuan_ke' => 1, 'status' => 'Hadir', 'jumlah_jam' => 2],
            ['nim' => '220101002', 'kode_mk' => 'IF304', 'pertemuan_ke' => 2, 'status' => 'Hadir', 'jumlah_jam' => 2],
            ['nim' => '220101003', 'kode_mk' => 'IF305', 'pertemuan_ke' => 3, 'status' => 'Izin', 'jumlah_jam' => 2],
            ['nim' => '220101004', 'kode_mk' => 'IF306', 'pertemuan_ke' => 4, 'status' => 'Sakit', 'jumlah_jam' => 2],
            ['nim' => '220101005', 'kode_mk' => 'IF307', 'pertemuan_ke' => 5, 'status' => 'Hadir', 'jumlah_jam' => 2],
        ];

        foreach ($attendanceSamples as $sample) {
            DB::table('presensis')->updateOrInsert(
                [
                    'mahasiswa_id' => $mahasiswasByNim[$sample['nim']]->id,
                    'mata_kuliah_id' => $mataKuliahsByCode[$sample['kode_mk']]->id,
                    'pertemuan_ke' => $sample['pertemuan_ke'],
                ],
                [
                    'status' => $sample['status'],
                    'jumlah_jam' => $sample['jumlah_jam'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $nilaiByMahasiswa = DB::table('nilais')
            ->join('mata_kuliahs', 'nilais.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->whereIn('nilais.mahasiswa_id', array_map(
                fn (Mahasiswa $mahasiswa) => $mahasiswa->id,
                $mahasiswasByNim
            ))
            ->get(['nilais.mahasiswa_id', 'nilais.bobot_mutu', 'mata_kuliahs.sks'])
            ->groupBy('mahasiswa_id');

        foreach ($mahasiswasByNim as $mahasiswa) {
            $nilaiMahasiswa = $nilaiByMahasiswa->get($mahasiswa->id, collect());
            $totalSks = $nilaiMahasiswa->sum('sks');

            if ($totalSks > 0) {
                $totalMutu = $nilaiMahasiswa->sum(fn ($nilai) => $nilai->bobot_mutu * $nilai->sks);
                $mahasiswa->update(['ipk' => round($totalMutu / $totalSks, 2)]);
            }
        }
    }
}
