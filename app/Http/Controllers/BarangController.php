<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Satuan;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
       $barangs = DB::table('barang')
            ->join('satuan', 'barang.idsatuan', '=', 'satuan.idsatuan')
            ->select(
                'barang.idbarang',
                'barang.jenis',
                'barang.nama',
                'barang.harga',
                'barang.status',
                'satuan.nama_satuan'
            )
            ->get();
        $marginAktif = DB::table('margin_penjualan')
            ->where('status', 1)
            ->value('idmargin_penjualan');

        foreach ($barangs as $item) {
            $item->stok = DB::scalar('SELECT f_get_stok_barang(?)', [$item->idbarang]);
            $item->harga_jual = $marginAktif
                ? DB::scalar('SELECT f_hitung_harga_jual(?, ?)', [$item->idbarang, $marginAktif])
                : $item->harga;
        }

        return view('barang.index', compact('barangs'));
    }

   public function create()
    {
        $satuans = Satuan::where('status', 1)->orderBy('nama_satuan')->get();
        return view('barang.create', compact('satuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'    => 'required|in:M,N',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga'    => 'required|integer|min:0',
            'status'   => 'required|in:0,1',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $satuans = Satuan::orderBy('nama_satuan')->get();
        return view('barang.edit', compact('barang', 'satuans'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'jenis'    => 'required|in:M,N',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga'    => 'required|integer|min:0',
            'status'   => 'required|in:0,1',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        try {
            $barang->delete();
            return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            $barang->update(['status' => 0]);
            return redirect()->route('barang.index')->with('error', 'Barang sudah dipakai transaksi, jadi statusnya diubah menjadi Nonaktif.');
        }
    }
}
