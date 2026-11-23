@extends('layouts.app')

@section('title', 'Input Penerimaan Barang')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Penerimaan Barang</h1>
            <p class="text-sm text-slate-500">Pilih pengadaan, lalu input jumlah barang yang diterima (otomatis dibatasi sisa pesanan).</p>
        </div>
        <a href="{{ route('penerimaan.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Kembali ke Daftar Penerimaan
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Pilih Pengadaan --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('penerimaan.create') }}" method="GET" class="space-y-2">
            <label for="idpengadaan" class="block text-sm font-semibold text-slate-700">
                Pilih Pengadaan
            </label>
            <select name="idpengadaan" id="idpengadaan" onchange="this.form.submit()"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <option value="">-- Pilih Pengadaan yang Belum Tuntas --</option>
                @foreach ($pengadaans as $p)
                    <option value="{{ $p->idpengadaan }}"
                        {{ (string) $idPengadaan === (string) $p->idpengadaan ? 'selected' : '' }}>
                        Pengadaan {{ $p->idpengadaan }} — {{ $p->nama_vendor }} (Status: {{ $p->status }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Form Detail Penerimaan --}}
    @if (!empty($idPengadaan))
        @if ($items->isNotEmpty())
            <form action="{{ route('penerimaan.store') }}" method="POST" id="formPenerimaan"
                  class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm space-y-5">
                @csrf
                <input type="hidden" name="idpengadaan" value="{{ $idPengadaan }}">

                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-semibold text-slate-800">
                        Daftar Barang — Pengadaan {{ $idPengadaan }}
                    </h2>
                    <span class="text-xs text-slate-500">
                        Harga satuan otomatis dari pengadaan (bisa diubah jika perlu)
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-slate-700">
                                <th class="px-4 py-3 font-semibold">Barang</th>
                                <th class="px-4 py-3 font-semibold text-right">Dipesan</th>
                                <th class="px-4 py-3 font-semibold text-right">Sudah Diterima</th>
                                <th class="px-4 py-3 font-semibold text-right">Sisa</th>
                                <th class="px-4 py-3 font-semibold text-right">Jumlah Terima</th>
                                <th class="px-4 py-3 font-semibold text-right">Harga Satuan (Rp)</th>
                                <th class="px-4 py-3 font-semibold text-right">Subtotal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $idx => $item)
                                @php
                                    $sisa = (int) $item->sisa;
                                    $defaultQty = old("items.$idx.jumlah_terima", $sisa > 0 ? $sisa : 0);
                                    $defaultHarga = old("items.$idx.harga_satuan_terima", (int) $item->harga_satuan);
                                    $defaultSub = (int) $defaultQty * (int) $defaultHarga;
                                @endphp
                                <tr class="item-row hover:bg-slate-50/60">
                                    <td class="px-4 py-3 font-medium text-slate-800">
                                        {{ $item->nama_barang }}
                                        <input type="hidden" name="items[{{ $idx }}][idbarang]" value="{{ $item->idbarang }}">
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-700">
                                        {{ $item->jumlah_dipesan }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-700">
                                        {{ $item->sudah_diterima }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-emerald-700 sisa-val">
                                        {{ $sisa }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <input type="number"
                                               name="items[{{ $idx }}][jumlah_terima]"
                                               value="{{ $defaultQty }}"
                                               min="0"
                                               max="{{ $sisa }}"
                                               {{ $sisa <= 0 ? 'readonly' : '' }}
                                               class="qty-input w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-right text-slate-900 focus:border-emerald-500 focus:outline-none {{ $sisa <= 0 ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-white' }}">
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <input type="number"
                                               name="items[{{ $idx }}][harga_satuan_terima]"
                                               value="{{ $defaultHarga }}"
                                               min="0"
                                               {{ $sisa <= 0 ? 'readonly' : '' }}
                                               class="harga-input w-32 rounded-lg border border-slate-300 px-2.5 py-1.5 text-right text-slate-900 focus:border-emerald-500 focus:outline-none {{ $sisa <= 0 ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-white' }}">
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-800 subtotal-cell">
                                        {{ number_format($defaultSub, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-slate-200 bg-slate-50 font-semibold">
                                <td colspan="6" class="px-4 py-3 text-right text-slate-700">
                                    Total Nilai Penerimaan (Rp):
                                </td>
                                <td class="px-4 py-3 text-right text-emerald-700" id="grandTotal">
                                    0
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                        Simpan Penerimaan
                    </button>
                    <a href="{{ route('penerimaan.index') }}"
                       class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                </div>
            </form>
        @else
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Tidak ada detail barang pada Pengadaan {{ $idPengadaan }}.
            </div>
        @endif
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.item-row');
    const grandTotalEl = document.getElementById('grandTotal');

    function formatIdr(num) {
        return new Intl.NumberFormat('id-ID').format(Math.max(0, Math.round(num)));
    }

    function hitungUlang() {
        let total = 0;

        rows.forEach(row => {
            const sisa = parseInt(row.querySelector('.sisa-val')?.textContent || '0', 10);
            const qtyInput = row.querySelector('.qty-input');
            const hargaInput = row.querySelector('.harga-input');
            const subCell = row.querySelector('.subtotal-cell');

            let qty = parseInt(qtyInput?.value || '0', 10);
            if (isNaN(qty) || qty < 0) qty = 0;
            if (qty > sisa) {
                qty = sisa;
                if (qtyInput) qtyInput.value = sisa;
            }

            let harga = parseInt(hargaInput?.value || '0', 10);
            if (isNaN(harga) || harga < 0) harga = 0;

            const sub = qty * harga;
            total += sub;

            if (subCell) {
                subCell.textContent = formatIdr(sub);
            }
        });

        if (grandTotalEl) {
            grandTotalEl.textContent = formatIdr(total);
        }
    }

    rows.forEach(row => {
        row.querySelector('.qty-input')?.addEventListener('input', hitungUlang);
        row.querySelector('.harga-input')?.addEventListener('input', hitungUlang);
    });

    hitungUlang();
});
</script>
@endsection
