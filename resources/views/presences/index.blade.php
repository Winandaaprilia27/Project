@extends('layouts.app')

@section('title', 'Data Presensi')

@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="m-0 text-white">Presensi</h4>
        <form method="GET" action="{{ route('presences.index') }}">
            <input type="date" name="tanggal" value="{{ request('tanggal', now()->format('Y-m-d')) }}" onchange="this.form.submit()">
        </form>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('presences.store') }}">
            @csrf
            <input type="hidden" name="tanggal" value="{{ request('tanggal', now()->format('Y-m-d')) }}">

            <div class="table-responsive">
                <table class="table table-bordered text-center">
                   <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Hadir</th>
                            <th>Sakit</th>
                            <th>Izin</th>
                            <th>Alfa</th>
                            <th>Catatan Aktivitas</th>
                        </tr>
                    </thead>
                   <tbody>
                    @foreach($students as $index => $student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $student->name }}</td>
                        @foreach(['hadir', 'sakit', 'izin', 'alfa'] as $status)
                        <td>
                            <input type="radio" 
                                name="presensi[{{ $student->id }}][status]" 
                                value="{{ $status }}" 
                                required>
                        </td>
                        @endforeach
                        <td>
                            <input type="text" 
                                name="presensi[{{ $student->id }}][activity]" 
                                class="form-control" 
                                placeholder="Tulis aktivitas...">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Simpan Presensi</button>
        </form>
    </div>
</div>
@endsection