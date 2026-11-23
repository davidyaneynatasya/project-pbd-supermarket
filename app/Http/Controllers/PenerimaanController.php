<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaans = DB::table('penerimaan as pen')
            ->leftJoin('pengadaan as p', 'p.idpengadaan', '=', 'pen.idpengadaan')
            ->leftJoin('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->leftJoin('user as u', 'u.iduser', '=', 'pen.iduser')
            ->leftJoin('detail_penerimaan as dpen', 'dpen.idpenerimaan', '=', 'pen.idpenerimaan')
            ->groupBy(
                'pen.idpenerimaan',
                'pen.idpengadaan',
                'pen.status',
                'pen.created_at',
                'p.status',
                'v.nama_vendor',
                'u.username'
            )
            ->orderByDesc('pen.idpenerimaan')
            ->select(
                'pen.idpenerimaan',
                'pen.idpengadaan',
                'pen.status as status_penerimaan',
                'pen.created_at',
                'p.status as status_pengadaan',
                'v.nama_vendor',
                'u.username',
                DB::raw('COALESCE(SUM(dpen.jumlah_terima), 0) as total_item_diterima'),
                DB::raw('COALESCE(SUM(dpen.sub_total_terima), 0) as total_nilai_terima')
            )
            ->get();

        return view('penerimaan.index', compact('penerimaans'));
    }

    public function show($id)
    {
        $penerimaan = DB::table('penerimaan as pen')
            ->leftJoin('pengadaan as p', 'p.idpengadaan', '=', 'pen.idpengadaan')
            ->leftJoin('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->leftJoin('user as u', 'u.iduser', '=', 'pen.iduser')
            ->where('pen.idpenerimaan', $id)
            ->select(
                'pen.*',
                'p.status as status_pengadaan',
                'v.nama_vendor',
                'u.username'
            )
            ->first();

        if (!$penerimaan) {
            return redirect()->route('penerimaan.index')
                ->withErrors(['error' => 'Data penerimaan tidak ditemukan.']);
        }

        $details = DB::table('detail_penerimaan as dpen')
            ->join('barang as b', 'b.idbarang', '=', 'dpen.barang_idbarang')
            ->where('dpen.idpenerimaan', $id)
            ->select(
                'dpen.*',
                'b.nama as nama_barang'
            )
            ->get();

        return view('penerimaan.show', compact('penerimaan', 'details'));
    }

    public function create(Request $request)
    {
        $idPengadaan = $request->query('idpengadaan');

        $pengadaans = DB::table('pengadaan as p')
            ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->where('p.status', '!=', 'D')
            ->orderByDesc('p.idpengadaan')
            ->select('p.idpengadaan', 'p.timestamp', 'p.status', 'v.nama_vendor')
            ->get();

        $items = collect();
        if (!empty($idPengadaan)) {
            $items = DB::table('detail_pengadaan as dp')
                ->join('barang as b', 'b.idbarang', '=', 'dp.idbarang')
                ->leftJoin('penerimaan as pen', 'pen.idpengadaan', '=', 'dp.idpengadaan')
                ->leftJoin('detail_penerimaan as dpen', function ($join) {
                    $join->on('dpen.idpenerimaan', '=', 'pen.idpenerimaan')
                         ->on('dpen.barang_idbarang', '=', 'dp.idbarang');
                })
                ->where('dp.idpengadaan', $idPengadaan)
                ->groupBy(
                    'dp.iddetail_pengadaan',
                    'dp.idbarang',
                    'b.nama',
                    'dp.jumlah',
                    'dp.harga_satuan'
                )
                ->select(
                    'dp.iddetail_pengadaan',
                    'dp.idbarang',
                    'b.nama as nama_barang',
                    'dp.jumlah as jumlah_dipesan',
                    'dp.harga_satuan',
                    DB::raw('COALESCE(SUM(dpen.jumlah_terima), 0) as sudah_diterima'),
                    DB::raw('GREATEST(dp.jumlah - COALESCE(SUM(dpen.jumlah_terima), 0), 0) as sisa')
                )
                ->get();
        }

        return view('penerimaan.create', compact('pengadaans', 'items', 'idPengadaan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idpengadaan'                 => ['required', 'integer', 'exists:pengadaan,idpengadaan'],
            'items'                       => ['required', 'array', 'min:1'],
            'items.*.idbarang'            => ['required', 'integer', 'exists:barang,idbarang'],
            'items.*.jumlah_terima'       => ['required', 'integer', 'min:0'],
            'items.*.harga_satuan_terima' => ['required', 'integer', 'min:0'],
        ]);

        $idPengadaan = (int) $validated['idpengadaan'];
        $idUser = (int) (
            session('auth_user.iduser')
            ?? session('auth_user.id')
            ?? Auth::id()
            ?? 0
        );

        if ($idUser <= 0) {
            return back()->withInput()->withErrors([
                'error' => 'Session user tidak ditemukan. Silakan login kembali.',
            ]);
        }

        $pengadaan = DB::table('pengadaan')
            ->where('idpengadaan', $idPengadaan)
            ->first();

        if (!$pengadaan) {
            return back()->withInput()->withErrors([
                'idpengadaan' => 'Data pengadaan tidak ditemukan.',
            ]);
        }

        if ($pengadaan->status === 'D') {
            return back()->withInput()->withErrors([
                'idpengadaan' => 'Pengadaan ini sudah diterima tuntas (status D).',
            ]);
        }

        $totalDiterimaInput = collect($validated['items'])->sum('jumlah_terima');
        if ($totalDiterimaInput <= 0) {
            return back()->withInput()->withErrors([
                'items' => 'Minimal harus ada 1 barang dengan jumlah terima lebih dari 0.',
            ]);
        }

        DB::beginTransaction();
        try {
            foreach ($validated['items'] as $item) {
                $jumlahTerima = (int) $item['jumlah_terima'];
                if ($jumlahTerima <= 0) {
                    continue;
                }

                $idBarang = (int) $item['idbarang'];
                $hargaSatuan = (int) $item['harga_satuan_terima'];

                $dipesan = DB::table('detail_pengadaan')
                    ->where('idpengadaan', $idPengadaan)
                    ->where('idbarang', $idBarang)
                    ->value('jumlah');

                if (is_null($dipesan)) {
                    throw new \RuntimeException("Barang ID #{$idBarang} tidak ada pada pengadaan #{$idPengadaan}.");
                }

                $sudahTerima = DB::table('detail_penerimaan as dpen')
                    ->join('penerimaan as pen', 'pen.idpenerimaan', '=', 'dpen.idpenerimaan')
                    ->where('pen.idpengadaan', $idPengadaan)
                    ->where('dpen.barang_idbarang', $idBarang)
                    ->sum('dpen.jumlah_terima');

                $sisa = max(0, (int) $dipesan - (int) $sudahTerima);

                if ($jumlahTerima > $sisa) {
                    throw new \RuntimeException(
                        "Jumlah terima ({$jumlahTerima}) melebihi sisa yang belum diterima ({$sisa}) untuk barang ID #{$idBarang}."
                    );
                }

                DB::statement(
                    'CALL sp_proses_penerimaan(?, ?, ?, ?, ?)',
                    [
                        $idPengadaan,
                        $idUser,
                        $idBarang,
                        $jumlahTerima,
                        $hargaSatuan,
                    ]
                );
            }

            DB::commit();
            return redirect()->route('penerimaan.index')
                ->with('success', "Penerimaan untuk Pengadaan #{$idPengadaan} berhasil diproses.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors([
                'error' => $e->getMessage(),
            ]);
        }
    }
}
