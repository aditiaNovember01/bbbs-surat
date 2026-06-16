<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id(); // Primary Key, Auto Increment
            $table->foreignId('id_pengguna')->constrained('users')->onDelete('cascade'); // Foreign Key ke tabel users
            $table->string('nama_pemohon', 100); // Nama warga yang mengajukan surat
            $table->string('nik', 20)->nullable(); // NIK pemohon (opsional)
            $table->text('alamat'); // Alamat lengkap pemohon
            $table->string('jenis_surat', 100); // Misalnya: "Surat Keterangan Miskin"
            $table->text('keterangan_tambahan')->nullable(); // Keterangan lain jika diperlukan
            $table->string('file_surat', 255)->nullable(); // Path/file surat (jika sudah dibuat PDF)
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Balikkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
