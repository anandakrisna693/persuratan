<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Tolak request jika role user tidak ada di daftar role yang diizinkan.
     *
     * Contoh pemakaian di route:
     *   ->middleware('role:admin')
     *   ->middleware('role:petugas,dosen')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->user()?->role;

        // Bisa dipakai baik kolom role di-cast ke enum maupun masih string biasa
        $roleValue = $role instanceof \BackedEnum ? $role->value : $role;

        abort_unless(in_array($roleValue, $roles, true), 403);

        return $next($request);
    }
}
