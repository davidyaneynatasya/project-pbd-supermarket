<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('idvendor', 'desc')->get();
        return view('vendor.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status'      => 'required|in:0,1',
        ]);

        Vendor::create($validated);

        return redirect()->route('vendor.index')->with('success', 'Data vendor berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('vendor.edit', compact('vendor'));

        $validated = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status'      => 'required|in:0,1',
        ]);
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $validated = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status'      => 'required|in:0,1',
        ]);

        $vendor->update($validated);

        return redirect()->route('vendor.index')->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);

        try {
            $vendor->delete();
            return redirect()->route('vendor.index')->with('success', 'Data vendor berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            $vendor->update(['status' => '0']);
            return redirect()->route('vendor.index')->with('error', 'Vendor sudah dipakai pada transaksi pengadaan, jadi statusnya diubah menjadi Nonaktif.');
        }
    }
}
