<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $jumlahPresence = Presence::count();
        $tanggal = $request->query('tanggal', date('Y-m-d'));

        // Ambil semua siswa, hanya diurutkan berdasarkan nama
        $students = Student::orderBy('name')->get();

        // Ambil presensi berdasarkan tanggal dan urutkan berdasarkan student_id
        $presences = Presence::where('date', $tanggal)->get()->keyBy('student_id');

        return view('presences.index', compact('students', 'presences', 'tanggal', 'jumlahPresence'));
    }

    public function create(Request $request)
    {
        $tanggal = $request->query('tanggal', date('Y-m-d'));

        $students = Student::orderBy('name')->get();

        // Ambil presensi yang sudah ada di tanggal tersebut
        $presences = Presence::where('date', $tanggal)->get()->keyBy('student_id');

        return view('presences.create', compact('students', 'presences', 'tanggal'));
    }

    public function store(Request $request)
    {
        $tanggal = $request->input('tanggal');

        // Validasi input
        $request->validate([
            'presensi' => 'required|array',
            'presensi.*.status' => 'required|in:hadir,izin,sakit,alfa',
            'presensi.*.activity' => 'nullable|string|max:255',
        ]);

        try {
            // Hapus dulu presensi pada tanggal tersebut
            Presence::where('date', $tanggal)->delete();

            // Simpan semua presensi yang dikirim
            foreach ($request->input('presensi') as $studentId => $data) {
                Presence::create([
                    'student_id' => $studentId,
                    'date' => $tanggal,
                    'status' => $data['status'],
                    'activity' => $data['activity'] ?? null,
                ]);
            }

            return redirect()->route('presences.index', ['tanggal' => $tanggal])
                ->with('success', 'Presensi berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan presensi: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan presensi.');
        }
    }
}
