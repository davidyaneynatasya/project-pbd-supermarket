@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('header', 'Tambah Data Barang')
@section('subheader', 'Input barang baru beserta satuan dan harga dasarnya')

@section('header-action')
    <a href="{{ route('barang.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-2xl">
        <form action="{{ route('barang.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Barang</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required
                       placeholder="Contoh: Minyak Goreng 2L"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Satuan</label>
                <select name="idsatuan" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">-- Pilih Satuan --</option>
                    @foreach ($satuans as $s)
                        <option value="{{ $s->idsatuan }}" {{ old('idsatuan') == $s->idsatuan ? 'selected' : '' }}>
                            {{ $s->nama_satuan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga Dasar (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', 0) }}" min="0" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                    <select name="status"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (string) old('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                    Simpan Barang
                </button>
                <a href="{{ route('barang.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
