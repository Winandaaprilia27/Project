@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Data Pembina</h2>
    <a href="{{ route('pembina.create') }}" class="btn btn-primary mb-3">Tambah Pembina</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembinas as $pembina)
            <tr>
                <td>{{ $pembina->nama }}</td>
                <td>{{ $pembina->email }}</td>
                <td>
                    <a href="{{ route('pembina.edit', $pembina->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('pembina.destroy', $pembina->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
