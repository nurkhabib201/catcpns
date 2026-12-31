@extends('layouts.app')

@section('title', 'Kategori Artikel')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Artikel</div>
                <h2 class="page-title">Kategori Artikel</h2>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-primary">
                    <i class="ti ti-news me-1"></i> Semua Artikel
                </a>
                <a href="{{ route('admin.articles.categories.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Tambah Kategori
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Slug</th>
                            <th>Artikel</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    <span class="badge text-white me-2" style="background:{{ $category->color ?: '#7c3aed' }}">
                                        <i class="ti {{ $category->icon ?: 'ti-tag' }}"></i>
                                    </span>
                                    <span class="fw-semibold">{{ $category->name }}</span>
                                    @if ($category->description)
                                        <div class="small text-secondary">{{ $category->description }}</div>
                                    @endif
                                </td>
                                <td class="small text-secondary">/artikel/kategori/{{ $category->slug }}</td>
                                <td class="tabular-nums">{{ $category->articles_count }}</td>
                                <td class="tabular-nums">{{ $category->sort_order }}</td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="badge bg-success-lt text-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-lt text-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('articles.category', $category->slug) }}" target="_blank" rel="noopener"
                                           class="btn btn-sm btn-outline-secondary" title="Lihat publik"><i class="ti ti-eye"></i></a>
                                        <a href="{{ route('admin.articles.categories.edit', $category) }}"
                                           class="btn btn-sm btn-outline-primary" title="Ubah"><i class="ti ti-edit"></i></a>
                                        <form method="POST" action="{{ route('admin.articles.categories.destroy', $category) }}"
                                              onsubmit="return confirm('Hapus kategori ini?')">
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
                                    Belum ada kategori. <a href="{{ route('admin.articles.categories.create') }}">Tambah kategori pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
