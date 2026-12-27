<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting_value('app_name', config('app.name')))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50:'#eef4ff',100:'#dbe6fe',500:'#4f6df5',600:'#3b55d9',700:'#2f43b4' },
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 -translate-x-full bg-slate-900 text-slate-300 transition-transform duration-200 md:translate-x-0">
        <div class="flex items-center gap-3 px-5 h-16 border-b border-slate-800">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 text-white font-bold">T</div>
            <div>
                <p class="text-white font-semibold leading-tight">{{ setting_value('app_name', config('app.name')) }}</p>
                <p class="text-xs text-slate-400">POS &amp; Dashboard Admin</p>
            </div>
        </div>

        <nav class="p-3 space-y-1 text-sm">
            @php $role = auth()->user()->role ?? 'kasir'; @endphp
            @foreach([
                ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => '▦', 'show' => true],
                ['route' => 'products.index', 'label' => 'Produk', 'icon' => '▣', 'show' => true],
                ['route' => 'sales.index', 'label' => 'Penjualan', 'icon' => '🧾', 'show' => true],
                ['route' => 'sales.create', 'label' => 'Transaksi Baru', 'icon' => '⊕', 'show' => true],
                ['route' => 'categories.index', 'label' => 'Kategori', 'icon' => '🗂', 'show' => $role === 'admin'],
                ['route' => 'settings.index', 'label' => 'Pengaturan', 'icon' => '⚙', 'show' => $role === 'admin'],
                ['route' => 'profile.edit', 'label' => 'Profil Saya', 'icon' => '👤', 'show' => true],
            ] as $item)
                @if($item['show'])
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index','.*',$item['route'])) ? 'bg-brand-600 text-white' : '' }}">
                        <span class="w-5 text-center">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach

            <form method="POST" action="{{ route('logout') }}" class="pt-4">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-red-500/20 hover:text-red-300">
                    <span class="w-5 text-center">⏻</span> Keluar
                </button>
            </form>
        </nav>

        <div class="absolute bottom-0 w-full p-4 text-xs text-slate-500">
            <span class="inline-block rounded-full bg-slate-800 px-2 py-0.5">{{ ucfirst($role) }}</span>
            Masih masuk sebagai {{ auth()->user()->name }}
        </div>
    </aside>

    <div id="sidebar-overlay" class="fixed inset-0 z-20 hidden bg-black/40 md:hidden"></div>

    <!-- Konten -->
    <div class="flex min-h-screen flex-1 flex-col md:ml-64">
        <header class="sticky top-0 z-10 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur">
            <button id="menu-toggle" class="rounded-lg p-2 hover:bg-slate-100 md:hidden" aria-label="Buka menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div>
                <h1 class="text-lg font-semibold">@yield('header', 'Dashboard')</h1>
            </div>
            <div class="ml-auto flex items-center gap-3">
                <span class="hidden text-sm text-slate-500 sm:block">{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="relative">
                    <button id="user-menu-btn" class="flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-slate-100">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-500 text-sm font-semibold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden text-sm sm:block">{{ auth()->user()->name }}</span>
                    </button>
                    <div id="user-menu" class="absolute right-0 mt-2 hidden w-48 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                        <p class="px-3 py-1.5 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-100">Edit Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 md:p-6">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 px-6 py-3 text-center text-xs text-slate-500">
            {{ setting_value('footer_note', 'Terima kasih telah berbelanja!') }} · {{ setting_value('app_name', config('app.name')) }} © {{ date('Y') }}
        </footer>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    document.getElementById('menu-toggle').addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });
    const btn = document.getElementById('user-menu-btn');
    const menu = document.getElementById('user-menu');
    btn.addEventListener('click', (e) => { e.stopPropagation(); menu.classList.toggle('hidden'); });
    document.addEventListener('click', (e) => { if (!menu.contains(e.target)) menu.classList.add('hidden'); });
</script>
@stack('scripts')
</body>
</html>
