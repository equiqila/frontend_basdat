@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Overview')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-primary-light text-primary">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <p class="stat-label">Total Mahasiswa</p>
                <h5 class="stat-value">250</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-success-light text-success">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <p class="stat-label">Total Dosen</p>
                <h5 class="stat-value">40</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="icon-wrapper bg-warning-light text-warning">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <p class="stat-label">Skripsi Aktif</p>
                <h5 class="stat-value">120</h5>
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
                <h5 class="stat-value">80</h5>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-1">Aktivitas Terbaru</h5>
        <p class="text-muted mb-0">Ringkasan aktivitas sistem</p>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <i class="fas fa-circle text-success me-2"></i> Mahasiswa Raihan Naufal Sauqi mendaftar skripsi baru.
                <span class="float-end text-muted">2 jam lalu</span>
            </li>
            <li class="list-group-item">
                <i class="fas fa-circle text-info me-2"></i> Dosen Dr. Dwi Rantini S.Si memperbarui jadwal konsultasi.
                <span class="float-end text-muted">5 jam lalu</span>
            </li>
            <li class="list-group-item">
                <i class="fas fa-circle text-warning me-2"></i> Admin menambahkan user dosen baru.
                <span class="float-end text-muted">1 hari lalu</span>
            </li>
        </ul>
    </div>
</div>
@endsection