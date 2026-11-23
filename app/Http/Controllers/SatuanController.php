<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Satuan;

class SatuanController extends Controller
{
    public function index()
    {
        $satuans = Satuan::orderBy('idsatuan', 'desc')->get();
        return view('satuan.index', compact('satuans'));
    }

    public function create()
    {
        return view('satuan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        Satuan::create($validated);

        return redirect()->route('satuan.index')->with('success', 'Data satuan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $satuan = Satuan::findOrFail($id);
        return view('satuan.edit', compact('satuan'));
    }

    public function update(Request $request, $id)
    {
        $satuan = Satuan::findOrFail($id);

        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        $satuan->update($validated);

        return redirect()->route('satuan.index')->with('success', 'Data satuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $satuan = Satuan::findOrFail($id);

        try {
            $satuan->delete();
            return redirect()->route('satuan.index')->with('success', 'Data satuan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Jika sudah dipakai tabel barang (foreign key), nonaktifkan saja statusnya
            $satuan->update(['status' => 0]);
            return redirect()->route('satuan.index')->with('error', 'Satuan sedang dipakai data barang, jadi statusnya diubah menjadi Nonaktif.');
        }
    }
}
