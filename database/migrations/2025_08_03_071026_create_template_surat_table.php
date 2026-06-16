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
        Schema::create('template_surat', function (Blueprint $table) {
            $table->id(); // Primary Key, Auto Increment
            $table->string('jenis_surat', 100); // Nama jenis surat
            $table->longText('isi_template'); // HTML/template surat
            $table->timestamp('dibuat_pada')->useCurrent(); // Waktu dibuat
        });
    }

    /**
     * Balikkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_surat');
    }
};
