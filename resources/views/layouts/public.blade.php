<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Galeri Sekolah')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}?v={{ filemtime(public_path('css/gallery.css')) }}">
    @yield('head')
    <script src="{{ asset('js/gallery.js') }}" defer></script>
</head>
<body>
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @if (! View::hasSection('hide-footer'))
        @include('components.footer')
    @endif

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
