@extends('layouts.guest')

@section('title', 'Lupa Password — CATCPNS')
@section('body_class', 'd-flex flex-column gz-auth')

@section('content')
<div class="page page-center min-vh-100">
    <div class="container container-tight py-4">
        <div class="card card-md shadow-sm">
            <div class="card-body">
                <h2 class="h2 text-center fw-bold mb-3">Lupa password</h2>
                @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                @unless (\App\Support\AppSettings::smtpConfigured())
                    <div class="alert alert-warning">Email reset belum aktif. Hubungi Admin CATCPNS.</div>
                @endunless
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    @include('partials.turnstile')
                    <button type="submit" class="btn btn-primary w-100" @disabled(! \App\Support\AppSettings::smtpConfigured())>Kirim Link Reset</button>
                </form>
                <div class="text-center mt-3"><a href="{{ route('login') }}">Kembali masuk</a></div>
            </div>
        </div>
    </div>
</div>
@endsection
