@extends('layouts.app')

@section('title', 'Riwayat Kartu Stok')
@section('header', 'Riwayat Kartu Stok')
@section('subheader', 'Pantau mutasi stok masuk, keluar, dan saldo terkini barang')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-wrap items-end justify-between gap-4">
            <form action="{{ route('kartu_stok.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Filter per Barang</label>
                    <select name="idbarang" onchange="this.form.submit()"
                            class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Semua Barang --</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->idbarang }}" {{ (string) $idBarang === (string) $b->idbarang ? 'selected' : '' }}>
                                {{ $b->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if ($idBarang)
                    <a href="{{ route('kartu_stok.index') }}"
                       class="mt-5 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                        Reset
                    </a>
                @endif
            </form>

            @if ($idBarang && !is_null($stokSaatIni))
                <div class="px-4 py-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-sm">
                    <span class="text-emerald-800">Stok Saat Ini:</span>
                    <strong class="text-emerald-900 ml-1">{{ $stokSaatIni }}</strong>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">ID</th>
                            <th class="px-6 py-3.5">Barang</th>
                            <th class="px-6 py-3.5">Satuan</th>
                            <th class="px-6 py-3.5">Jenis Transaksi</th>
                            <th class="px-6 py-3.5">ID Transaksi</th>
                            <th class="px-6 py-3.5">Masuk</th>
                            <th class="px-6 py-3.5">Keluar</th>
                            <th class="px-6 py-3.5">Stock</th>
                            <th class="px-6 py-3.5">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($kartuStoks as $ks)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $ks->idkartu_stok }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $ks->nama_barang ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $ks->nama_satuan ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $jenis = strtoupper((string) ($ks->jenis_transaksi ?? ''));
                                    @endphp

                                    @if ($jenis === 'M')
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                            Masuk
                                        </span>
                                    @elseif ($jenis === 'K')
                                        <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                            Keluar
                                        </span>
                                    @elseif ($jenis === 'R')
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                            Retur
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                            {{ $ks->jenis_transaksi ?? '-' }}
                                        </span>
                                    @endif
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">{{ $ks->idtransaksi ? $ks->idtransaksi : '-' }}</td>
                                        <td class="px-6 py-4 font-medium">
                                    @if ((int) ($ks->masuk ?? 0) > 0)
                                        <span class="text-emerald-700">+{{ (int) $ks->masuk }}</span>
                                    @else
                                        <span class="text-slate-400">0</span>
                                    @endif
                                        </td>
                                        <td class="px-6 py-4 font-medium">
                                    @if ((int) ($ks->keluar ?? 0) > 0)
                                        <span class="text-rose-700">-{{ (int) $ks->keluar }}</span>
                                    @else
                                        <span class="text-slate-400">0</span>
                                    @endif
                                    </td>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $ks->stock ?? 0 }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $ks->created_at ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-slate-500">
                                    Belum ada data mutasi pada kartu stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
