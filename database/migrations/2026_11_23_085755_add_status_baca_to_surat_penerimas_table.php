<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->enum('status_baca', ['belum_dibaca', 'sudah_dibaca'])
                ->default('belum_dibaca')
                ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->dropColumn('status_baca');
        });
    }
};
