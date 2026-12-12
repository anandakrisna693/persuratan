<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->string('tracking_token', 64)->nullable()->unique()->after('status_baca');
        });
    }

    public function down(): void
    {
        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->dropUnique(['tracking_token']);
            $table->dropColumn('tracking_token');
        });
    }
};
