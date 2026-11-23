@extends('layouts.app')

@section('title', 'Detail Kartu Stok ' . $kartu->idkartu_stok)
@section('header', 'Detail Mutasi Kartu Stok ' . $kartu->idkartu_stok)
@section('subheader', 'Rincian catatan mutasi barang pada kartu stok')

@section('header-action')
    <a href="{{ route('kartu_stok.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Kartu Stok
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-3xl">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <dt class="text-xs text-slate-500">ID Kartu Stok</dt>
                <dd class="font-semibold text-slate-900 mt-1">{{ $kartu->idkartu_stok }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Waktu Pencatatan</dt>
                <dd class="font-medium text-slate-900 mt-1">{{ $kartu->created_at ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Barang</dt>
                <dd class="font-semibold text-slate-900 mt-1">{{ $kartu->nama_barang ?? '-' }} ({{ $kartu->idbarang }})</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Satuan</dt>
                <dd class="font-medium text-slate-700 mt-1">{{ $kartu->nama_satuan ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Jenis Transaksi</dt>
                <dd class="mt-1">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                        {{ $kartu->jenis_transaksi ?? '-' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">ID Transaksi</dt>
                <dd class="font-medium text-slate-700 mt-1">{{ $kartu->idtransaksi ? $kartu->idtransaksi : '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Jumlah Masuk</dt>
                <dd class="font-semibold text-emerald-700 mt-1">+{{ $kartu->masuk ?? 0 }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Jumlah Keluar</dt>
                <dd class="font-semibold text-rose-700 mt-1">-{{ $kartu->keluar ?? 0 }}</dd>
            </div>
            <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                <dt class="text-xs text-slate-500">Saldo Stock Tercatat</dt>
                <dd class="text-lg font-bold text-slate-900 mt-1">{{ $kartu->stock ?? 0 }}</dd>
            </div>
        </dl>
    </div>
@endsection
