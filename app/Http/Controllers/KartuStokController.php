<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $idBarang = $request->query('idbarang');

        $barangs = DB::table('barang')
            ->orderBy('nama')
            ->get();

        $query = DB::table('kartu_stok as ks')
            ->join('barang as b', 'ks.idbarang', '=', 'b.idbarang')
            ->leftJoin('satuan as s', 'b.idsatuan', '=', 's.idsatuan')
            ->select(
                'ks.idkartu_stok',
                'ks.jenis_transaksi',
                'ks.masuk',
                'ks.keluar',
                'ks.stock',
                'ks.created_at',
                'ks.idtransaksi',
                'ks.idbarang',
                'b.nama as nama_barang',
                's.nama_satuan'
            );

        if (!empty($idBarang)) {
            $query->where('ks.idbarang', $idBarang);
        }

        $kartuStoks = $query
            ->orderByDesc('ks.created_at')
            ->orderByDesc('ks.idkartu_stok')
            ->get();

        $stokSaatIni = null;
        if (!empty($idBarang)) {
            try {
                $res = DB::selectOne('SELECT f_get_stok_barang(?) as stok', [(int) $idBarang]);
                $stokSaatIni = $res->stok ?? null;
            } catch (\Throwable $e) {
                $latest = DB::table('kartu_stok')
                    ->where('idbarang', $idBarang)
                    ->orderByDesc('created_at')
                    ->orderByDesc('idkartu_stok')
                    ->first();
                $stokSaatIni = $latest->stock ?? 0;
            }
        }

        return view('kartu_stok.index', compact('barangs', 'kartuStoks', 'idBarang', 'stokSaatIni'));
    }
}
