@extends('layouts.app')

@section('title', 'Daftar Pengadaan')
@section('header', 'Daftar Pengadaan Barang')
@section('subheader', 'Kelola nota pemesanan barang ke vendor')

@section('header-action')
    <a href="{{ route('pengadaan.create') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition shadow-sm">
        + Buat Pengadaan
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
                        <th class="px-6 py-3.5">Vendor</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($pengadaans as $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $p->idpengadaan }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $p->timestamp ?? ($p->created_at ?? '-') }}</td>
                            <td class="px-6 py-4 text-slate-800">{{ $p->nama_vendor ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $rawStatus = $p->status ?? $p->status_pengadaan ?? $pengadaan->status ?? $row->status ?? '';
                                    $st = strtoupper(trim((string) $rawStatus));
                                @endphp

                                @if ($st === 'D')
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                        Sebagian
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('pengadaan.show', $p->idpengadaan) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                    Detail
                                </a>
                                <a href="{{ route('penerimaan.create', ['idpengadaan' => $p->idpengadaan]) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-emerald-50 hover:bg-emerald-100 text-emerald-700 transition">
                                    Terima Barang
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data pengadaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
