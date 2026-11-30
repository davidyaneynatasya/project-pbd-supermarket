<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Supermarket')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #fafaf9;
            background-image:
                linear-gradient(rgba(250, 250, 249, 0.60), rgba(250, 250, 249, 0.20)),
                url('{{ asset('image/bg-toko.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: #1c1917;
        }
        .font-angka {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">
    {{-- Konten halaman --}}
    @php
        $authUser = session('auth_user');
        $roleId   = (int) ($authUser['idrole'] ?? 0);
    @endphp

    <div class="min-h-screen flex">
        <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0">
            <div class="px-6 py-5 border-b border-slate-800">
                <h1 class="text-lg font-bold tracking-tight text-white">Supermarket Josjis</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manajemen Inventori & Kasir</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto text-sm">
                @if (in_array($roleId, [1, 3, 4, 5]))
                    <div>
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Data</p>
                        <div class="space-y-1">
                            @if (in_array($roleId, [1, 3, 4, 5]))
                                <a href="{{ route('barang.index') }}"
                                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('barang.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Barang
                                </a>
                                <a href="{{ route('satuan.index') }}"
                                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('satuan.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Satuan
                                </a>
                            @endif

                            @if (in_array($roleId, [1, 4, 5]))
                                <a href="{{ route('vendor.index') }}"
                                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('vendor.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Vendor
                                </a>
                            @endif

                            @if ($roleId === 1)
                                <a href="{{ route('margin.index') }}"
                                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('margin.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Margin Penjualan
                                </a>
                                <a href="{{ route('user.index') }}"
                                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('user.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                    User / Pegawai
                                </a>
                                <a href="{{ route('role.index') }}"
                                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('role.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                    Role
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <div>
                    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Transaksi</p>
                    <div class="space-y-1">
                        @if (in_array($roleId, [1, 4, 5]))
                            <a href="{{ route('pengadaan.index') }}"
                               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('pengadaan.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                Pengadaan
                            </a>
                        @endif

                        @if (in_array($roleId, [1, 3, 4, 5]))
                            <a href="{{ route('penerimaan.index') }}"
                               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('penerimaan.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                Penerimaan Barang
                            </a>
                        @endif

                        @if (in_array($roleId, [1, 2, 5]))
                            <a href="{{ route('penjualan.index') }}"
                               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('penjualan.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                Penjualan (Kasir)
                            </a>
                        @endif

                        @if (in_array($roleId, [1, 3, 5]))
                            <a href="{{ route('retur.index') }}"
                               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('retur.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                Retur Barang
                            </a>
                        @endif
                    </div>
                </div>

                @if (in_array($roleId, [1, 3, 4, 5]))
                    <div>
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Stok</p>
                        <div class="space-y-1">
                            <a href="{{ route('kartu_stok.index') }}"
                               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('kartu_stok.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                                Kartu Stok
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            @if ($authUser)
                <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ $authUser['username'] }}</p>
                            <span class="inline-block text-[11px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 mt-0.5">
                                {{ $authUser['nama_role'] }}
                            </span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-xs px-2.5 py-1.5 rounded-md bg-rose-600/90 hover:bg-rose-600 text-white font-medium transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">@yield('header', 'Dashboard')</h2>
                    @hasSection('subheader')
                        <p class="text-sm text-slate-500 mt-0.5">@yield('subheader')</p>
                    @endif
                </div>
                <div>
                    @yield('header-action')
                </div>
            </header>

            <main class="flex-1 p-8">

                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
