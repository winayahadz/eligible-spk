<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\Grade;
use App\Models\SpkResult;
use App\Models\Student;
use App\Services\SAWService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $studentsCount = Student::count();
        
        $eligibleCount = 0;
        if ($studentsCount > 0) {
            $eligibleCount = SpkResult::where('is_eligible', true)
                ->whereHas('student', function($q) {
                    $q->where('is_active', true);
                })->count();
        }

        $quota = ceil($studentsCount * 0.40);
        $criterias = Criteria::all();
        
        $results = SpkResult::with('student')
            ->orderBy('rank', 'asc')
            ->paginate(10);

        $evaluation = app(SAWService::class)->calculateSpearman();

        return view('dashboard', compact('studentsCount', 'eligibleCount', 'quota', 'criterias', 'results', 'evaluation'));
    }

    public function updateWeights(Request $request)
    {
        $weights = $request->input('weights');
        
        if (!$weights) {
            return back()->with('error', 'Tidak ada kriteria untuk diperbarui.');
        }

        $total = array_sum($weights);

        if ($total != 100) {
            return back()->with('error', 'Total bobot harus tepat 100%.');
        }

        foreach ($weights as $id => $weight) {
            Criteria::where('id', $id)->update(['weight' => $weight / 100]);
        }

        // Recalculate if we have students
        if (Student::count() > 0) {
            app(SAWService::class)->calculate();
        }

        return back()->with('success', 'Bobot berhasil diperbarui dan kalkulasi ulang dijalankan.');
    }

    public function toggleStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->is_active = !$student->is_active;
        $student->save();

        // Recalculate immediately for escalation
        app(SAWService::class)->calculate();

        return back()->with('success', 'Status siswa berhasil diubah.');
    }

    public function deleteAll()
    {
        Student::query()->delete();
        SpkResult::query()->delete();

        return back()->with('success', 'Seluruh data berhasil dibersihkan.');
    }

    public function downloadTemplate()
    {
        $filename = "template_spk_snbp.csv";
        $path = storage_path('app/' . $filename);
        
        $file = fopen($path, 'w');
        fputcsv($file, ['NIS', 'Nama', 'Nilai S1', 'Nilai S2', 'Nilai S3', 'Nilai S4', 'Nilai S5', 'Urutan']);
        fputcsv($file, ['12345', 'Contoh Siswa', '85', '87', '90', '88', '92', '1']);
        fclose($file);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        
        // Detect delimiter
        $handle = fopen($path, "r");
        $firstLine = fgets($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($handle);

        $header = true;
        $criterias = Criteria::orderBy('id')->get();
        
        $csvData = [];
        while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
            if ($header) {
                $header = false;
                continue;
            }
            $data = array_map('trim', $data);
            if(count($data) >= 7 && !empty($data[0])) {
                $csvData[] = $data;
            }
        }
        fclose($handle);

        if (empty($csvData)) {
            return back()->with('error', 'File CSV kosong atau tidak memiliki format yang benar.');
        }

        // Cek duplikat NIS (Mencegah insert ganda saat append data)
        $nises = array_column($csvData, 0);
        $existingStudents = Student::whereIn('nis', $nises)->pluck('nis')->toArray();
        if (!empty($existingStudents)) {
            return back()->with('error', 'Gagal Import! Terdapat siswa dengan NIS yang sudah ada di database: ' . implode(', ', $existingStudents));
        }
        
        DB::beginTransaction();
        try {
            foreach ($csvData as $data) {
                $student = Student::create([
                    'nis' => $data[0],
                    'nama' => $data[1],
                    'is_active' => true
                ]);

                $rankPakar = (isset($data[7]) && is_numeric($data[7])) ? (int)$data[7] : null;
                SpkResult::create([
                    'student_id' => $student->id,
                    'rank_pakar' => $rankPakar
                ]);

                for($i=0; $i<5; $i++) {
                    if(isset($criterias[$i])) {
                        Grade::create([
                            'student_id' => $student->id,
                            'criteria_id' => $criterias[$i]->id,
                            'score' => (float) str_replace(',', '.', $data[$i+2])
                        ]);
                    }
                }
            }
            
            // Jalankan kalkulasi SAW
            app(SAWService::class)->calculate();
            
            DB::commit();
            return back()->with('success', 'Data berhasil ditambahkan dan dikalkulasi ulang.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat import data: ' . $e->getMessage());
        }
    }
}
