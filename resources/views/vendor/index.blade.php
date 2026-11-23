@extends('layouts.app')

@section('title', 'Master Vendor')
@section('header', 'Data Vendor')
@section('subheader', 'Kelola supplier barang supermarket')

@section('header-action')
    <a href="{{ route('vendor.create') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition shadow-sm">
        + Tambah Vendor
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">ID</th>
                        <th class="px-6 py-3.5">Nama Vendor</th>
                        <th class="px-6 py-3.5">Badan Hukum</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($vendors as $v)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $v->idvendor }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $v->nama_vendor }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $v->badan_hukum ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if (($v->status ?? 1) == 1 || ($v->status ?? '') === 'A')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('vendor.edit', $v->idvendor) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-amber-50 hover:bg-amber-100 text-amber-700 transition">
                                    Edit
                                </a>
                                <form action="{{ route('vendor.destroy', $v->idvendor) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data vendor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
