<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PiyPlay') - PiyPlay</title>
    <link rel="icon" type="image/png" href="{{ asset('img/icon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-latar text-tua">
<nav class="sticky top-0 z-40 border-b-4 border-sage bg-tua text-white shadow-lg print:hidden">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-6 py-4">
        <a href="{{ route('home') }}" class="mr-auto flex items-center gap-3 font-judul text-2xl font-extrabold md:mr-8">
            <img src="{{ asset('img/icon.png') }}" alt="" class="h-11 w-11 object-contain"> PiyPlay
        </a>
        <button type="button" class="rounded-lg border border-white/30 px-3 py-1 md:hidden" onclick="document.getElementById('menu').classList.toggle('hidden')">☰</button>
        <div id="menu" class="hidden w-full flex-col gap-3 md:flex md:w-auto md:flex-1 md:flex-row md:items-center">
            @php
                $menu = auth()->user()?->isAdmin()
                    ? [['admin.dashboard', 'admin.dashboard', 'Dashboard'], ['admin.games.create', 'admin.games.*', 'Game'], ['admin.categories.index', 'admin.categories.*', 'Kategori'], ['admin.report', 'admin.report', 'Laporan']]
                    : [['home', 'home', 'Beranda'], ['catalog', 'catalog', 'Katalog']];
            @endphp
            @foreach ($menu as [$route, $pola, $label])
                <a href="{{ route($route) }}" class="rounded-full px-6 py-2 text-sm font-bold transition {{ request()->routeIs($pola) ? 'bg-karamel' : 'hover:bg-white/10' }}">{{ $label }}</a>
            @endforeach
            <div class="flex items-center gap-3 md:ml-auto">
                @auth
                    <a href="{{ route('profile') }}" class="flex items-center gap-2 rounded-full bg-sage py-1 pl-1 pr-4 text-xs font-bold hover:opacity-90">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-tua">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        Halo, {{ auth()->user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn">Logout</button></form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-putih">Login</a>
                    <a href="{{ route('register') }}" class="btn">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@if (session('success') || $errors->any())
    <div id="notif" class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl px-5 py-4 text-white shadow-2xl {{ $errors->any() ? 'bg-merah' : 'bg-sage' }}">
        @if ($errors->any())
            @foreach ($errors->all() as $error)<p>⚠ {{ $error }}</p>@endforeach
        @else
            <p>✓ {{ session('success') }}</p>
        @endif
    </div>
@endif

<main class="mx-auto w-full max-w-7xl flex-1 px-6 py-8">
    @yield('content')
</main>

<footer class="mt-10 border-t-4 border-sage bg-tua text-sm text-garis print:hidden">
    <div class="mx-auto grid max-w-7xl gap-6 px-6 py-8 md:grid-cols-3">
        <div><p class="font-judul text-2xl font-bold text-white">PiyPlay</p><p class="mt-2">Pusat rilis game studio kami.</p></div>
        <div><p class="font-bold text-white">Jelajahi</p><a href="{{ route('home') }}" class="mt-2 block">Beranda</a><a href="{{ route('catalog') }}" class="block">Katalog</a></div>
        <div><p class="font-bold text-white">Main di</p><p class="mt-2">itch.io • GitHub</p></div>
    </div>
</footer>

<script>
    // Notifikasi hilang sendiri
    setTimeout(() => document.getElementById('notif')?.remove(), 4000);

    // Tombol lihat kata sandi
    document.querySelectorAll('input[type=password]').forEach(input => {
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.textContent = 'Lihat kata sandi';
        tombol.className = 'mt-1 cursor-pointer text-xs text-karamel';
        tombol.onclick = e => {
            e.preventDefault();
            const sembunyi = input.type === 'password';
            input.type = sembunyi ? 'text' : 'password';
            tombol.textContent = sembunyi ? 'Sembunyikan' : 'Lihat kata sandi';
        };
        input.after(tombol);
    });

    // Pratinjau gambar sebelum diunggah
    document.querySelectorAll('input[type=file]').forEach(input => {
        const gambar = document.createElement('img');
        gambar.className = 'mt-3 hidden max-h-56 rounded-lg';
        input.after(gambar);
        input.onchange = () => {
            if (!input.files[0]) return gambar.classList.add('hidden');
            gambar.src = URL.createObjectURL(input.files[0]);
            gambar.classList.remove('hidden');
        };
    });

    // Salin link game
    document.querySelectorAll('[data-salin]').forEach(tombol => {
        tombol.onclick = async () => {
            await navigator.clipboard.writeText(location.href);
            tombol.textContent = '✓ Link tersalin';
        };
    });
</script>
</body>
</html>