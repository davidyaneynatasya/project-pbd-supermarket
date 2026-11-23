@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('header', 'Transaksi Penjualan')
@section('subheader', 'Riwayat transaksi kasir supermarket')

@section('header-action')
    <a href="{{ route('penjualan.create') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition shadow-sm">
        + Transaksi Baru
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">ID</th>
                        <th class="px-6 py-3.5">Tanggal / Waktu</th>
                        <th class="px-6 py-3.5">Kasir</th>
                        <th class="px-6 py-3.5">Margin</th>
                        <th class="px-6 py-3.5">Subtotal</th>
                        <th class="px-6 py-3.5">PPN</th>
                        <th class="px-6 py-3.5">Total</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($penjualans as $pj)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $pj->idpenjualan }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $pj->created_at }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $pj->username ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ isset($pj->persen) ? $pj->persen . '%' : '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">Rp {{ number_format($pj->subtotal_nilai ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-slate-600">Rp {{ number_format($pj->ppn ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-semibold text-emerald-700">Rp {{ number_format($pj->total_nilai ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('penjualan.show', $pj->idpenjualan) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
