<?php

namespace App\Http\Controllers;

use App\Models\SpkResult;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportPdf()
    {
        $results = SpkResult::with('student')->orderBy('rank', 'asc')->get();
        
        if ($results->isEmpty()) {
            return back()->with('error', 'Tidak ada data untuk diexport.');
        }

        $pdf = Pdf::loadView('exports.results-pdf', compact('results'));
        return $pdf->download('laporan-snbp-smkn5.pdf');
    }

    public function exportExcel()
    {
        $results = SpkResult::with('student')->orderBy('rank', 'asc')->get();
        
        if ($results->isEmpty()) {
            return back()->with('error', 'Tidak ada data untuk diexport.');
        }

        $headers = [
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan-snbp-smkn5.csv',
            'Expires'             => '0',
            'Pragma'              => 'public'
        ];

        $columns = ['Peringkat', 'NIS', 'Nama Siswa', 'Skor SAW', 'Status'];

        $callback = function() use ($results, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            foreach ($results as $item) {
                fputcsv($file, [
                    $item->rank,
                    $item->student->nis,
                    $item->student->nama,
                    number_format($item->v_score, 4),
                    $item->is_eligible ? 'Eligible' : 'Tidak Eligible'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
