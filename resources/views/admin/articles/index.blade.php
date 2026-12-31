@extends('layouts.app')

@section('title', 'Semua Artikel')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Artikel</div>
                <h2 class="page-title">Semua Artikel</h2>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.articles.categories.index') }}" class="btn btn-outline-primary">
                    <i class="ti ti-category me-1"></i> Kategori
                </a>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Tulis Artikel
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2">
                    <div class="col-md-5">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul artikel...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua status</option>
                            <option value="published" @selected(request('status') === 'published')>Terbit</option>
                            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) request('category') === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-primary w-100" type="submit">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Artikel</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Dibaca</th>
                            <th>Tanggal Terbit</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $article)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $article->title }}</div>
                                    <div class="small text-secondary">
                                        /artikel/{{ $article->slug }}
                                        @if ($article->is_featured)
                                            <span class="badge bg-yellow-lt text-yellow ms-1"><i class="ti ti-star me-1"></i>Unggulan</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge text-white" style="background:{{ $article->category->color ?: '#7c3aed' }}">
                                        {{ $article->category->name }}
                                    </span>
                                </td>
                                <td>
                                    @if ($article->isPublished())
                                        <span class="badge bg-success-lt text-success">Terbit</span>
                                    @elseif ($article->status === 'published')
                                        <span class="badge bg-warning-lt text-warning">Terjadwal</span>
                                    @else
                                        <span class="badge bg-secondary-lt text-secondary">Draft</span>
                                    @endif
                                </td>
                                <td class="tabular-nums">{{ number_format($article->views, 0, ',', '.') }}</td>
                                <td class="small text-secondary">{{ optional($article->published_at)->format('d M Y H:i') ?: '-' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if ($article->isPublished())
                                            <a href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener"
                                               class="btn btn-sm btn-outline-secondary" title="Lihat publik"><i class="ti ti-eye"></i></a>
                                        @endif
                                        <form method="POST" action="{{ route('admin.articles.toggle-publish', $article) }}">
                                            @csrf
                                            <button class="btn btn-sm {{ $article->status === 'published' ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                    title="{{ $article->status === 'published' ? 'Jadikan draft' : 'Terbitkan' }}">
                                                <i class="ti {{ $article->status === 'published' ? 'ti-eye-off' : 'ti-send' }}"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                              onsubmit="return confirm('Hapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="ti ti-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    Belum ada artikel. <a href="{{ route('admin.articles.create') }}">Tulis artikel pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($articles->hasPages())
                <div class="card-footer">{{ $articles->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
