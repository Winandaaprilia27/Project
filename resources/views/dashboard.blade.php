@extends('layouts.app')

@section('title', 'Dashboard Presensi Pencak Organisasi')

@section('name', 'Dashboard Presensi')

@section('content')
<div class="row">
    <!-- Kartu Total Siswa -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Siswa</h6>
                        <h3 class="mb-0">{{ $jumlahPresence ?? '0' }}</h3>
                    </div>
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Hadir -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Hadir</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'hadir')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Sakit -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Sakit</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'sakit')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-thermometer-half"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Izin -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Izin</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'izin')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Alfa -->
    <div class="col-md-3 mt-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Alfa</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'alfa')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Jadwal Latihan -->
<div class="row mt-4 g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-check me-2"></i> Jadwal Latihan</h5>
                <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Waktu</th>
                                <th>Jenis Latihan</th>
                                <th>Instruktur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Senin & Kamis</td>
                                <td>14:00 - 16:00</td>
                                <td>Materi dari pelatih</td>
                                <td>Mas Yanto</td>
                            </tr>
                            <tr>
                                <td>Rabu & Sabtu</td>
                                <td>14:00 - 17:00</td>
                                <td>Materi dari pelatih</td>
                                <td>Mas Yanto</td>
                            </tr>
                            <tr>
                                <td>Minggu</td>
                                <td>07:00 - 12:00</td>
                                <td>Materi dari pelatih</td>
                                <td>Mas Yanto</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Skrip presensi otomatis
function catatPresensi(status) {
    const now = new Date();
    const tanggal = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    const waktu = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

    const presensiData = { tanggal, waktu, status };

    document.getElementById('hasilPresensi').innerHTML = `
        <p><strong>Presensi berhasil dicatat:</strong></p>
        <p>Status: <span class="badge bg-${getStatusColor(status)}">${status}</span></p>
        <p>Tanggal: ${tanggal}</p>
        <p>Waktu: ${waktu}</p>
        <div class="alert alert-success mt-2 mb-0">
            <i class="bi bi-check-circle-fill me-2"></i> Presensi ${status} berhasil disimpan
        </div>
    `;
    console.log('Data presensi:', presensiData);
}

function getStatusColor(status) {
    switch (status) {
        case 'Hadir': return 'success';
        case 'Izin': return 'info';
        case 'Sakit': return 'warning';
        case 'Alpha': return 'danger';
        default: return 'secondary';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Grafik bisa diletakkan di sini kalau sudah siap
});
</script>
@endsection
