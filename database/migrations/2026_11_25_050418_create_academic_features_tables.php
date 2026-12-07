<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Mata Kuliah & Pengaturan Bobot Nilai Dosen (Total 100%)
        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mk')->unique();
            $table->string('nama_mk');
            $table->integer('sks')->default(3);
            $table->integer('bobot_tugas')->default(20);
            $table->integer('bobot_uts')->default(25);
            $table->integer('bobot_uas')->default(35);
            $table->integer('bobot_praktikum')->default(20);
            $table->timestamps();
        });

        // Tabel Nilai Mahasiswa per Mata Kuliah
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->onDelete('cascade');
            $table->decimal('nilai_tugas', 5, 2)->default(0);
            $table->decimal('nilai_uts', 5, 2)->default(0);
            $table->decimal('nilai_uas', 5, 2)->default(0);
            $table->decimal('nilai_praktikum', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->string('grade', 2)->default('E');
            $table->decimal('bobot_mutu', 3, 2)->default(0.00);
            $table->timestamps();
        });

        // Tabel Presensi Berbasis Jam per Pertemuan
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->onDelete('cascade');
            $table->integer('pertemuan_ke');
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa']);
            $table->integer('jumlah_jam')->default(2);
            $table->timestamps();
        });

        // Tambahkan kolom total jam alpa, kewajiban kompensasi, dan status SP/DO pada tabel mahasiswas
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswas', 'total_jam_alpa')) {
                $table->integer('total_jam_alpa')->default(0)->after('ipk');
                $table->integer('jam_kompensasi')->default(0)->after('total_jam_alpa');
                $table->string('status_akademik')->default('Aktif (Aman)')->after('jam_kompensasi');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensis');
        Schema::dropIfExists('nilais');
        Schema::dropIfExists('mata_kuliahs');
    }
};