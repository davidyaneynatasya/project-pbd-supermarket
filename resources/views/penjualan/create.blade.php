@extends('layouts.app')

@section('title', 'Buat Transaksi Penjualan')
@section('header', 'Buat Transaksi Penjualan')
@section('subheader', 'Input transaksi kasir menggunakan margin aktif dan stok terkini')

@section('header-action')
    <a href="{{ route('penjualan.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form action="{{ route('penjualan.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kasir / User</label>
                    <select name="iduser" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih User --</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->iduser }}" {{ old('iduser') == $u->iduser ? 'selected' : '' }}>
                                {{ $u->username }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Margin Penjualan</label>
                    <select name="idmargin" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        @foreach ($margins as $m)
                            <option value="{{ $m->idmargin_penjualan }}"
                                {{ (string) old('idmargin', $marginAktif->idmargin_penjualan ?? '') === (string) $m->idmargin_penjualan ? 'selected' : '' }}>
                                {{ $m->persen }}% {{ $m->status == 1 ? '(Aktif)' : '(Nonaktif)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-semibold text-slate-900">Daftar Barang Dijual</h3>
                    <button type="button" onclick="tambahBaris()"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                        + Tambah Item Barang
                    </button>
                </div>

                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full text-sm text-left" id="tabel-jual">
                        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Barang</th>
                                <th class="px-4 py-3 w-40">Jumlah</th>
                                <th class="px-4 py-3 w-28 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr>
                                <td class="px-4 py-3">
                                    <select name="items[0][idbarang]" required
                                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barangs as $b)
                                            <option value="{{ $b->idbarang }}">
                                                {{ $b->nama }} — Harga Jual: Rp {{ number_format($b->harga_jual, 0, ',', '.') }} (Stok: {{ $b->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[0][jumlah]" value="1" min="1" required
                                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" onclick="hapusBaris(this)"
                                            class="px-3 py-1.5 rounded-md text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-700 transition">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                    Proses Penjualan
                </button>
                <a href="{{ route('penjualan.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        let rowIndex = 1;
        const optionsHtml = `@foreach ($barangs as $b)<option value="{{ $b->idbarang }}">{{ $b->nama }} — Harga Jual: Rp {{ number_format($b->harga_jual, 0, ',', '.') }} (Stok: {{ $b->stok }})</option>@endforeach`;

        function tambahBaris() {
            const tbody = document.querySelector('tabel-jual tbody');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-4 py-3">
                    <select name="items[${rowIndex}][idbarang]" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih Barang --</option>
                        ${optionsHtml}
                    </select>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${rowIndex}][jumlah]" value="1" min="1" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </td>
                <td class="px-4 py-3 text-right">
                    <button type="button" onclick="hapusBaris(this)"
                            class="px-3 py-1.5 rounded-md text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-700 transition">
                        Hapus
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            rowIndex++;
        }

        function hapusBaris(btn) {
            const tbody = document.querySelector('tabel-jual tbody');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 item barang.');
            }
        }
    </script>
@endsection
