<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') | Galeri Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}?v={{ filemtime(public_path('css/gallery.css')) }}">
    <script src="{{ asset('js/gallery.js') }}?v={{ filemtime(public_path('js/gallery.js')) }}" defer></script>
    @yield('head')
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand"><span class="brand-mark"><img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo SMK TI Dwiguna"></span> Admin Galeri</a>
            <nav class="side-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.albums.index') }}" class="{{ request()->routeIs('admin.albums.*') ? 'active' : '' }}">Album</a>
                <a href="{{ route('admin.photos.index') }}" class="{{ request()->routeIs('admin.photos.*') ? 'active' : '' }}">Foto</a>
                <a href="{{ route('unggah.create') }}" class="{{ request()->routeIs('unggah.*') ? 'active' : '' }}">Unggah Album</a>
                <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">Komentar</a>
                <a href="{{ route('admin.location.edit') }}" class="{{ request()->routeIs('admin.location.*') ? 'active' : '' }}">Peta Sekolah</a>
            </nav>
        </aside>

        <div class="sidebar-backdrop" data-sidebar-close hidden></div>

        <main class="admin-main">
            <div class="admin-top">
                <div style="display:flex;align-items:center;gap:12px">
                    <button type="button" class="btn btn-outline btn-sm admin-menu-btn" data-sidebar-toggle>&#9776;</button>
                    <h1>@yield('heading', 'Dashboard')</h1>
                </div>
                <a href="{{ route('admin.logout') }}" class="btn btn-outline btn-sm">Keluar</a>
            </div>

            @if (session('success'))
                <div class="toast" style="position:static;margin-bottom:18px">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <div id="toast-wrap" class="toast-wrap" aria-live="polite"></div>

    <div id="confirm-modal" class="modal" hidden>
        <div class="modal-box">
            <h3>Konfirmasi Hapus</h3>
            <p class="muted" data-confirm-message>Yakin ingin menghapus data ini?</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" id="confirm-no">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-yes">Ya, Hapus</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
