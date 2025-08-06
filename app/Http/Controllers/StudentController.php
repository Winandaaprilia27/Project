<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar semua siswa
     */
    public function index()
    {
        $jumlahStudent = Student::count();
        $students = Student::all();
        return view('students.index',compact('students','jumlahStudent'));
    }

    /**
     * Menampilkan form tambah siswa baru
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Menyimpan data siswa baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'gender' => 'required|in:Laki-Laki,Perempuan', // sesuai input form
        'address' => 'required|string',
        'class' => 'nullable|string|unique:students,class', // ✅ perbaikan di sini
        'phone' => 'nullable|string|max:20',
    ]);

    
        Student::create($validated);
        $jumlahStudent = Student::count();
        return redirect()->route('students.index', 'jumlahStudent')
                        ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail siswa
     */
    public function show($id)
    {
        try {
            $student = Student::findOrFail($id);
            return view('students.show', compact('student'));
        } catch (\Exception $e) {
            return redirect()->route('students.index')
                ->with('error', 'Siswa tidak ditemukan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form edit siswa
     */
    public function edit($id)
    {
        try {
            $student = Student::findOrFail($id);
            return view('students.edit', compact('student'));
        } catch (\Exception $e) {
            return redirect()->route('students.index')
                ->with('error', 'Siswa tidak ditemukan: ' . $e->getMessage());
        }
    }

    /**
     * Mengupdate data siswa
     */
    public function update(Request $request, $id)
    {
       $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:100',
        'gender' => 'required|in:Laki-Laki,Perempuan',
        'address' => 'required|string|max:255',
        'class' => 'nullable|string|unique:students,class,'.$id, // ✅ perbaikan di sini
        'phone' => 'nullable|string|max:20',
        'birth_date' => 'nullable|date',
]);



        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $student = Student::findOrFail($id);
            $student->update($request->all());
            
            return redirect()->route('students.index')
                ->with('success', 'Data siswa berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menghapus data siswa
     */
    public function destroy($id)
    {
        try {
            $student = Student::findOrFail($id);
            $student->delete();
            
            return redirect()->route('students.index')
                ->with('success', 'Data siswa berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}