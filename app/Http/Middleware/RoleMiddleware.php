<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $user = Auth::user();

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            abort(403, 'Akses Ditolak: Akun Anda dengan peran "'.$user->role.'" tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
