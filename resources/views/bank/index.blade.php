@extends('layouts.app')

@section('title', 'Bank Soal ' . $category)

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Kelola Soal Latihan Sendiri</div>
                <h2 class="page-title">Bank Soal — {{ $category }}</h2>
            </div>
        </div>

        <ul class="nav apple-segmented mt-3">
            @foreach (['SKD', 'TWK', 'TIU', 'TKP'] as $cat)
                <li class="nav-item">
                    <a href="{{ route('bank.index', ['category' => $cat]) }}" class="nav-link {{ $category === $cat ? 'active fw-bold' : '' }}">
                        {{ $cat }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Jumlah Soal</th>
                            <th>Durasi</th>
                            <th>Ambang Batas</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr>
                                <td class="fw-medium">{{ $package->title }}</td>
                                <td><span class="badge bg-primary-lt">{{ $package->questions_count }} Soal</span></td>
                                <td>{{ $package->duration_minutes }} Menit</td>
                                <td>{{ $package->passing_grade }}</td>
                                <td>
                                    <a href="{{ route('bank.show', $package) }}" class="btn btn-sm btn-primary">
                                        <i class="ti ti-edit me-1"></i> Kelola Soal
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($packages->hasPages())
                <div class="card-footer">{{ $packages->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
