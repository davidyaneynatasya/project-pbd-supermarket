@extends('layouts.app')

@section('title', 'Buat Pengadaan')
@section('header', 'Buat Transaksi Pengadaan')
@section('subheader', 'Pilih vendor dan item barang yang ingin dipesan')

@section('header-action')
    <a href="{{ route('pengadaan.index') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form action="{{ route('pengadaan.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Vendor</label>
                    <select name="vendor_idvendor" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih Vendor --</option>
                        @foreach ($vendors as $v)
                            <option value="{{ $v->idvendor }}" {{ old('vendor_idvendor') == $v->idvendor ? 'selected' : '' }}>
                                {{ $v->nama_vendor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if (isset($users))
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Petugas / User</label>
                        <select name="user_iduser" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                            <option value="">-- Pilih User --</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->iduser }}" {{ old('iduser', session('auth_user.iduser')) == $u->iduser ? 'selected' : '' }}>
                                    {{ $u->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-semibold text-slate-900">Item Pengadaan</h3>
                    <button type="button" onclick="tambahBarisPengadaan()"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                        + Tambah Barang
                    </button>
                </div>

                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full text-sm text-left" id="tabel-pengadaan">
                        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Barang</th>
                                <th class="px-4 py-3 w-36">Jumlah</th>
                                <th class="px-4 py-3 w-48">Harga Satuan (Rp)</th>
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
                                            <option value="{{ $b->idbarang }}">{{ $b->nama }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[0][jumlah]" value="1" min="1" required
                                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[0][harga_satuan]" value="0" min="0" required
                                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" onclick="hapusBarisPengadaan(this)"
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
                    Simpan Pengadaan
                </button>
                <a href="{{ route('pengadaan.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        let idxPengadaan = 1;
        const opsiBarangPengadaan = `@foreach ($barangs as $b)<option value="{{ $b->idbarang }}">{{ $b->nama }}</option>@endforeach`;

        function tambahBarisPengadaan() {
            const tbody = document.querySelector('tabel-pengadaan tbody');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-4 py-3">
                    <select name="items[${idxPengadaan}][idbarang]" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">-- Pilih Barang --</option>
                        ${opsiBarangPengadaan}
                    </select>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${idxPengadaan}][jumlah]" value="1" min="1" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="items[${idxPengadaan}][harga_satuan]" value="0" min="0" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </td>
                <td class="px-4 py-3 text-right">
                    <button type="button" onclick="hapusBarisPengadaan(this)"
                            class="px-3 py-1.5 rounded-md text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-700 transition">
                        Hapus
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            idxPengadaan++;
        }

        function hapusBarisPengadaan(btn) {
            const tbody = document.querySelector('tabel-pengadaan tbody');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 item barang.');
            }
        }
    </script>
@endsection
