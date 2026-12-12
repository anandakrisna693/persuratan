<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JabatanController extends Controller
{
    public function index()
    {
        return view('halaman.jabatan', [
            'jabatan' => Jabatan::all(),
        ]);
    }

    public function create()
    {
        return view('tambahJabatan');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100', 'unique:jabatan,nama_jabatan'],
        ]);

        Jabatan::create($validated);

        return redirect()->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil disimpan.');
    }

    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $jabatan->delete();

        return redirect()
            ->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil dihapus.');
    }

    public function edit(Jabatan $jabatan): View
    {
        return view('editJabatan', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jabatan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jabatan', 'nama_jabatan')->ignore($jabatan->id),
            ],
        ]);

        $jabatan->update($validated);

        return redirect()->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil diperbarui.');
    }
}
