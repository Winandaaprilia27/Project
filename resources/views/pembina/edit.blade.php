@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Pembina</h2>
    <form action="{{ route('pembina.update', $pembina->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pembina->nama }}" required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $pembina->email }}" required>
        </div>
        <div class="mb-3">
            <label for="password">Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('pembina.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
