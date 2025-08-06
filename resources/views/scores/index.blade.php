@extends('layouts.app')

@section('title', 'Daftar Nilai dan Laporan Presensi')

@section('content')
<div class="container">
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="scores-tab" data-bs-toggle="tab" data-bs-target="#scores" type="button" role="tab">Daftar Nilai</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab">Laporan Presensi</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="myTabContent">
        <!-- Scores Tab -->
        <div class="tab-pane fade show active" id="scores" role="tabpanel">
            <h1 class="mt-3">Daftar Nilai Siswa</h1>
            <a href="{{ route('scores.create') }}" class="btn btn-primary mb-3">Tambah Nilai</a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Materi</th>
                        <th>Nilai</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($scores as $score)
                    <tr>
                        <td>{{ $score->student->name }}</td>
                        <td>{{ $score->materi }}</td>
                        <td>{{ $score->nilai }}</td>
                        <td>
                            @if($score->nilai >= 80)
                                Sangat Baik
                            @elseif($score->nilai >= 70)
                                Baik
                            @elseif($score->nilai >= 60)
                                Cukup
                            @else
                                Kurang
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('scores.edit', $score->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('scores.destroy', $score->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">Belum ada data nilai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Attendance Report Tab -->
        <div class="tab-pane fade" id="attendance" role="tabpanel">
            <div class="card shadow mt-3">
                <div class="card-header">
                    <h4>Laporan Presensi</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.generate') }}" method="GET">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="semester" class="form-label">Semester</label>
                                <select name="semester" class="form-control">
                                    <option value="">Pilih Semester</option>
                                    <option value="1">Semester 1</option>
                                    <option value="2">Semester 2</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status Kehadiran</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="hadir">Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="alfa">Alfa</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="class_id" class="form-label">Kelas</label>
                                <select name="class_id" class="form-control">
                                    <option value="">Semua Kelas</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
                        <button type="button" class="btn btn-success" onclick="printReport()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </form>

                    @isset($presences)
                    <div class="mt-4" id="report-content">
                        <h5 class="text-center mb-4">Laporan Presensi</h5>
                        <p class="text-center">
                            @if(request('semester'))
                                Semester {{ request('semester') }} | 
                            @endif
                            {{ \Carbon\Carbon::parse(request('start_date'))->format('d F Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d F Y') }}
                        </p>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($presences as $index => $presence)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $presence->student->nis }}</td>
                                        <td>{{ $presence->student->name }}</td>
                                        <td>{{ $presence->student->class->class_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($presence->date)->format('d F Y') }}</td>
                                        <td>
                                            @if($presence->status == 'hadir')
                                                <span class="badge bg-success">Hadir</span>
                                            @elseif($presence->status == 'izin')
                                                <span class="badge bg-info">Izin</span>
                                            @elseif($presence->status == 'sakit')
                                                <span class="badge bg-warning">Sakit</span>
                                            @else
                                                <span class="badge bg-danger">Alfa</span>
                                            @endif
                                        </td>
                                        <td>{{ $presence->note ?? '-' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data presensi</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            <h6>Rekapitulasi</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Hadir</td>
                                        <td>{{ $summary['hadir'] ?? 0 }}</td>
                                    </tr>
                                    <tr>
                                        <td>Izin</td>
                                        <td>{{ $summary['izin'] ?? 0 }}</td>
                                    </tr>
                                    <tr>
                                        <td>Sakit</td>
                                        <td>{{ $summary['sakit'] ?? 0 }}</td>
                                    </tr>
                                    <tr>
                                        <td>Alfa</td>
                                        <td>{{ $summary['alfa'] ?? 0 }}</td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>Total</strong></td>
                                        <td><strong>{{ $summary['total'] ?? 0 }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function printReport() {
        const printContent = document.getElementById('report-content').innerHTML;
        const originalContent = document.body.innerHTML;
        
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        window.location.reload();
    }
</script>
@endsection