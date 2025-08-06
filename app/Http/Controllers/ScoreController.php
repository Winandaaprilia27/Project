<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Models\Student;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index()
    {
        $scores = Score::all();
        $students = Student::whereIn('id', $scores->pluck('student_id'))->get();

        return view('scores.index', compact('scores', 'students', 'classes'));
    }


    public function create()
    {
    $students = Student::all();
    $materis = ['Kedisiplinan', 'Ketangkasan', 'Fisik', 'Mental', 'Baris-Berbaris'];
    return view('scores.create', compact('students', 'materis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'materi' => 'required|string',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        Score::create($request->all());
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function edit(Score $score)
    {
        $students = Student::all();
        return view('scores.edit', compact('score', 'students'));
    }

    public function update(Request $request, Score $score)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'materi' => 'required|string',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $score->update($request->all());
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(Score $score)
    {
        $score->delete();
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil dihapus.');
    }
}
