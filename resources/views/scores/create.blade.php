@extends('layouts.app')

@section('title', 'Tambah Nilai')

@section('content')
<div class="container">
    <h2>Tambah Nilai</h2>
    <form action="{{ route('scores.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="student_id" class="form-label">Nama Siswa</label>
            <select name="student_id" class="form-control" required>
                <option value="">Pilih Siswa</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="materi" class="form-label">Materi</label>
            <select name="materi" class="form-control" required>
                <option value="">Pilih Materi</option>
                <option value="Pencak Dasar">Pencak Dasar</option>
                <option value="Kuda-Kuda">Kuda-Kuda</option>
                <option value="Jurus">Jurus</option>
                <option value="Sparring">Sparring</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" name="nilai" id="nilai" class="form-control" required min="0" max="100">
        </div>



        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const nilaiInput = document.getElementById('nilai');
    const kategoriInput = document.getElementById('kategori');

    nilaiInput.addEventListener('input', function() {
        const nilai = parseInt(this.value);
        let kategori = '';

        if (nilai >= A) kategori = 'Sangat Baik';
        else if (nilai >= B) kategori = 'Baik';
        else if (nilai >= C) kategori = 'Cukup';
        else if (nilai >= D) kategori = 'Kurang';
        else kategori = '';

        kategoriInput.value = kategori;
    });
</script>
@endpush
