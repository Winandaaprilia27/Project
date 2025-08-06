<?php
namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Presence;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'nullable|in:hadir,izin,sakit,alfa',
            
        ]);

        $query = Presence::with(['student'])
            ->whereBetween('date', [$request->start_date, $request->end_date]);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $presences = $query->get();

        return view('reports.result', compact('presences'))
            ->with('start_date', $request->start_date)
            ->with('end_date', $request->end_date);
    }

    public function exportPDF(Request $request)
{
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    $presences = Presence::with('student')
        ->whereBetween('date', [$start_date, $end_date])
        ->orderBy('date', 'asc')
        ->get();

    $pdf = Pdf::loadView('reports.pdf', compact('presences', 'start_date', 'end_date'))->setPaper('A4', 'landscape');

    return $pdf->download("laporan-presensi_{$start_date}_{$end_date}.pdf");
}

    
}