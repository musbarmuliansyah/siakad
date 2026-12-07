<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom role & face_descriptor ke tabel users jika belum ada
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('mahasiswa');
            }
            if (!Schema::hasColumn('users', 'face_descriptor')) {
                $table->text('face_descriptor')->nullable();
            }
        });

        // Buat tabel mahasiswas
        if (!Schema::hasTable('mahasiswas')) {
            Schema::create('mahasiswas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('nim')->unique();
                $table->text('nik_encrypted');
                $table->decimal('ipk', 3, 2)->default(0.00);
                $table->timestamps();
            });
        }

        // Buat tabel audit_logs
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('aksi');
                $table->string('data_lama');
                $table->string('data_baru');
                $table->string('ip_address');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('mahasiswas');
    }
};