@extends('layouts.admin')

@section('title', 'Unggah Album | Galeri Sekolah')

@section('content')
<section class="section section--peach">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Bagikan Momen</span>
            <h2>Buat album & unggah foto</h2>
            <p>Khusus admin. Album dan foto langsung tampil di galeri setelah berhasil diunggah.</p>
        </div>

        <div class="card form-card">
            <form id="upload-form" method="POST" action="{{ route('unggah.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-row">
                        <label for="album_id">Album Tujuan</label>
                        <select id="album_id" name="album_id">
                            <option value="">Buat album baru</option>
                            @foreach ($albums as $album)
                                <option value="{{ $album->id }}" @selected(request('album') == $album->id)>{{ $album->title }}</option>
                            @endforeach
                        </select>
                        <div class="hint" style="margin-top:6px">Pilih album yang sudah ada untuk menambah foto, atau biarkan “Buat album baru”.</div>
                        @error('album_id') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row js-new-album-field">
                        <label for="title">Judul Album <span class="text-orange">*</span></label>
                        <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title') }}" placeholder="Contoh: Hari Olahraga 2026">
                        @error('title') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row js-new-album-field">
                        <label for="description">Deskripsi Album</label>
                        <textarea id="description" name="description" maxlength="1000" placeholder="Ceritakan singkat tentang album ini...">{{ old('description') }}</textarea>
                        @error('description') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <label>Foto <span class="text-orange">*</span></label>
                        <div class="dropzone">
                            <input id="photos-input" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" multiple>
                            <label for="photos-input">+ Pilih foto dari HP atau komputer</label>
                            <div class="hint" style="margin-top:6px">Minimal 1 &middot; maksimal 30 foto &middot; maksimal 5 MB per foto</div>
                        </div>
                        <div class="hint" id="photo-count" style="margin-top:8px">0 foto dipilih</div>
                        <div class="preview-grid" id="preview-grid" style="margin-top:12px"></div>
                        <div class="failed-list" id="failed-list" hidden></div>
                    </div>

                    <div id="upload-progress" hidden>
                        <div class="progress-track"><div class="progress-fill" id="progress-fill"></div></div>
                        <div class="hint" id="progress-text" style="margin-top:6px">Menyiapkan unggahan...</div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary" id="upload-button" disabled>Unggah Album & Foto</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card" style="margin-top:20px">
            <div class="card-body">
                <h3>Ketentuan Upload</h3>
                <p class="muted small">Format yang diterima: JPG, JPEG, PNG, WEBP. Ukuran setiap foto maksimal 5 MB. Satu album dapat berisi 1 sampai 30 foto. Foto yang tidak memenuhi syarat akan ditampilkan sebagai daftar foto gagal.</p>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (function () {
        const select = document.getElementById('album_id');
        if (!select) return;

        const fields = document.querySelectorAll('.js-new-album-field');
        const title = document.getElementById('title');
        const description = document.getElementById('description');

        function sync() {
            const isNew = select.value === '';
            fields.forEach((field) => { field.style.display = isNew ? '' : 'none'; });
            if (title) {
                title.required = isNew;
                title.disabled = !isNew;
            }
            if (description) description.disabled = !isNew;
        }

        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
@endsection
