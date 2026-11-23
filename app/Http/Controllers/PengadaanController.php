<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\DetailPengadaan;
use App\Models\Pengadaan;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaans = DB::table('pengadaan')
            ->join('vendor', 'pengadaan.vendor_idvendor', '=', 'vendor.idvendor')
            ->leftJoin('user', 'pengadaan.user_iduser', '=', 'user.iduser')
            ->select(
                'pengadaan.idpengadaan',
                'pengadaan.timestamp',
                'pengadaan.subtotal_nilai',
                'pengadaan.ppn',
                'pengadaan.total_nilai',
                'pengadaan.status',
                'vendor.nama_vendor',
                'user.username'
            )
            ->orderBy('pengadaan.idpengadaan', 'desc')
            ->get();

        return view('pengadaan.index', compact('pengadaans'));
    }

    public function show($id)
    {
        $pengadaan = DB::table('pengadaan')
            ->join('vendor', 'pengadaan.vendor_idvendor', '=', 'vendor.idvendor')
            ->leftJoin('user', 'pengadaan.user_iduser', '=', 'user.iduser')
            ->select(
                'pengadaan.*',
                'vendor.nama_vendor',
                'user.username'
            )
            ->where('pengadaan.idpengadaan', $id)
            ->firstOrFail();

        $details = DB::table('detail_pengadaan')
            ->join('barang', 'detail_pengadaan.idbarang', '=', 'barang.idbarang')
            ->leftJoin('satuan', 'barang.idsatuan', '=', 'satuan.idsatuan')
            ->select(
                'detail_pengadaan.*',
                'barang.nama as nama_barang',
                'satuan.nama_satuan'
            )
            ->where('detail_pengadaan.idpengadaan', $id)
            ->get();

        return view('pengadaan.show', compact('pengadaan', 'details'));
    }

    public function create()
    {
        $vendors = Vendor::where('status', '1')->orderBy('nama_vendor')->get();
        $barangs = Barang::where('status', 1)->orderBy('nama')->get();
        $users = DB::table('user')->orderBy('username')->get();

        return view('pengadaan.create', compact('vendors', 'barangs', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_idvendor' => 'required|exists:vendor,idvendor',
            'user_iduser'     => 'required|exists:user,iduser',
            'ppn_persen'      => 'nullable|numeric|min:0|max:100',
            'items'           => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang',
            'items.*.jumlah'   => 'required|integer|min:1',
            'items.*.harga_satuan' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $subtotalNilai = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $row) {
                $barang = Barang::findOrFail($row['idbarang']);
                $hargaSatuan = isset($row['harga_satuan']) && $row['harga_satuan'] !== null
                    ? (int) $row['harga_satuan']
                    : (int) $barang->harga;
                $jumlah = (int) $row['jumlah'];
                $subTotal = $hargaSatuan * $jumlah;

                $subtotalNilai += $subTotal;
                $preparedItems[] = [
                    'idbarang'     => $barang->idbarang,
                    'harga_satuan' => $hargaSatuan,
                    'jumlah'       => $jumlah,
                    'sub_total'    => $subTotal,
                ];
            }

            $ppnPersen = (float) ($validated['ppn_persen'] ?? 10);
            $ppnNilai = (int) round($subtotalNilai * ($ppnPersen / 100));
            $totalNilai = $subtotalNilai + $ppnNilai;

            $pengadaan = Pengadaan::create([
                'timestamp'      => now(),
                'user_iduser'    => $validated['user_iduser'],
                'vendor_idvendor'=> $validated['vendor_idvendor'],
                'subtotal_nilai' => $subtotalNilai,
                'ppn'            => $ppnNilai,
                'total_nilai'    => $totalNilai,
                'status'         => 'P', // P = Proses / Menunggu Penerimaan
            ]);

            foreach ($preparedItems as $item) {
                DetailPengadaan::create([
                    'harga_satuan' => $item['harga_satuan'],
                    'jumlah'       => $item['jumlah'],
                    'sub_total'    => $item['sub_total'],
                    'idbarang'     => $item['idbarang'],
                    'idpengadaan'  => $pengadaan->idpengadaan,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pengadaan.index', $pengadaan->idpengadaan)
                ->with('success', 'Transaksi pengadaan #' . $pengadaan->idpengadaan . 'berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pengadaan: ' . $e->getMessage());
        }
    }
}
