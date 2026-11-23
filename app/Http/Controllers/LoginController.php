<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (session()->has('auth_user')) {
            return redirect()->route($this->homeRouteForRole((int) session('auth_user.idrole')));
        }

        $roles = DB::table('role')->orderBy('idrole')->get();

        return view('auth.login', compact('roles'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'idrole'   => 'required|integer|exists:role,idrole',
        ]);

        $user = DB::table('user')
            ->join('role', 'user.idrole', '=', 'role.idrole')
            ->select(
                'user.iduser',
                'user.username',
                'user.password',
                'user.idrole',
                'role.nama_role'
            )
            ->where('user.username', $validated['username'])
            ->where('user.idrole', (int) $validated['idrole'])
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('username', 'idrole'))
                ->with('error', 'Username atau role yang dipilih tidak sesuai.');
        }

        $storedPassword = (string) $user->password;
        $passwordValid = str_starts_with($storedPassword, '$2y$') || str_starts_with($storedPassword, '$2a$')
            ? Hash::check($validated['password'], $storedPassword)
            : hash_equals($storedPassword, $validated['password']);

        if (!$passwordValid) {
            return back()
                ->withInput($request->only('username', 'idrole'))
                ->with('error', 'Password salah.');
        }

        $request->session()->regenerate();
        $request->session()->put('auth_user', [
            'iduser'    => (int) $user->iduser,
            'username'  => $user->username,
            'idrole'    => (int) $user->idrole,
            'nama_role' => $user->nama_role,
        ]);

        return redirect()
            ->route($this->homeRouteForRole((int) $user->idrole))
            ->with('success', 'Selamat datang, ' . $user->username . ' (' . $user->nama_role . ')!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }

    private function homeRouteForRole(int $idrole): string
    {
        return match ($idrole) {
            2       => 'penjualan.index',
            3       => 'penerimaan.index',
            4       => 'pengadaan.index',
            default => 'barang.index',
        };
    }
}
