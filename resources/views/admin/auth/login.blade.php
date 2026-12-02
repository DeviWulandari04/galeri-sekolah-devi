@extends('layouts.admin-auth')

@section('title', 'Login Admin | SMK TI DWIGUNA')

@section('content')
<div class="card form-card">
    <span class="eyebrow">Area Admin</span>
    <h2 style="margin-top:12px">Masuk Dashboard</h2>
    <p class="muted small">Hanya admin yang dapat mengelola konten galeri.</p>

    @if ($errors->any())
        <div class="failed-list">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="form-grid" style="margin-top:20px">
        @csrf
        <div class="form-row">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-row">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <label class="small" style="display:flex;gap:8px;align-items:center">
            <input type="checkbox" name="remember" value="1"> Ingat saya
        </label>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>
</div>
@endsection
