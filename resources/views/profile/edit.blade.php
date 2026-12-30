@extends('layouts.app')

@section('title', 'Profil & Nama Peserta')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Pengaturan Akun</div>
                <h2 class="page-title">Profil &amp; Ubah Nama Peserta</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Identitas di Papan Peringkat</h3>
                    </div>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Nama Peserta</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required maxlength="255" placeholder="Masukkan nama yang tampil di peringkat" />
                                <div class="form-hint">Nama ini akan tampil di papan peringkat dan halaman hasil simulasi.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled />
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password Baru <span class="text-secondary fw-normal">(opsional)</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password" />
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" />
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-pill px-4">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
