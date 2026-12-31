@extends('layouts.app')

@section('title', $category->exists ? 'Ubah Kategori Artikel' : 'Tambah Kategori Artikel')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="page-pretitle">Artikel</div>
        <h2 class="page-title">{{ $category->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</h2>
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

        <form method="POST"
              action="{{ $category->exists ? route('admin.articles.categories.update', $category) : route('admin.articles.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama Kategori</label>
                            <input id="name" name="name" class="form-control" required maxlength="100"
                                   value="{{ old('name', $category->name) }}" placeholder="Mis. Tips SKD">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="slug">Slug URL</label>
                            <div class="input-group">
                                <span class="input-group-text">/artikel/kategori/</span>
                                <input id="slug" name="slug" class="form-control" maxlength="120"
                                       value="{{ old('slug', $category->slug) }}" placeholder="otomatis dari nama">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Deskripsi</label>
                            <textarea id="description" name="description" class="form-control" rows="2" maxlength="255"
                                      placeholder="Penjelasan singkat kategori ini">{{ old('description', $category->description) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="color">Warna Badge</label>
                            <input type="color" id="color" name="color" class="form-control form-control-color w-100"
                                   value="{{ old('color', $category->color ?: '#7c3aed') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="icon">Ikon Tabler</label>
                            <input id="icon" name="icon" class="form-control" maxlength="60"
                                   value="{{ old('icon', $category->icon) }}" placeholder="ti-bulb">
                            <div class="form-hint">Contoh: ti-news, ti-bulb, ti-briefcase, ti-sparkles.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sort_order">Urutan Tampil</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" max="9999"
                                   value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-check form-switch">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input"
                                       @checked(old('is_active', $category->is_active))>
                                <span class="form-check-label">Kategori aktif (tampil di publik)</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i> Simpan Kategori
                    </button>
                    <a href="{{ route('admin.articles.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
