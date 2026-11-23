<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $authUser = $request->session()->get('auth_user');

        if (!$authUser) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = (string) ($authUser['idrole'] ?? '');

        if (!empty($allowedRoles) && !in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Akses ditolak untuk role ' . ($authUser['nama_role'] ?? 'ini') . '.');
        }

        return $next($request);
    }
}
