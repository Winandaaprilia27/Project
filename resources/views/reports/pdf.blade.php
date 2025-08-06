<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Presensi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #ddd; }
    </style>
</head>
<body>
    <h3 style="text-align: center;">Laporan Presensi</h3>
    <p>Periode: {{ $start_date }} s/d {{ $end_date }}</p>
    <table>
        <thead>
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
</body>
</html>
