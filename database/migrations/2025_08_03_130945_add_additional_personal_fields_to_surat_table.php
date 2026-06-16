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
        Schema::table('surat', function (Blueprint $table) {
            $table->string('status_perkawinan')->nullable()->after('jenis_kelamin');
            $table->string('kewarganegaraan')->nullable()->after('status_perkawinan');
            $table->string('agama')->nullable()->after('kewarganegaraan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->dropColumn(['status_perkawinan', 'kewarganegaraan', 'agama']);
        });
    }
};
