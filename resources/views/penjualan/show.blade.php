@extends('layouts.app')

@section('title', 'Detail Penjualan ' . $penjualan->idpenjualan)
@section('header', 'Detail Penjualan ' . $penjualan->idpenjualan)
@section('subheader', 'Rincian item, subtotal, PPN, dan total transaksi')

@section('header-action')
    <a href="{{ route('penjualan.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs">Tanggal</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penjualan->created_at }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Kasir / User</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penjualan->username ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Margin</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ isset($penjualan->persen) ? $penjualan->persen . '%' : '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Subtotal</p>
                    <p class="font-medium text-slate-900 mt-0.5">Rp {{ number_format($penjualan->subtotal_nilai ?? 0, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">PPN</p>
                    <p class="font-medium text-slate-900 mt-0.5">Rp {{ number_format($penjualan->ppn ?? 0, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Total</p>
                    <p class="font-bold text-emerald-700 mt-0.5">Rp {{ number_format($penjualan->total_nilai ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">No</th>
                            <th class="px-6 py-3.5">Barang</th>
                            <th class="px-6 py-3.5">Satuan</th>
                            <th class="px-6 py-3.5">Harga Satuan</th>
                            <th class="px-6 py-3.5">Jumlah</th>
                            <th class="px-6 py-3.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($details as $i => $d)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $d->nama_barang }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $d->nama_satuan ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-700">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $d->jumlah }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-900">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
