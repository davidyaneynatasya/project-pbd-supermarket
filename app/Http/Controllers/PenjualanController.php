<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\MarginPenjualan;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = DB::table('penjualan')
            ->leftJoin('user', 'penjualan.iduser', '=', 'user.iduser')
            ->leftJoin('margin_penjualan', 'penjualan.idmargin_penjualan', '=', 'margin_penjualan.idmargin_penjualan')
            ->select(
                'penjualan.idpenjualan',
                'penjualan.created_at',
                'penjualan.subtotal_nilai',
                'penjualan.ppn',
                'penjualan.total_nilai',
                'user.username',
                'margin_penjualan.persen'
            )
            ->orderBy('penjualan.idpenjualan', 'desc')
            ->get();

        return view('penjualan.index', compact('penjualans'));
    }

    public function show($id)
    {
        $penjualan = DB::table('penjualan')
            ->leftJoin('user', 'penjualan.iduser', '=', 'user.iduser')
            ->leftJoin('margin_penjualan', 'penjualan.idmargin_penjualan', '=', 'margin_penjualan.idmargin_penjualan')
            ->select(
                'penjualan.*',
                'user.username',
                'margin_penjualan.persen'
            )
            ->where('penjualan.idpenjualan', $id)
            ->firstOrFail();

        $details = DB::table('detail_penjualan')
            ->join('barang', 'detail_penjualan.idbarang', '=', 'barang.idbarang')
            ->leftJoin('satuan', 'barang.idsatuan', '=', 'satuan.idsatuan')
            ->select(
                'detail_penjualan.*',
                'barang.nama as nama_barang',
                'satuan.nama_satuan'
            )
            ->where('detail_penjualan.penjualan_idpenjualan', $id)
            ->get();

        return view('penjualan.show', compact('penjualan', 'details'));
    }

    public function create()
    {
        $users = DB::table('user')->orderBy('username')->get();
        $margins = MarginPenjualan::orderByDesc('status')->orderByDesc('idmargin_penjualan')->get();
        $marginAktif = MarginPenjualan::where('status', 1)->first();

        $barangs = Barang::where('status', 1)->orderBy('nama')->get();
        foreach ($barangs as $b) {
            $b->stok = (int) DB::scalar('SELECT f_get_stok_barang(?)', [$b->idbarang]);
            $b->harga_jual = $marginAktif
                ? (int) DB::scalar('SELECT f_hitung_harga_jual(?, ?)', [$b->idbarang, $marginAktif->idmargin_penjualan])
                : (int) $b->harga;
        }

        return view('penjualan.create', compact('users', 'margins', 'marginAktif', 'barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'iduser'           => 'required|exists:user,iduser',
            'idmargin'         => 'required|exists:margin_penjualan,idmargin_penjualan',
            'items'            => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang',
            'items.*.jumlah'   => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            foreach ($validated['items'] as $row) {
                $idBarang = (int) $row['idbarang'];
                $jumlah = (int) $row['jumlah'];


                $stokTersedia = (int) DB::scalar('SELECT f_get_stok_barang(?)', [$idBarang]);
                if ($jumlah > $stokTersedia) {
                    $namaBarang = Barang::where('idbarang', $idBarang)->value('nama') ?? ('ID #' . $idBarang);
                    throw new \RuntimeException("Stok {$namaBarang} tidak mencukupi (tersedia: {$stokTersedia}, diminta: {$jumlah}).");
                }

                // Panggil SP sesuai urutan parameter: (p_iduser, p_idmargin, p_idbarang, p_jumlah)
                DB::statement('CALL sp_proses_penjualan(?, ?, ?, ?)', [
                    (int) $validated['iduser'],
                    (int) $validated['idmargin'],
                    $idBarang,
                    $jumlah,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('penjualan.index')
                ->with('success', 'Transaksi penjualan berhasil diproses.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal memproses penjualan: ' . $e->getMessage());
        }
    }
}
