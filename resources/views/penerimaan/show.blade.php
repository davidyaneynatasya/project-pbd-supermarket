@extends('layouts.app')

@section('title', 'Detail Penerimaan ' . $penerimaan->idpenerimaan)
@section('header', 'Detail Penerimaan ' . $penerimaan->idpenerimaan)
@section('subheader', 'Rincian barang yang telah diterima dan masuk stok')

@section('header-action')
    <a href="{{ route('penerimaan.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs">Tanggal</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penerimaan->created_at }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">No. Pengadaan</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penerimaan->idpengadaan }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Vendor</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penerimaan->nama_vendor }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Petugas</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penerimaan->username ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Status</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $penerimaan->status }}</p>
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
                            <th class="px-6 py-3.5">Jumlah Diterima</th>
                            <th class="px-6 py-3.5">Harga Satuan Terima</th>
                            <th class="px-6 py-3.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($details as $i => $d)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $d->nama_barang }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $d->nama_satuan ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $d->jumlah_terima }}</td>
                                <td class="px-6 py-4 text-slate-700">Rp {{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-900">Rp {{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
