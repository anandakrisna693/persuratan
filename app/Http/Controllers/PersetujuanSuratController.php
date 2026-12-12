<?php

namespace App\Http\Controllers;

use App\Mail\EmailLangsungMail;
use App\Models\Surat;
use App\Role;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PersetujuanSuratController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === Role::Pegawai, 403);

        $surats = Surat::with(['pengirim', 'penerimas'])
            ->where('status', 'meminta_persetujuan')
            ->latest()
            ->paginate(10);

        return view('persetujuan-surat.index', compact('surats'));
    }

    // Detail surat yang menunggu persetujuan
    public function show(Surat $surat)
    {
        abort_unless(Auth::user()->role === Role::Pegawai, 403);

        abort_unless(
            $surat->status === 'meminta_persetujuan',
            404
        );

        $surat->load(['pengirim', 'penerimas']);

        // Mengambil lampiran surat
        $lampirans = DB::table('surat_lampirans')
            ->where('surat_id', $surat->id)
            ->get();

        return view('persetujuan-surat.show', compact('surat', 'lampirans'));
    }

    // Menyetujui surat
    public function setujui(Surat $surat)
    {
        abort_unless(Auth::user()->role === Role::Pegawai, 403);

        abort_unless($surat->status === 'meminta_persetujuan', 404);

        $surat->load(['pengirim', 'penerimas']);

        // Mengambil lampiran surat
        $lampiran = DB::table('surat_lampirans')
            ->where('surat_id', $surat->id)
            ->get()
            ->map(function ($file) {
                $path = storage_path('app/public/'.$file->path_file);

                return new UploadedFile(
                    $path,
                    $file->nama_file,
                    $file->mime_type,
                    null,
                    true
                );
            })
            ->toArray();

        try {
            // Mengirim email kepada seluruh penerima
            Mail::to($surat->penerimas->pluck('email_penerima')->toArray())
                ->send(new EmailLangsungMail(
                    subjek: $surat->perihal,
                    pesan: $surat->isi_surat,
                    namaPengirim: $surat->pengirim->name,
                    emailPengirim: $surat->pengirim->email,
                    lampiran: $lampiran,
                ));

            // Memperbarui status surat setelah email berhasil dikirim
            DB::transaction(function () use ($surat) {
                $surat->update([
                    'status' => 'disetujui',
                ]);

                $surat->penerimas()->update([
                    'status' => 'berhasil',
                ]);
            });

            return redirect()->route('persetujuan-surat.index')
                ->with('success', 'Surat berhasil disetujui dan email telah dikirim.');

        } catch (Throwable $exception) {

            Log::error('Gagal mengirim surat setelah persetujuan.', [
                'surat_id' => $surat->id,
                'pegawai_id' => Auth::id(),
                'error' => $exception->getMessage(),
            ]);

            return back()->with(
                'error',
                'Surat gagal dikirim. Status surat tetap menunggu persetujuan.'
            );
        }
    }

    // Menolak surat
    public function tolak(Request $request, Surat $surat)
    {
        abort_unless(Auth::user()->role === Role::Pegawai, 403);

        abort_unless($surat->status === 'meminta_persetujuan', 404);

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($surat, $validated) {

            $surat->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $validated['alasan_penolakan'],
            ]);

            $surat->penerimas()->update([
                'status' => 'ditolak',
            ]);
        });

        return redirect()->route('persetujuan-surat.index')
            ->with('success', 'Surat berhasil ditolak.');
    }
}
