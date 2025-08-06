@extends('layouts.app')

@section('title', 'Hasil Laporan Presensi')

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h4>Hasil Laporan Presensi </h4>
        <p class="mb-0">Periode: {{ $start_date }} s/d {{ $end_date }}</p>
    </div>
    <div class="card-body">
        @if($presences->count())
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Catatan Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($presences as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->student->name }}</td>
                        <td>{{ $item->student->class ?? '-' }}</td>
                        <td>{{ $item->date }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>{{ $item->activity ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        
        </a>
        @else
            <div class="alert alert-warning">Tidak ada data presensi sesuai filter yang dipilih.</div>
        @endif
       
        <a href="{{ route('reports.pdf', ['start_date' => $start_date, 'end_date' => $end_date]) }}" target="_blank" class="btn btn-danger mt-3">
      Cetak PDF
     </a>

        <a href="{{ route('reports.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>
@endsection