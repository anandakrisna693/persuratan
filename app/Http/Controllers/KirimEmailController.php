<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\SuratPenerima;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class KirimEmailController extends Controller
{
    /**
     * Show the form for sending an email directly.
     */
    public function index(): View
    {
        Gate::authorize('kirimEmail');

        $surats = Surat::with(['penerimas'])
            ->withCount('penerimas')
            ->latest()
            ->paginate(10);

        return view('kirim-email.index', compact('surats'));
    }

    public function create(): View
    {
        Gate::authorize('kirimEmail');

        $users = User::select('id', 'name', 'email')
            ->where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        return view('kirim-email.create', compact('users'));
    }

    /**
     * Send the email immediately through the configured mailer.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('kirimEmail');

        $validated = $request->validate([
            'kepada' => ['required', 'array', 'min:1'],
            'kepada.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
            'perihal' => ['required', 'string', 'max:255'],
            'isi_surat' => ['required', 'string', 'max:10000'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip', 'max:5120'],
        ]);

        $user = $request->user();

        // Mengambil data penerima
        $penerima = User::whereIn('id', $validated['kepada'])
            ->where('id', '!=', $user->id)
            ->get();

        if ($penerima->count() !== count($validated['kepada'])) {
            return back()->withInput()
                ->with('error', 'Penerima tidak valid atau tidak boleh memilih akun sendiri.');
        }

        $fileTersimpan = [];

        try {
            DB::transaction(function () use ($validated, $user, $penerima, $request, &$fileTersimpan) {

                // Menyimpan surat dengan status menunggu persetujuan
                $surat = Surat::create([
                    'pengirim_id' => $user->id,
                    'perihal' => $validated['perihal'],
                    'isi_surat' => $validated['isi_surat'],
                    'status' => 'meminta_persetujuan',
                ]);

                // Menyimpan masing-masing penerima
                foreach ($penerima as $userPenerima) {
                    SuratPenerima::create([
                        'surat_id' => $surat->id,
                        'user_id' => $userPenerima->id,
                        'nama_penerima' => $userPenerima->name,
                        'email_penerima' => $userPenerima->email,
                        'status' => 'menunggu_persetujuan',
                        'status_baca' => 'belum_dibaca',
                        'tracking_token' => Str::random(64),
                    ]);
                }

                // Menyimpan lampiran ke storage
                if ($request->hasFile('lampiran')) {
                    foreach ($request->file('lampiran') as $file) {

                        $path = $file->store('lampiran-surat', 'public');

                        $fileTersimpan[] = $path;

                        DB::table('surat_lampirans')->insert([
                            'surat_id' => $surat->id,
                            'nama_file' => $file->getClientOriginalName(),
                            'path_file' => $path,
                            'mime_type' => $file->getMimeType(),
                            'ukuran' => $file->getSize(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            });

            return redirect()->route('kirim-email.index')
                ->with('success', 'Surat berhasil diajukan dan menunggu persetujuan Pegawai.');

        } catch (Throwable $exception) {

            // Menghapus file jika proses penyimpanan gagal
            foreach ($fileTersimpan as $path) {
                Storage::disk('public')->delete($path);
            }

            Log::error('Gagal menyimpan pengajuan surat.', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()->route('kirim-email.index')
                ->with('error', 'Pengajuan surat gagal disimpan. Silakan coba kembali.');
        }
    }

    public function tracking(string $token): Response
    {
        $penerima = SuratPenerima::where('tracking_token', $token)->first();

        if ($penerima && $penerima->status_baca === 'belum_dibaca') {
            $penerima->update([
                'status_baca' => 'sudah_dibaca',
            ]);
        }

        // Gambar GIF transparan 1x1 piksel
        $gif = base64_decode('R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');

        return response($gif, 200)
            ->header('Content-Type', 'image/gif')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function bukaSurat(string $token): View
    {
        $penerima = SuratPenerima::with('surat')
            ->where('tracking_token', $token)
            ->firstOrFail();

        if ($penerima->status_baca === 'belum_dibaca') {
            $penerima->update([
                'status_baca' => 'sudah_dibaca',
            ]);
        }

        return view('kirim-email.baca', compact('penerima'));
    }

    public function detailRiwayat(Surat $surat): View
    {
        Gate::authorize('kirimEmail');

        $surat->load(['pengirim', 'penerimas']);

        $lampirans = DB::table('surat_lampirans')
            ->where('surat_id', $surat->id)
            ->get();

        return view('kirim-email.detail', compact('surat', 'lampirans'));
    }
}
