@extends('layouts.app')

@php $idVendor = $vendor->idvendor ?? ($vendor->id ?? ''); @endphp

@section('title', 'Edit Vendor')
@section('header', 'Edit Data Vendor #' . $idVendor)
@section('subheader', 'Perbarui informasi pemasok / vendor')

@section('header-action')
    <a href="{{ route('vendor.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-2xl">
        <form action="{{ route('vendor.update', $idVendor) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Vendor</label>
                <input type="text" name="nama_vendor" value="{{ old('nama_vendor', $vendor->nama_vendor) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Badan Hukum</label>
                    @php $bh = old('badan_hukum', $vendor->badan_hukum ?? ''); @endphp
                    <select name="badan_hukum"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih / Kosongkan --</option>
                        <option value="PT" {{ $bh === 'PT' ? 'selected' : '' }}>PT</option>
                        <option value="CV" {{ $bh === 'CV' ? 'selected' : '' }}>CV</option>
                        <option value="UD" {{ $bh === 'UD' ? 'selected' : '' }}>UD</option>
                        <option value="Firma" {{ $bh === 'Firma' ? 'selected' : '' }}>Firma</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                    @php $st = old('status', $vendor->status ?? 1); @endphp
                    <select name="status"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="1" {{ $st == 1 || $st === 'A' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (string) $st === '0' || $st === 'N' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                    Simpan Perubahan
                </button>
                <a href="{{ route('vendor.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
