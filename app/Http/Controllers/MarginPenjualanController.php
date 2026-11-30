<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MarginPenjualan;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        $margins = DB::table('margin_penjualan')
            ->leftJoin('user', 'margin_penjualan.iduser', '=', 'user.iduser')
            ->select(
                'margin_penjualan.idmargin_penjualan',
                'margin_penjualan.persen',
                'margin_penjualan.status',
                'margin_penjualan.iduser',
                'user.username'
            )
            ->orderBy('margin_penjualan.idmargin_penjualan', 'desc')
            ->get();

        return view('margin.index', compact('margins'));
    }

    public function create()
    {
        $users = DB::table('user')->orderBy('username')->get();
        return view('margin.create', compact('users'));
    }

    public function store(Request $request)
{
    $idUser = (int) (
        session('auth_user.iduser')
        ?? session('auth_user.id')
        ?? 0
    );

    if ($idUser > 0 && !$request->filled('iduser')) {
        $request->merge(['iduser' => $idUser]);
    }

    $validated = $request->validate([
        'persen' => 'required|numeric|min:0|max:100',
        'status' => 'required|in:0,1',
        'iduser' => 'required|exists:user,iduser',
    ]);

    if ((int) $validated['status'] === 1) {
        MarginPenjualan::where('status', 1)->update(['status' => 0]);
    }

    MarginPenjualan::create($validated);

    return redirect()->route('margin.index')->with('success', 'Data margin penjualan berhasil ditambahkan.');
}
    public function edit($id)
    {
        $margin = MarginPenjualan::findOrFail($id);
        $users = DB::table('user')->orderBy('username')->get();
        return view('margin.edit', compact('margin', 'users'));
    }

    public function update(Request $request, $id)
    {
        $margin = MarginPenjualan::findOrFail($id);

        $idUser = (int) (
            session('auth_user.iduser')
            ?? session('auth_user.id')
            ?? $margin->iduser
            ?? 0
        );

        if ($idUser > 0 && !$request->filled('iduser')) {
        $request->merge(['iduser' => $idUser]);
        }

        $validated = $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1',
            'iduser' => 'required|exists:user,iduser',
        ]);

        if ((int) $validated['status'] === 1) {
            MarginPenjualan::where('idmargin_penjualan', '!=', $id)
                ->where('status', 1)
                ->update(['status' => 0]);
        }

        $margin->update($validated);

        return redirect()->route('margin.index')->with('success', 'Data margin penjualan berhasil diperbarui.');
    }

    public function aktifkan($id)
    {
        $margin = MarginPenjualan::findOrFail($id);

        MarginPenjualan::where('status', 1)->update(['status' => 0]);
        $margin->update(['status' => 1]);

        return redirect()->route('margin.index')->with('success', 'Margin ' . $margin->persen . '% berhasil diaktifkan.');
    }

    public function destroy($id)
    {
        $margin = MarginPenjualan::findOrFail($id);

        try {
            $margin->delete();
            return redirect()->route('margin.index')->with('success', 'Data margin penjualan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            $margin->update(['status' => 0]);
            return redirect()->route('margin.index')->with('error', 'Margin sudah dipakai transaksi penjualan, jadi statusnya diubah menjadi Nonaktif.');
        }
    }
}
