<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Pastikan pengguna memiliki salah satu peran yang diizinkan.
     * Contoh pemakaian: ->middleware('role:admin') atau 'role:admin,kasir'.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Khusus pengguna dengan peran: '.implode(', ', $roles).'.');
        }

        return $next($request);
    }
}
