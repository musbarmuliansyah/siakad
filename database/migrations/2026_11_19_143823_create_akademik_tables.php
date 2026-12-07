<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    // Tabel data mahasiswa (Menyimpan NIK terenkripsi AES-256)
    Schema::create('mahasiswas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('nim')->unique();
        $table->text('nik_encrypted'); // Disimpan dalam bentuk ciphertext (Poin 5)
        $table->decimal('ipk', 3, 2)->default(0.00);
        $table->timestamps();
    });

    // Tabel Audit Log untuk menjaga Integrity nilai (Poin 2)
    Schema::create('audit_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Siapa yang mengubah
        $table->string('aksi'); // Contoh: "Update IPK Mahasiswa NIM 220101"
        $table->string('data_lama');
        $table->string('data_baru');
        $table->string('ip_address');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('akademik_tables');
    }
};
