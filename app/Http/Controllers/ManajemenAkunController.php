<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ManajemenAkunController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === Role::Admin, 403);

        $akuns = User::latest()->paginate(10);

        return view('manajemen-akun.index', compact('akuns'));
    }

    public function edit(User $akun)
    {
        abort_unless(Auth::user()->role === Role::Admin, 403);

        return view('manajemen-akun.edit', compact('akun'));
    }

    public function update(Request $request, User $akun)
    {
        abort_unless(Auth::user()->role === Role::Admin, 403);

        // Admin tidak boleh mengubah role akunnya sendiri
        if ($akun->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::enum(Role::class)],
        ]);

        // Melindungi agar selalu ada minimal satu Admin
        if (
            $akun->role === Role::Admin &&
            $validated['role'] !== Role::Admin->value
        ) {
            $jumlahAdmin = User::where('role', Role::Admin->value)->count();

            if ($jumlahAdmin <= 1) {
                return back()->with('error', 'Minimal harus ada satu akun Admin.');
            }
        }

        $akun->update([
            'role' => Role::from($validated['role']),
        ]);

        return redirect()->route('manajemen-akun.index')
            ->with('success', 'Role akun berhasil diperbarui.');
    }
}
