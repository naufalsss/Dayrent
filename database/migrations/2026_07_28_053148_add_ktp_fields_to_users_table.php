<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom NIK: Menyimpan 16-digit Nomor Induk Kependudukan penyewa
            $table->string('nik', 20)->nullable()->after('whatsapp_number');
            // Kolom KTP: Menyimpan path file foto KTP yang diunggah ke storage/public/ktp
            $table->string('ktp_image')->nullable()->after('nik');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'ktp_image']);
        });
    }
};
