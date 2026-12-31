@extends('layouts.app')

@section('title', $article->exists ? 'Ubah Artikel' : 'Tulis Artikel')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="page-pretitle">Artikel</div>
        <h2 class="page-title">{{ $article->exists ? 'Ubah Artikel' : 'Tulis Artikel' }}</h2>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
            @csrf
            @if ($article->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="title">Judul Artikel</label>
                                <input id="title" name="title" class="form-control form-control-lg"
                                       value="{{ old('title', $article->title) }}" required maxlength="255"
                                       placeholder="Judul yang menarik dan jelas">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="slug">Slug URL</label>
                                <div class="input-group">
                                    <span class="input-group-text">/artikel/</span>
                                    <input id="slug" name="slug" class="form-control"
                                           value="{{ old('slug', $article->slug) }}" maxlength="255"
                                           placeholder="otomatis dari judul">
                                </div>
                                <div class="form-hint">Kosongkan agar dibuat otomatis. Huruf kecil, angka, dan tanda hubung.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="excerpt">Ringkasan</label>
                                <textarea id="excerpt" name="excerpt" class="form-control" rows="2" maxlength="500"
                                          placeholder="1–2 kalimat pembuka yang bikin penasaran">{{ old('excerpt', $article->excerpt) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="body">Isi Artikel</label>
                                <textarea id="body" name="body" class="form-control" rows="16" required
                                          placeholder="Tulis isi artikel di sini...">{{ old('body', $article->body) }}</textarea>
                                <div class="form-hint">
                                    Format sederhana: baris kosong = paragraf baru, <code>## Subjudul</code>,
                                    <code>- butir daftar</code>, <code>**tebal**</code>. HTML tidak dijalankan demi keamanan.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">SEO</h3></div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="meta_title">Meta Title</label>
                                <input id="meta_title" name="meta_title" class="form-control" maxlength="255"
                                       value="{{ old('meta_title', $article->meta_title) }}" placeholder="Kosongkan = pakai judul">
                            </div>
                            <div>
                                <label class="form-label" for="meta_description">Meta Description</label>
                                <textarea id="meta_description" name="meta_description" class="form-control" rows="2" maxlength="500"
                                          placeholder="Kosongkan = pakai ringkasan">{{ old('meta_description', $article->meta_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Terbit</h3></div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="category_id">Kategori</label>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <option value="">— Pilih kategori —</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected((string) old('category_id', $article->category_id) === (string) $cat->id)>
                                            {{ $cat->name }}{{ $cat->is_active ? '' : ' (nonaktif)' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-hint">
                                    Belum ada kategori? <a href="{{ route('admin.articles.categories.create') }}">Buat kategori</a>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select id="status" name="status" class="form-select" required>
                                    <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option>
                                    <option value="published" @selected(old('status', $article->status) === 'published')>Terbit</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="published_at">Tanggal Terbit</label>
                                <input type="datetime-local" id="published_at" name="published_at" class="form-control"
                                       value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}">
                                <div class="form-hint">Kosongkan = sekarang. Tanggal masa depan = terjadwal.</div>
                            </div>
                            <label class="form-check form-switch mb-3">
                                <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                                       @checked(old('is_featured', $article->is_featured))>
                                <span class="form-check-label">Artikel unggulan</span>
                            </label>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i> Simpan Artikel
                                </button>
                                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title"><i class="ti ti-photo me-1"></i> Gambar Thumbnail</h3></div>
                        <div class="card-body">
                            <img id="cover-preview" src="{{ $article->coverUrl() ?? '' }}" alt="Thumbnail artikel"
                                 class="img-fluid rounded mb-3 w-100 {{ $article->coverUrl() ? '' : 'd-none' }}"
                                 style="aspect-ratio:16/9;object-fit:cover">
                            <div id="cover-empty" class="rounded mb-3 d-flex flex-column align-items-center justify-content-center text-secondary {{ $article->coverUrl() ? 'd-none' : '' }}"
                                 style="aspect-ratio:16/9;background:linear-gradient(135deg,#4f46e5,#7c3aed 55%,#0d9488);color:#fff!important">
                                <i class="ti ti-photo-plus" style="font-size:2.5rem"></i>
                                <span class="small mt-1">Belum ada thumbnail</span>
                            </div>
                            <label for="cover_image" class="btn btn-outline-primary w-100 mb-2">
                                <i class="ti ti-upload me-1"></i> Upload Thumbnail
                            </label>
                            <input type="file" id="cover_image" name="cover_image" class="d-none" accept="image/jpeg,image/png,image/webp">
                            <div class="form-hint">JPG, PNG, atau WebP, maksimal 4 MB. Ukuran terbaik <strong>1200 × 675</strong> (16:9) agar kartu artikel terlihat bagus. Pratinjau langsung tampil sebelum disimpan.</div>
                            @if ($article->coverUrl())
                                <label class="form-check mt-3">
                                    <input type="checkbox" name="remove_cover" value="1" class="form-check-input">
                                    <span class="form-check-label">Hapus thumbnail</span>
                                </label>
                            @endif
                        </div>
                    </div>
</div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const title = document.getElementById('title');
        const slug = document.getElementById('slug');
        if (!title || !slug || slug.value) return;
        title.addEventListener('input', function () {
            slug.value = title.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        });
    })();

        const coverInput = document.getElementById('cover_image');
        const coverPreview = document.getElementById('cover-preview');
        const coverEmpty = document.getElementById('cover-empty');
        if (coverInput && coverPreview) {
            coverInput.addEventListener('change', function () {
                const file = coverInput.files && coverInput.files[0];
                if (!file) return;
                coverPreview.src = URL.createObjectURL(file);
                coverPreview.classList.remove('d-none');
                if (coverEmpty) coverEmpty.classList.add('d-none');
            });
        }
</script>
@endpush
