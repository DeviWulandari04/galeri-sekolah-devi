<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login Admin | SMK TI DWIGUNA')</title>
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}?v={{ filemtime(public_path('css/gallery.css')) }}">
</head>
<body style="min-height:100vh;display:grid;place-items:center;background:var(--peach-soft)">
    <div style="width:min(420px, calc(100% - 32px))">
        <div style="text-align:center;margin-bottom:20px">
            <a href="{{ route('home') }}" class="brand" style="justify-content:center"><span class="brand-mark"><img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo SMK TI Dwiguna"></span> SMK TI DWIGUNA</a>
        </div>

        @yield('content')

        <p style="text-align:center;margin-top:16px"><a href="{{ route('home') }}" class="small muted">&larr; Kembali ke website</a></p>
    </div>
</body>
</html>
