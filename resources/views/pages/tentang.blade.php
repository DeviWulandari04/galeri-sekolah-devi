@extends('layouts.public')

@section('title', 'Tentang Kami | Galeri Sekolah')

@section('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    .about-values { align-items: stretch; }
    .about-card {
        height: 100%;
        padding: 28px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
    }
    .about-icon {
        width: 46px;
        height: 46px;
        margin-bottom: 18px;
        border-radius: 14px;
        background: var(--peach);
        color: var(--orange-deep);
        display: grid;
        place-items: center;
    }
    .about-icon svg { width: 24px; height: 24px; }
    .about-card h3 { margin: 0 0 10px; font-size: 1.15rem; }
    .about-card p { margin: 0; color: var(--muted); }
    .about-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 12px;
        color: var(--muted);
    }
    .about-list li { position: relative; padding-left: 22px; }
    .about-list li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0.7em;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--orange);
    }
    @media (max-width: 640px) {
        .about-card { padding: 22px; }
        .about-icon { width: 42px; height: 42px; margin-bottom: 14px; }
    }
</style>
@endsection

@section('content')
<section class="section section--peach">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Tentang Kami</span>
            <h2>Menyimpan cerita, berbagi inspirasi</h2>
            <p>Galeri Sekolah adalah ruang digital untuk mendokumentasikan kegiatan dan karya seluruh warga sekolah.</p>
        </div>

        <div class="grid grid-3 about-values">
            <article class="about-card">
                <div class="about-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="2.6" />
                    </svg>
                </div>
                <h3>Visi</h3>
                <p>Menjadi media dokumentasi digital yang menyimpan kenangan, kreativitas, dan berbagai kegiatan warga sekolah.</p>
            </article>

            <article class="about-card">
                <div class="about-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 6h11M9 12h11M9 18h11" />
                        <path d="m3 6 1.5 1.5L7 5M3 12l1.5 1.5L7 11M3 18l1.5 1.5L7 17" />
                    </svg>
                </div>
                <h3>Misi</h3>
                <ul class="about-list">
                    <li>Menyediakan tempat untuk menyimpan dokumentasi kegiatan sekolah.</li>
                    <li>Memudahkan warga sekolah berbagi foto dan pengalaman.</li>
                    <li>Mengabadikan berbagai momen dan karya kreatif warga sekolah.</li>
                </ul>
            </article>

            <article class="about-card">
                <div class="about-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m15 9-2 4-4 2 2-4 4-2Z" />
                    </svg>
                </div>
                <h3>Tujuan</h3>
                <p>Membangun ruang digital yang dapat digunakan untuk mengenang, berbagi, dan mengapresiasi berbagai kegiatan serta kreativitas warga sekolah.</p>
            </article>
        </div>
    </div>
</section>

@include('components.school-map', ['location' => $location])
@endsection
