@extends('layouts.app')

@section('title', 'Tambah Vendor')
@section('header', 'Tambah Data Vendor')
@section('subheader', 'Tambahkan pemasok / vendor baru ke sistem')

@section('header-action')
    <a href="{{ route('vendor.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-2xl">
        <form action="{{ route('vendor.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Vendor</label>
                <input type="text" name="nama_vendor" value="{{ old('nama_vendor') }}" required
                       placeholder="Contoh: PT Sumber Makmur Jaya"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Badan Hukum</label>
                    <select name="badan_hukum"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih / Kosongkan --</option>
                        <option value="PT" {{ old('badan_hukum') === 'PT' ? 'selected' : '' }}>PT</option>
                        <option value="CV" {{ old('badan_hukum') === 'CV' ? 'selected' : '' }}>CV</option>
                        <option value="UD" {{ old('badan_hukum') === 'UD' ? 'selected' : '' }}>UD</option>
                        <option value="Firma" {{ old('badan_hukum') === 'Firma' ? 'selected' : '' }}>Firma</option>
                    </select>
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
                    Simpan Vendor
                </button>
                <a href="{{ route('vendor.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
