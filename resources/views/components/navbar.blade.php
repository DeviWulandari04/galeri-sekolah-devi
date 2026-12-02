@php
    $links = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'album.index', 'label' => 'Album'],
        ['route' => 'tentang', 'label' => 'Tentang Kami'],
    ];
@endphp

<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo SMK TI Dwiguna">
            </span>
            <span>Galeri Sekolah</span>
        </a>

        <button type="button" class="nav-toggle" data-nav-toggle aria-label="Buka menu">&#9776;</button>

        <nav class="nav-links">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="{{ request()->routeIs($link['route']) ? 'active' : '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            @if (auth('admin')->check())
                <a href="{{ route('unggah.create') }}" class="{{ request()->routeIs('unggah.*') ? 'active' : '' }}">Unggah</a>
            @endif
        </nav>
    </div>
</header>
