@extends('layouts.app')

@php $idM = $margin->idmargin_penjualan ?? ($margin->idmargin ?? $margin->id); @endphp

@section('title', 'Edit Margin Penjualan')
@section('header', 'Edit Margin Penjualan ' . $idM)
@section('subheader', 'Perbarui nilai persentase atau status aktif margin')

@section('header-action')
    <a href="{{ route('margin.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 max-w-2xl">
        <form action="{{ route('margin.update', $idM) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Persentase Margin (%)</label>
                <input type="number" step="0.01" name="persen" value="{{ old('persen', $margin->persen) }}" min="0" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                <select name="status"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="1" {{ old('status', $margin->status ?? 0) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ (string) old('status', $margin->status ?? 0) === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                    Simpan Perubahan
                </button>
                <a href="{{ route('margin.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
