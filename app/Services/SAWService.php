<?php

namespace App\Services;

use App\Models\Criteria;
use App\Models\Student;
use App\Models\SpkResult;

class SAWService
{
    public function calculate()
    {
        // 1. Get Active Students and their average scores
        $students = Student::with('grades.criteria')->where('is_active', true)->get();
        if ($students->isEmpty()) return;

        // Ensure we only process students who meet the minimum average requirement >= 85
        $eligibleCandidates = collect();

        foreach ($students as $student) {
            $totalScore = 0;
            $gradeCount = $student->grades->count();
            
            if ($gradeCount > 0) {
                foreach ($student->grades as $grade) {
                    $totalScore += $grade->score;
                }
                $averageScore = $totalScore / $gradeCount;
                
                // Syarat: rata-rata keseluruhan >= 85
                if ($averageScore >= 85) {
                    $eligibleCandidates->push($student);
                } else {
                    // Update as not eligible immediately if below 85
                    SpkResult::updateOrCreate(
                        ['student_id' => $student->id],
                        [
                            'v_score' => 0, 
                            'rank' => 0, 
                            'is_eligible' => false,
                            'proba_ml' => 0,
                            'label_ml' => 0,
                            'skor_hybrid' => 0
                        ]
                    );
                }
            }
        }

        if ($eligibleCandidates->isEmpty()) return;

        // 2. Prepare Matrix and find Max values for normalization
        $criterias = Criteria::orderBy('id')->get();
        $maxValues = [];

        foreach ($criterias as $criteria) {
            $maxScore = 0;
            foreach ($eligibleCandidates as $student) {
                $grade = $student->grades->firstWhere('criteria_id', $criteria->id);
                $score = $grade ? $grade->score : 0;
                if ($score > $maxScore) {
                    $maxScore = $score;
                }
            }
            $maxValues[$criteria->id] = $maxScore > 0 ? $maxScore : 1; 
        }

        // --- INTEGRASI MACHINE LEARNING (FASTAPI) ---
        $mlResults = [];
        try {
            $payload = $eligibleCandidates->map(function($student) use ($criterias) {
                $grades = [];
                foreach ($criterias as $index => $criteria) {
                    $grade = $student->grades->firstWhere('criteria_id', $criteria->id);
                    $grades['s' . ($index + 1)] = (float) ($grade ? $grade->score : 0);
                }
                return array_merge(['nama' => $student->nama], $grades);
            })->values()->toArray();

            $client = new \GuzzleHttp\Client();
            $url = 'http://127.0.0.1:8001/predict-eligible';
            
            $response = $client->post($url, [
                'json' => $payload,
                'timeout' => 10 // Batasi 10 detik saja
            ]);

            if ($response->getStatusCode() === 200) {
                $mlData = json_decode($response->getBody()->getContents(), true);
                $mlResults = $mlData['hasil'];
                \Log::info("API ML Success: Berhasil mengambil " . count($mlResults) . " data prediksi.");
            }
        } catch (\Exception $e) {
            \Log::error("API ML Error pada URL $url: " . $e->getMessage());
        }

        // 3. Calculate Hybrid Score (0.7 * SAW + 0.3 * ML Proba)
        $results = [];
        foreach ($eligibleCandidates as $index => $student) {
            $vScore = 0;
            foreach ($criterias as $criteria) {
                $grade = $student->grades->firstWhere('criteria_id', $criteria->id);
                $score = $grade ? $grade->score : 0;
                $normalizedScore = $score / $maxValues[$criteria->id];
                $vScore += $normalizedScore * $criteria->weight;
            }

            // Ambil probabilitas dari hasil ML (jika ada)
            $probaMl = isset($mlResults[$index]) ? $mlResults[$index]['proba'] : 0;
            $labelMl = isset($mlResults[$index]) ? $mlResults[$index]['label'] : 0;

            // Hybrid Score sesuai template Pertemuan 9: (0.7 * SAW) + (0.3 * ML)
            $skorHybrid = (0.7 * $vScore) + (0.3 * $probaMl);

            $results[] = [
                'student_id' => $student->id,
                'v_score' => $vScore,
                'proba_ml' => $probaMl,
                'label_ml' => $labelMl,
                'skor_hybrid' => $skorHybrid,
            ];
        }

        // 4. Sort by Skor Hybrid DESC (Ranking Baru)
        usort($results, function($a, $b) {
            return $b['skor_hybrid'] <=> $a['skor_hybrid'];
        });

        // 5. Determine Quota (40%)
        $totalUploadedStudents = Student::count();
        $quota = ceil($totalUploadedStudents * 0.40);

        // 6. Save Results
        $rank = 1;
        foreach ($results as $result) {
            $isEligible = $rank <= $quota;
            
            SpkResult::updateOrCreate(
                ['student_id' => $result['student_id']],
                [
                    'v_score' => $result['v_score'],
                    'proba_ml' => $result['proba_ml'],
                    'label_ml' => $result['label_ml'],
                    'skor_hybrid' => $result['skor_hybrid'],
                    'rank' => $rank,
                    'is_eligible' => $isEligible
                ]
            );
            $rank++;
        }

        // Handle inactive students
        $inactiveStudents = Student::where('is_active', false)->get();
        foreach ($inactiveStudents as $inactive) {
            SpkResult::updateOrCreate(
                ['student_id' => $inactive->id],
                [
                    'v_score' => 0, 
                    'rank' => 0, 
                    'is_eligible' => false,
                    'proba_ml' => 0,
                    'label_ml' => 0,
                    'skor_hybrid' => 0
                ]
            );
        }
    }

    public function calculateSpearman()
    {
        $results = SpkResult::with('student')->whereNotNull('rank_pakar')->where('rank_pakar', '>', 0)->get();
        if ($results->isEmpty()) return null;

        $n = $results->count();
        if ($n <= 1) return null;

        $sumD2 = 0;
        $top1Match = false;
        $eligibleMatchCount = 0;

        $totalUploadedStudents = Student::count();
        $quota = ceil($totalUploadedStudents * 0.40);

        $evalResults = [];

        foreach ($results as $r) {
            $d = $r->rank - $r->rank_pakar;
            $d2 = $d * $d;
            $sumD2 += $d2;

            if ($r->rank == 1 && $r->rank_pakar == 1) {
                $top1Match = true;
            }

            if ($r->rank > 0 && $r->rank <= $quota && $r->rank_pakar <= $quota) {
                $eligibleMatchCount++;
            }

            $evalResults[] = [
                'nama' => $r->student->nama ?? 'Unknown',
                'rank_spk' => $r->rank,
                'rank_pakar' => $r->rank_pakar,
                'd' => $d,
                'd2' => $d2
            ];
        }

        $spearman = 1 - ((6 * $sumD2) / ($n * (($n * $n) - 1)));
        $top1Accuracy = $top1Match ? 100 : 0;
        $top40Accuracy = ($quota > 0) ? ($eligibleMatchCount / $quota) * 100 : 0;

        return [
            'spearman' => round($spearman, 4),
            'top1_accuracy' => round($top1Accuracy, 2),
            'top40_accuracy' => round($top40Accuracy, 2),
            'n' => $n,
            'd2_sum' => $sumD2,
            'eval_results' => collect($evalResults)->sortBy('rank_spk')->values()->all()
        ];
    }
}
