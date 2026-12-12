<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::leftJoin(
            'users',
            'pegawai.users_id',
            '=',
            'users.id'
        )
            ->leftJoin(
                'jabatan',
                'pegawai.jabatan_id',
                '=',
                'jabatan.id'
            )
            ->select(
                'pegawai.*',
                'users.name as nama',
                'users.email',
                'jabatan.nama_jabatan'
            )
            ->orderBy('pegawai.nip')
            ->get();

        return view('halaman.pegawai', compact('pegawai'));
    }

    public function create()
    {
        $users = User::whereNotIn(
            'id',
            Pegawai::select('users_id')
        )->orderBy('name')->get();

        $jabatan = Jabatan::orderBy('nama_jabatan')->get();

        return view('tambahPegawai', compact('users', 'jabatan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'users_id' => ['required', 'exists:users,id', 'unique:pegawai,users_id'],
            'jabatan_id' => ['required', 'exists:jabatan,id'],
            'nip' => ['required', 'string', 'max:30', 'unique:pegawai,nip'],
            'j_kel' => ['required', 'in:L,P'],
            'no_telp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string', 'max:1000'],
        ]);

        Pegawai::create($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil disimpan.');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $pegawai->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function edit(Pegawai $pegawai): View
    {
        $user = $pegawai->user()->firstOrFail();

        $jabatan = Jabatan::orderBy('nama_jabatan')->get();

        return view('editPegawai', compact('pegawai', 'user', 'jabatan'));
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $validated = $request->validate([
            'jabatan_id' => ['required', 'exists:jabatan,id'],
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawai', 'nip')->ignore($pegawai->id),
            ],
            'j_kel' => ['required', 'in:L,P'],
            'no_telp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string', 'max:1000'],
        ]);

        $pegawai->update($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }
}
