@extends('layouts.landing')

@section('title', 'Inventaris SMK Wikrama Bogor')

@section('content')
<nav class="navbar navbar-expand-lg navbar-landing py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">
            <i class="bi bi-box-seam-fill text-primary me-2"></i>
            Inventaris
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link btn btn-primary px-4 ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                Masuk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid py-5 bg-light min-vh-100 d-flex flex-column justify-content-center">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-4 text-primary">
                Kelola Inventaris Barang <br class="d-none d-md-block">
                <span class="text-dark">dengan Mudah</span>
            </h1>
            <p class="lead mb-4 text-muted" style="max-width: 600px; margin-inline: auto;">
                Sistem manajemen inventaris SMK Wikrama Bogor. Modern, efisien untuk admin & staff.
            </p>
            <button class="btn btn-primary btn-lg px-5 py-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="bi bi-rocket-takeoff me-2"></i>
                Mulai Gratis
            </button>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-6 col-md-8">
                <h3 class="text-center fw-bold mb-4 text-dark">Fitur Utama</h3>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm">
                            <i class="bi bi-eye fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Tracking Real-time</h6>
                                <p class="mb-0 small text-muted">Pantau barang secara real-time</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm">
                            <i class="bi bi-calendar-check fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Peminjaman Mudah</h6>
                                <p class="mb-0 small text-muted">Peminjaman & pengembalian cepat</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm">
                            <i class="bi bi-file-earmark-spreadsheet fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Laporan Excel</h6>
                                <p class="mb-0 small text-muted">Export data ke Excel mudah</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm">
                            <i class="bi bi-shield-check fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Role Access</h6>
                                <p class="mb-0 small text-muted">Akses admin & staff terpisah</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Masuk ke Sistem</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="admin@wikrama.sch.id"
                            value="{{ old('email') }}"
                            required
                        >

                        {{-- 🔴 ERROR EMAIL --}}
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Password"
                            required
                        >

                        {{-- 🔴 ERROR PASSWORD --}}
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.hero-section { display: none !important; }
.features-section { display: none !important; }
.navbar-landing { position: static !important; box-shadow: none; }
</style>
@endpush
