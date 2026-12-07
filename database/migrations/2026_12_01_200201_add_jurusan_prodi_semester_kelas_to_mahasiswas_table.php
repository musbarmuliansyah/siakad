<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswas', 'jurusan')) {
                $table->string('jurusan')->nullable();
            }
            if (!Schema::hasColumn('mahasiswas', 'prodi')) {
                $table->string('prodi')->nullable();
            }
            if (!Schema::hasColumn('mahasiswas', 'semester')) {
                $table->integer('semester')->default(1);
            }
            if (!Schema::hasColumn('mahasiswas', 'kelas')) {
                $table->string('kelas', 10)->default('A');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (Schema::hasColumns('mahasiswas', ['jurusan', 'prodi', 'semester', 'kelas'])) {
                $table->dropColumn(['jurusan', 'prodi', 'semester', 'kelas']);
            }
        });
    }
};