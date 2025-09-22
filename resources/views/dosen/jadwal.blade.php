@extends('layouts.dosen')

@section('title', 'Kelola Jadwal Konsultasi')
@section('page-title', 'Kelola Jadwal Konsultasi')

@section('content')
<!-- Day Selector -->
<div class="day-segmented-control">
    <button class="day-segmented-btn active" onclick="switchDay('senin')">Senin</button>
    <button class="day-segmented-btn" onclick="switchDay('selasa')">Selasa</button>
    <button class="day-segmented-btn" onclick="switchDay('rabu')">Rabu</button>
    <button class="day-segmented-btn" onclick="switchDay('kamis')">Kamis</button>
    <button class="day-segmented-btn" onclick="switchDay('jumat')">Jumaat</button>
</div>

<!-- Pilih Jadwal Bimbingan Card -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-1">Tambah Rentang Waktu</h5>
        <p class="text-muted mb-3">Menambahkan rentang waktu untuk jadwal bimbingan</p>
        
        <!-- Tambah Rentang Waktu -->
        <div class="mb-4">
          
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Waktu Mulai</label>
                    <input type="time" class="form-control" placeholder="--:--">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Waktu Selesai</label>
                    <input type="time" class="form-control" placeholder="--:--">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary">Tambahkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rentang Waktu Tersedia Card -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-1">Rentang Waktu Tersedia</h5>
        <p class="text-muted mb-3">Daftar rentang waktu yang tersedia</p>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="time-range-card">
                    <div class="time-range-info">
                        <h6 class="mb-1">13:00 - 16:00</h6>
                        <small class="text-muted">6 slot (30 menit/slot)</small>
                    </div>
                    <button class="btn btn-success btn-sm">Aktif</button>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="time-range-card">
                    <div class="time-range-info">
                        <h6 class="mb-1">13:00 - 16:00</h6>
                        <small class="text-muted">6 slot (30 menit/slot)</small>
                    </div>
                    <button class="btn btn-success btn-sm">Aktif</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Slot Tersedia Card -->
<div class="card">
    <div class="card-body">
        <h5 class="mb-1">Slot Tersedia (30 menit/slot)</h5>
        <p class="text-muted mb-3">List slot yang tersedia</p>
        
        <div class="time-slots">
            <div class="slot-card slot-available">
                <div class="slot-time">13:00</div>
                <div class="slot-status">Tersedia</div>
            </div>
            <div class="slot-card slot-available">
                <div class="slot-time">13:30</div>
                <div class="slot-status">Tersedia</div>
            </div>
            <div class="slot-card slot-booked">
                <div class="slot-time">14:00</div>
                <div class="slot-status">Terbooking</div>
            </div>
            <div class="slot-card slot-available">
                <div class="slot-time">14:30</div>
                <div class="slot-status">Tersedia</div>
            </div>
            <div class="slot-card slot-booked">
                <div class="slot-time">15:00</div>
                <div class="slot-status">Terbooking</div>
            </div>
            <div class="slot-card slot-available">
                <div class="slot-time">15:30</div>
                <div class="slot-status">Tersedia</div>
            </div>
        </div>
    </div>
</div>

<script>
function switchDay(day) {
    // Remove active class from all buttons
    document.querySelectorAll('.day-segmented-btn').forEach(btn => btn.classList.remove('active'));
    
    // Add active class to clicked button
    event.target.classList.add('active');
    
    // Here you would typically load different time slots for the selected day
    console.log('Switched to:', day);
}
</script>
@endsection
