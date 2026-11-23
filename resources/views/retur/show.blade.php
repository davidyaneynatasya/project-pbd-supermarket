@extends('layouts.app')

@php $idR = $retur->idretur ?? ($retur->idretur?? ''); @endphp

@section('title', 'Detail Retur ' . $idR)
@section('header', 'Detail Retur Barang ' . $idR)
@section('subheader', 'Rincian item yang dikembalikan pada transaksi retur')

@section('header-action')
    <a href="{{ route('retur.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs">Tanggal</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $retur->created_at }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">No. Penerimaan</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $retur->idpenerimaan }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Petugas</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $retur->username ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs">Alasan</p>
                    <p class="font-medium text-slate-900 mt-0.5">{{ $retur->alasan ?? '-' }}</p>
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
                            <th class="px-6 py-3.5">Jumlah Diretur</th>
                            <th class="px-6 py-3.5">Alasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($details as $i => $d)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $d->nama_barang }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $d->nama_satuan ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $d->jumlah }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $d->alasan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
