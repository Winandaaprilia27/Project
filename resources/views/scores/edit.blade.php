@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="container">
    <h2>Edit Nilai</h2>
    <form action="{{ route('scores.update', $score->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="student_id" class="form-label">Nama Siswa</label>
            <select name="student_id" class="form-control" required>
                <option value="">Pilih Siswa</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ $score->student_id == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="materi" class="form-label">Materi</label>
            <select name="materi" class="form-control" required>
                <option value="">Pilih Materi</option>
                <option value="Pencak Dasar" {{ $score->materi == 'Pencak Dasar' ? 'selected' : '' }}>Pencak Dasar</option>
                <option value="Kuda-Kuda" {{ $score->materi == 'Kuda-Kuda' ? 'selected' : '' }}>Kuda-Kuda</option>
                <option value="Jurus" {{ $score->materi == 'Jurus' ? 'selected' : '' }}>Jurus</option>
                <option value="Sparring" {{ $score->materi == 'Sparring' ? 'selected' : '' }}>Sparring</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" name="nilai" id="nilai" class="form-control" value="{{ $score->nilai }}" required min="0" max="100">
        </div>



        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const nilaiInput = document.getElementById('nilai');
    const kategoriInput = document.getElementById('kategori');

    function updateKategori() {
        const nilai = parseInt(nilaiInput.value);
        let kategori = '';

        if (nilai >= A) kategori = 'Sangat Baik';
        else if (nilai >= B) kategori = 'Baik';
        else if (nilai >= C) kategori = 'Cukup';
        else if (nilai >= D) kategori = 'Kurang';
        else kategori = '';

        kategoriInput.value = kategori;
    }

    nilaiInput.addEventListener('input', updateKategori);

    // Set initial kategori on page load
    updateKategori();
</script>
@endpush
