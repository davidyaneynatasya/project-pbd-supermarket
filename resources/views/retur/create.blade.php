@extends('layouts.app')

@section('title', 'Buat Retur Barang')
@section('header', 'Buat Transaksi Retur Barang')
@section('subheader', 'Catat item barang yang diretur berdasarkan nota penerimaan')

@section('header-action')
    <a href="{{ route('retur.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <form action="{{ route('retur.create') }}" method="GET" class="max-w-xl">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Nota Penerimaan</label>
                <select name="idpenerimaan" onchange="this.form.submit()" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">-- Pilih Penerimaan --</option>
                    @foreach ($penerimaans as $pn)
                        <option value="{{ $pn->idpenerimaan }}" {{ (string) $selectedPenerimaan === (string) $pn->idpenerimaan ? 'selected' : '' }}>
                            Penerimaan {{ $pn->idpenerimaan }} (Pengadaan {{ $pn->idpengadaan }} - {{ $pn->nama_vendor }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        @if ($selectedPenerimaan && $detailPenerimaan->count() > 0)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <form action="{{ route('retur.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="idpenerimaan" value="{{ $selectedPenerimaan }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Petugas / User</label>
                            <select name="iduser" required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                <option value="">-- Pilih User --</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->iduser }}" {{ old('iduser', session('auth_user.iduser')) == $u->iduser ? 'selected' : '' }}>
                                        {{ $u->username }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Alasan Retur</label>
                            <input type="text" name="alasan" value="{{ old('alasan') }}" placeholder="Contoh: Barang rusak / tidak sesuai"
                                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Barang</th>
                                    <th class="px-4 py-3">Satuan</th>
                                    <th class="px-4 py-3">Jumlah Diterima</th>
                                    <th class="px-4 py-3 w-36">Jumlah Diretur</th>
                                    <th class="px-4 py-3">Catatan Item</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($detailPenerimaan as $idx => $d)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-500">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3 font-medium text-slate-900">
                                            {{ $d->nama_barang }}
                                            <input type="hidden" name="items[{{ $idx }}][iddetail_penerimaan]" value="{{ $d->iddetail_penerimaan }}">
                                        </td>
                                        <td class="px-4 py-3 text-slate-600">{{ $d->nama_satuan ?? '-' }}</td>
                                        <td class="px-4 py-3 text-slate-700">{{ $d->jumlah_terima }}</td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="items[{{ $idx }}][jumlah]" value="{{ old("items.$idx.jumlah", 0) }}" min="0" max="{{ $d->jumlah_terima }}" required
                                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" name="items[{{ $idx }}][alasan_item]" value="{{ old("items.$idx.alasan_item") }}" placeholder="Opsional"
                                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                            Simpan Retur
                        </button>
                        <a href="{{ route('retur.index') }}"
                           class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        @elseif ($selectedPenerimaan)
            <div class="bg-white rounded-xl border border-slate-200 p-6 text-sm text-slate-500">
                Tidak ada detail barang pada penerimaan {{ $selectedPenerimaan }}.
            </div>
        @endif
    </div>
@endsection
