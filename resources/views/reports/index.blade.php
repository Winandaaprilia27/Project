@extends('layouts.app')

@section('title', 'Laporan Presensi')

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h4> Laporan Presensi </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('reports.generate') }}" method="GET">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status Kehadiran </label>
                <select name="status" class="form-control">
                    <option value=""> Semua Status </option>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alfa">Alfa</option>
                </select>
                <br>
            <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
        </form>
    </div>
</div>
@endsection