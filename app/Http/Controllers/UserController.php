<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('user')
            ->join('role', 'user.idrole', '=', 'role.idrole')
            ->select(
                'user.iduser',
                'user.username',
                'user.idrole',
                'role.nama_role'
            )
            ->orderBy('user.iduser', 'asc')
            ->get();

        return view('user.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('nama_role')->get();
        return view('user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:4|max:100',
            'idrole'   => 'required|exists:role,idrole',
        ]);

        User::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'idrole'   => $validated['idrole'],
        ]);

        return redirect()->route('user.index')->with('success', 'Data user berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::orderBy('nama_role')->get();
        return view('user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'username' => 'required|string|max:45|unique:user,username,' . $id . ',iduser',
            'password' => 'nullable|string|min:4|max:100',
            'idrole'   => 'required|exists:role,idrole',
        ]);

        $data = [
            'username' => $validated['username'],
            'idrole'   => $validated['idrole'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        try {
            $user->delete();
            return redirect()->route('user.index')->with('success', 'Data user berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('user.index')->with('error', 'User tidak bisa dihapus karena sudah tercatat pada transaksi atau margin penjualan.');
        }
    }
}
