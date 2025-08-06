@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Pembina</h2>
    <form action="{{ route('pembina.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('pembina.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
