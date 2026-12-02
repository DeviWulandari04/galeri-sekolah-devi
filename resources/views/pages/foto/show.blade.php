@extends('layouts.public')

@section('title', $photo->title.' | Galeri Sekolah')

@section('content')
<section class="section">
    <div class="container">
        <a href="{{ route('album.show', $photo->album) }}" class="btn btn-ghost btn-sm">&larr; Kembali ke {{ $photo->album->title }}</a>

        <div class="detail-grid" style="margin-top:22px">
            <div>
                <div class="detail-image">
                    <img src="{{ $photo->url }}" alt="{{ $photo->title }}">
                </div>

                <div class="card" style="margin-top:20px">
                    <div class="card-body">
                        <span class="eyebrow">{{ $photo->album->title }}</span>
                        <h2 style="margin-top:12px">{{ $photo->title }}</h2>
                        @if ($photo->caption)
                            <p class="muted">{{ $photo->caption }}</p>
                        @endif
                        <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-top:18px">
                            <button type="button" class="like-btn" data-url="{{ route('foto.like', $photo) }}">
                                <span class="heart">&hearts;</span>
                                <span><span data-like-count>{{ $photo->likes_count }}</span> suka</span>
                            </button>
                            <span class="muted small">&#128172; <span id="comment-count">{{ $photo->comments_count }}</span> komentar</span>
                            <span class="muted small">{{ $photo->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                <div class="card" style="margin-top:20px">
                    <div class="card-body">
                        <h3>Tinggalkan Komentar</h3>
                        <form id="comment-form" method="POST" action="{{ route('foto.komentar', $photo) }}">
                            @csrf
                            <div class="form-grid">
                                <div class="form-row">
                                    <label for="nama">Nama (opsional)</label>
                                    <input id="nama" name="nama" maxlength="80" placeholder="Otomatis dibuat bila kosong">
                                    <div class="hint" style="margin-top:6px">Setiap komentar mendapat nama Pengunjung-XXXXX yang berbeda.</div>
                                </div>
                                <div class="form-row">
                                    <label for="email">Email (opsional)</label>
                                    <input id="email" type="email" name="email" maxlength="120" placeholder="nama@contoh.com">
                                </div>
                                <div style="position:absolute;left:-9999px" aria-hidden="true">
                                    <label for="website">Website</label>
                                    <input id="website" name="website" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="form-row">
                                    <label for="isi">Komentar</label>
                                    <textarea id="isi" name="isi" minlength="3" maxlength="1000" required placeholder="Tulis komentar yang ramah..."></textarea>
                                </div>
                                <div id="comment-error"></div>
                                <div><button type="submit" class="btn btn-primary">Kirim Komentar</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <aside>
                <div class="card">
                    <div class="card-body">
                        <h3>Komentar Pengunjung</h3>
                        @if ($comments->isEmpty())
                            <p class="muted small">Belum ada komentar. Jadilah yang pertama!</p>
                        @endif
                        <div class="comment-list" id="comment-list">
                            @foreach ($comments as $comment)
                                @include('components.comment-item', ['comment' => $comment])
                            @endforeach
                        </div>
                    </div>
                </div>

                @if ($related->isNotEmpty())
                    <div class="card" style="margin-top:20px">
                        <div class="card-body">
                            <h3>Foto lainnya</h3>
                            <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:12px">
                                @foreach ($related as $item)
                                    <a href="{{ route('foto.show', $item) }}">
                                        <img src="{{ $item->url }}" alt="{{ $item->title }}" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:10px" loading="lazy">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
