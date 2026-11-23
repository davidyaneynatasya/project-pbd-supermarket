<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailRetur;
use App\Models\ReturBarang;
use Illuminate\Support\Facades\DB;

class ReturBarangController extends Controller
{
    public function index()
    {
        $returs = DB::table('retur_barang')
            ->leftJoin('penerimaan', 'retur_barang.idpenerimaan', '=', 'penerimaan.idpenerimaan')
            ->leftJoin('user', 'retur_barang.iduser', '=', 'user.iduser')
            ->select(
                'retur_barang.*',
                'penerimaan.idpengadaan',
                'user.username'
            )
            ->orderBy('retur_barang.idretur', 'desc')
            ->get();

        return view('retur.index', compact('returs'));
    }

    public function show($id)
    {
        $retur = DB::table('retur_barang')
            ->leftJoin('penerimaan', 'retur_barang.idpenerimaan', '=', 'penerimaan.idpenerimaan')
            ->leftJoin('user', 'retur_barang.iduser', '=', 'user.iduser')
            ->select(
                'retur_barang.*',
                'penerimaan.idpengadaan',
                'user.username'
            )
            ->where('retur_barang.idretur', $id)
            ->firstOrFail();

        $details = DB::table('detail_retur')
            ->join('detail_penerimaan', 'detail_retur.iddetail_penerimaan', '=', 'detail_penerimaan.iddetail_penerimaan')
            ->join('barang', 'detail_penerimaan.barang_idbarang', '=', 'barang.idbarang')
            ->leftJoin('satuan', 'barang.idsatuan', '=', 'satuan.idsatuan')
            ->select(
                'detail_retur.*',
                'detail_penerimaan.harga_satuan_terima',
                'barang.nama as nama_barang',
                'satuan.nama_satuan'
            )
            ->where('detail_retur.idretur', $id)
            ->get();

        return view('retur.show', compact('retur', 'details'));
    }

    public function create(Request $request)
    {
        $penerimaans = DB::table('penerimaan')
            ->join('pengadaan', 'penerimaan.idpengadaan', '=', 'pengadaan.idpengadaan')
            ->join('vendor', 'pengadaan.vendor_idvendor', '=', 'vendor.idvendor')
            ->select(
                'penerimaan.idpenerimaan',
                'penerimaan.idpengadaan',
                'penerimaan.created_at',
                'vendor.nama_vendor'
            )
            ->orderBy('penerimaan.idpenerimaan', 'desc')
            ->get();

        $users = DB::table('user')->orderBy('username')->get();

        $selectedPenerimaan = $request->query('idpenerimaan');
        $detailPenerimaan = collect();

        if ($selectedPenerimaan) {
            $detailPenerimaan = DB::table('detail_penerimaan')
                ->join('barang', 'detail_penerimaan.barang_idbarang', '=', 'barang.idbarang')
                ->leftJoin('satuan', 'barang.idsatuan', '=', 'satuan.idsatuan')
                ->select(
                    'detail_penerimaan.iddetail_penerimaan',
                    'detail_penerimaan.barang_idbarang',
                    'detail_penerimaan.jumlah_terima',
                    'detail_penerimaan.harga_satuan_terima',
                    'barang.nama as nama_barang',
                    'satuan.nama_satuan'
                )
                ->where('detail_penerimaan.idpenerimaan', $selectedPenerimaan)
                ->get();
        }

        return view('retur.create', compact('penerimaans', 'users', 'selectedPenerimaan', 'detailPenerimaan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idpenerimaan'                    => 'required|exists:penerimaan,idpenerimaan',
            'iduser'                          => 'required|exists:user,iduser',
            'alasan'                          => 'nullable|string|max:255',
            'items'                           => 'required|array|min:1',
            'items.*.iddetail_penerimaan'     => 'required|exists:detail_penerimaan,iddetail_penerimaan',
            'items.*.jumlah'                  => 'required|integer|min:0',
            'items.*.alasan_item'             => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $retur = ReturBarang::create([
                'created_at'   => now(),
                'alasan'       => $validated['alasan'] ?? 'Retur barang',
                'idpenerimaan' => (int) $validated['idpenerimaan'],
                'iduser'       => (int) $validated['iduser'],
            ]);

            $adaItemDiretur = false;

            foreach ($validated['items'] as $row) {
                $jumlahRetur = (int) $row['jumlah'];
                if ($jumlahRetur <= 0) {
                    continue;
                }

                $adaItemDiretur = true;

                DetailRetur::create([
                    'jumlah'              => $jumlahRetur,
                    'alasan'              => $row['alasan_item'] ?? ($validated['alasan'] ?? 'Retur barang'),
                    'idretur'      => $retur->idretur,
                    'iddetail_penerimaan' => (int) $row['iddetail_penerimaan'],
                ]);
            }

            if (!$adaItemDiretur) {
                throw new \RuntimeException('Masukkan minimal 1 item dengan jumlah retur lebih dari 0.');
            }

            DB::commit();

            return redirect()
                ->route('retur.index')
                ->with('success', 'Transaksi retur #' . $retur->idretur
                 . ' berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal memproses retur: ' . $e->getMessage());
        }
    }
}
