
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_penerimas', function (Blueprint $table) {
            // Lepaskan foreign key terlebih dahulu
            $table->dropForeign(['pegawai_id']);
            $table->dropForeign(['surat_id']);

            // Hapus unique index lama
            $table->dropUnique('surat_penerimas_surat_id_pegawai_id_unique');

            // Hapus kolom pegawai_id
            $table->dropColumn('pegawai_id');

            // Tambahkan user_id
            $table->foreignId('user_id')
                ->after('surat_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Pasang kembali foreign key surat_id
            $table->foreign('surat_id')
                ->references('id')
                ->on('surats')
                ->cascadeOnDelete();

            // Buat unique index baru
            $table->unique(['surat_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['surat_id']);

            $table->dropUnique('surat_penerimas_surat_id_user_id_unique');

            $table->dropColumn('user_id');

            $table->foreignId('pegawai_id')
                ->after('surat_id')
                ->constrained('pegawai')
                ->restrictOnDelete();

            $table->foreign('surat_id')
                ->references('id')
                ->on('surats')
                ->cascadeOnDelete();

            $table->unique(['surat_id', 'pegawai_id']);
        });
    }
};
