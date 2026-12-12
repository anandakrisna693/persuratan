
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mengubah status surat
        Schema::table('surats', function (Blueprint $table) {
            $table->string('status')
                ->default('meminta_persetujuan')
                ->change();

            $table->text('alasan_penolakan')
                ->nullable()
                ->after('status');
        });

        // Mengubah status berhasil lama menjadi disetujui
        DB::table('surats')
            ->where('status', 'berhasil')
            ->update(['status' => 'disetujui']);

        // Mengubah status penerima
        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->string('status')
                ->default('menunggu_persetujuan')
                ->change();
        });

        // Membuat tabel lampiran
        Schema::create('surat_lampirans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('surat_id')
                ->constrained('surats')
                ->onDelete('cascade');

            $table->string('nama_file');
            $table->string('path_file');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('ukuran')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_lampirans');

        DB::table('surats')
            ->where('status', 'disetujui')
            ->update(['status' => 'berhasil']);

        DB::table('surats')
            ->whereIn('status', ['meminta_persetujuan', 'ditolak'])
            ->update(['status' => 'gagal']);

        Schema::table('surats', function (Blueprint $table) {
            $table->dropColumn('alasan_penolakan');

            $table->enum('status', ['berhasil', 'gagal'])
                ->default('gagal')
                ->change();
        });

        DB::table('surat_penerimas')
            ->where('status', 'menunggu_persetujuan')
            ->update(['status' => 'gagal']);

        Schema::table('surat_penerimas', function (Blueprint $table) {
            $table->enum('status', ['berhasil', 'gagal'])
                ->default('gagal')
                ->change();
        });
    }
};
