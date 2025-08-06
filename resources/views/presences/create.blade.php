@extends('layouts.app')

@section('title', 'Input Presensi')

@section('content')
<div class="container">
    <h1>Input Presensi Tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('presences.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->class ?? '-' }}</td>
                    <td>
                        <select name="presensi[{{ $student->id }}]" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="hadir" {{ (isset($presences[$student->id]) && $presences[$student->id]->status == 'hadir') ? 'selected' : '' }}>Hadir</option>
                            <option value="izin" {{ (isset($presences[$student->id]) && $presences[$student->id]->status == 'izin') ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ (isset($presences[$student->id]) && $presences[$student->id]->status == 'sakit') ? 'selected' : '' }}>Sakit</option>
                            <option value="alfa" {{ (isset($presences[$student->id]) && $presences[$student->id]->status == 'alfa') ? 'selected' : '' }}>Alfa</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="activity[{{ $student->id }}]" class="form-control"
                            value="{{ $presences[$student->id]->activity ?? '' }}" placeholder="Isi aktivitas (opsional)">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">Simpan Presensi</button>
    </form>
</div>
@endsection