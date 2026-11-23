<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('idrole', 'asc')->get();
        return view('role.index', compact('roles'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:45',
        ]);

        Role::create($validated);

        return redirect()->route('role.index')->with('success', 'Data role berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'nama_role' => 'required|string|max:45',
        ]);

        $role->update($validated);

        return redirect()->route('role.index')->with('success', 'Data role berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        try {
            $role->delete();
            return redirect()->route('role.index')->with('success', 'Data role berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('role.index')->with('error', 'Role tidak bisa dihapus karena masih digunakan oleh data user.');
        }
    }
}
