@extends('layouts.app')

@section('title', 'Transaksi Retur Barang')
@section('header', 'Daftar Transaksi Retur Barang')
@section('subheader', 'Riwayat pengembalian/retur barang dari penerimaan')

@section('header-action')
    <a href="{{ route('retur.create') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition shadow-sm">
        + Buat Retur
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">ID Retur</th>
                        <th class="px-6 py-3.5">Tanggal / Waktu</th>
                        <th class="px-6 py-3.5">No. Penerimaan</th>
                        <th class="px-6 py-3.5">Petugas</th>
                        <th class="px-6 py-3.5">Alasan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($returs as $r)
                        @php $idR = $r->idretur ?? ($r->idretur?? null); @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $idR }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $r->created_at }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $r->idpenerimaan }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $r->username ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $r->alasan ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if ($idR)
                                    <a href="{{ route('retur.show', $idR) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada transaksi retur barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
