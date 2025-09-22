@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')
@section('page-title', 'Overview')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-primary-light text-primary">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <p class="stat-label">Mahasiswa Bimbingan</p>
                <h5 class="stat-value">12</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-success-light text-success">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <p class="stat-label">Konsultasi Hari Ini</p>
                <h5 class="stat-value">3</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-warning-light text-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="stat-label">Menunggu Review</p>
                <h5 class="stat-value">5</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-info-light text-info">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <p class="stat-label">Skripsi Selesai</p>
                <h5 class="stat-value">8</h5>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-1">Aktivitas Terbaru</h5>
        <p class="text-muted mb-0">Ringkasan aktivitas konsultasi</p>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <i class="fas fa-circle text-success me-2"></i> Mahasiswa Raihan Naufal Sauqi melakukan konsultasi Bab 1.
                <span class="float-end text-muted">2 jam lalu</span>
            </li>
            <li class="list-group-item">
                <i class="fas fa-circle text-info me-2"></i> Mahasiswa Siti Nurhaliza mengirimkan proposal untuk review.
                <span class="float-end text-muted">5 jam lalu</span>
            </li>
            <li class="list-group-item">
                <i class="fas fa-circle text-warning me-2"></i> Mahasiswa Budi Santoso meminta konsultasi metodologi.
                <span class="float-end text-muted">1 hari lalu</span>
            </li>
        </ul>
    </div>
</div>
@endsection