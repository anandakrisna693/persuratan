<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mhs = Mahasiswa::leftJoin(
            'users',
            'mahasiswa.users_id',
            '=',
            'users.id'
        )
            ->select(
                'mahasiswa.*',
                'users.name as nama',
                'users.email'
            )
            ->orderBy('mahasiswa.nim')
            ->get();

        return view('halaman.mahasiswa', compact('mhs'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('mahasiswa')->orderBy('name')->get();

        return view('tambahMahasiswa', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'users_id' => ['required', 'exists:users,id', 'unique:mahasiswa,users_id'],
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswa,nim'],
            'alamat' => ['required', 'string', 'max:1000'],
            'tgl_lahir' => ['required', 'date'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'j_kel' => ['required', 'in:L,P'],
            'no_telp' => ['required', 'string', 'max:15'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }
        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil disimpan.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus. Akun pengguna tetap tersimpan.');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        $user = $mahasiswa->user()->firstOrFail();

        return view('editMahasiswa', compact('mahasiswa', 'user'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id)],
            'alamat' => ['required', 'string', 'max:1000'],
            'tgl_lahir' => ['required', 'date'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'j_kel' => ['required', 'in:L,P'],
            'no_telp' => ['required', 'string', 'max:15'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $fotoLama = $mahasiswa->foto;

        if ($request->hasFile('foto')) {

            $validated['foto'] = $request->file('foto')
                ->store('mahasiswa', 'public');

        } else {

            unset($validated['foto']);
        }

        $mahasiswa->update($validated);

        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function pdf()
    {
        $mhs = Mahasiswa::all();
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mhs'));

        return $pdf->download('data-mahasiswa.pdf');
    }
}
