@extends('layouts.app')

@section('title', 'Daftar Penerimaan Barang')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Penerimaan Barang</h1>
            <p class="text-sm text-slate-500">Riwayat transaksi penerimaan dan status penyelesaian pengadaan.</p>
        </div>
        <a href="{{ route('penerimaan.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-emerald-700">
            + Buat Penerimaan
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-slate-700">
                    <th class="px-4 py-3 font-semibold">ID Terima</th>
                    <th class="px-4 py-3 font-semibold">ID Pengadaan</th>
                    <th class="px-4 py-3 font-semibold">Vendor</th>
                    <th class="px-4 py-3 font-semibold">Petugas</th>
                    <th class="px-4 py-3 font-semibold text-right">Total Qty</th>
                    <th class="px-4 py-3 font-semibold text-right">Total Nilai (Rp)</th>
                    <th class="px-4 py-3 font-semibold">Status Pengadaan</th>
                    <th class="px-4 py-3 font-semibold">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($penerimaans as $row)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $row->idpenerimaan }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $row->idpengadaan }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $row->nama_vendor ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $row->username ?? '-' }}</td>
                        <td class="px-4 py-3 text-right text-slate-800">{{ $row->total_item_diterima }}</td>
                        <td class="px-4 py-3 text-right font-medium text-slate-800">
                            {{ number_format($row->total_nilai_terima, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            @if ($row->status_pengadaan === 'D')
                                <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                    Sebagian
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-slate-500">
                            Belum ada data penerimaan barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
