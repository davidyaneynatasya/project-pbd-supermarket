@extends('layouts.app')

@section('title', 'Master Role')
@section('header', 'Data Role')
@section('subheader', 'Kelola daftar hak akses pengguna sistem')

@section('header-action')
    <a href="{{ route('role.create') }}"
       class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition shadow-sm">
        + Tambah Role
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">ID</th>
                        <th class="px-6 py-3.5">Nama Role</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($roles as $r)
                        @php $idRole = $r->idrole ?? ($r->id ?? ''); @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $idRole }}</td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $r->nama_role }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('role.edit', $idRole) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium bg-amber-50 hover:bg-amber-100 text-amber-700 transition">
                                    Edit
                                </a>
                                <form action="{{ route('role.destroy', $idRole) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus role ini?')">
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
                            <td colspan="3" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data role.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
