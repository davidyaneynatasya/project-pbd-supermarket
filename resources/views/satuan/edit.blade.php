@extends('layouts.app')

@php $idSatuan = $satuan->idsatuan ?? ($satuan->id ?? ''); @endphp

@section('title', 'Edit Satuan')
@section('header', 'Edit Data Satuan ' . $idSatuan)
@section('subheader', 'Perbarui nama satuan barang')

@section('header-action')
    <a href="{{ route('satuan.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-2xl">
        <form action="{{ route('satuan.update', $idSatuan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Satuan</label>
                <input type="text" name="nama_satuan" value="{{ old('nama_satuan', $satuan->nama_satuan) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                    Simpan Perubahan
                </button>
                <a href="{{ route('satuan.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
