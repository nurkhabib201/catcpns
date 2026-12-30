@extends('layouts.guest')

@section('title', 'Reset Password — CATCPNS')
@section('body_class', 'd-flex flex-column gz-auth')

@section('content')
<div class="page page-center min-vh-100">
    <div class="container container-tight py-4">
        <div class="card card-md shadow-sm">
            <div class="card-body">
                <h2 class="h2 text-center fw-bold mb-3">Password baru</h2>
                @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ulangi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    @include('partials.turnstile')
                    <button type="submit" class="btn btn-primary w-100">Simpan Password Baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
