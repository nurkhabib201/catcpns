@extends('layouts.app')

@section('title', 'Backup & Restore Database')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Sistem &amp; Pemeliharaan</div>
                <h2 class="page-title">Backup &amp; Restore Database</h2>
            </div>
            <div class="col-auto ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-upload-sql">
                    <i class="ti ti-upload me-1"></i> Upload &amp; Restore .sql
                </button>
                <form action="{{ route('admin.backups.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-pill px-3">
                        <i class="ti ti-database-export me-1"></i> Buat Backup Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-list-details me-2 text-primary"></i>Daftar File Backup Database (.sql)</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tanggal Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($files as $file)
                            <tr>
                                <td class="fw-medium font-monospace small">{{ $file['name'] }}</td>
                                <td class="tabular-nums">{{ $file['size_human'] }}</td>
                                <td class="text-secondary small">{{ $file['modified_at'] }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.backups.download', $file['name']) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="ti ti-download me-1"></i> Download
                                        </a>
                                        <form action="{{ route('admin.backups.restore', $file['name']) }}" method="POST" onsubmit="return confirm('Restore database dari {{ $file['name'] }}? Data saat ini akan ditimpa.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                <i class="ti ti-database-import me-1"></i> Restore
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.backups.destroy', $file['name']) }}" method="POST" onsubmit="return confirm('Hapus file backup {{ $file['name'] }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-5">
                                    Belum ada file backup. Klik <strong>Buat Backup Sekarang</strong> untuk membuat cadangan database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Upload & Restore --}}
<div class="modal modal-blur fade" id="modal-upload-sql" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.backups.upload') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Upload &amp; Restore Database (.sql)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning small">
                    <strong>Perhatian:</strong> Proses restore akan menimpa tabel sesuai isi file SQL yang diunggah.
                </div>
                <div class="mb-0">
                    <label class="form-label">Pilih File .sql</label>
                    <input type="file" name="sql_file" accept=".sql" class="form-control" required />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Upload &amp; Restore</button>
            </div>
        </form>
    </div>
</div>
@endsection
