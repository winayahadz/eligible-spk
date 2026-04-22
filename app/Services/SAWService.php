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
                        ['v_score' => 0, 'rank' => 0, 'is_eligible' => false]
                    );
                }
            }
        }

        if ($eligibleCandidates->isEmpty()) return;

        // 2. Prepare Matrix and find Max values for normalization
        $criterias = Criteria::all();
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
            $maxValues[$criteria->id] = $maxScore > 0 ? $maxScore : 1; // prevent division by zero
        }

        // 3. Calculate V Score (Normalization * Weight)
        $results = [];
        foreach ($eligibleCandidates as $student) {
            $vScore = 0;
            foreach ($criterias as $criteria) {
                $grade = $student->grades->firstWhere('criteria_id', $criteria->id);
                $score = $grade ? $grade->score : 0;
                
                // Normalization (Benefit: score / max)
                $normalizedScore = $score / $maxValues[$criteria->id];
                
                // Preference Value
                $vScore += $normalizedScore * $criteria->weight;
            }

            $results[] = [
                'student_id' => $student->id,
                'v_score' => $vScore,
            ];
        }

        // 4. Sort by V Score DESC (Ranking)
        usort($results, function($a, $b) {
            return $b['v_score'] <=> $a['v_score'];
        });

        // 5. Determine Quota (40% of TOTAL uploaded students, not just candidates)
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
                    'rank' => $rank,
                    'is_eligible' => $isEligible
                ]
            );
            $rank++;
        }

        // Handle inactive students setting their results to 0/false if they were skipped above
        $inactiveStudents = Student::where('is_active', false)->get();
        foreach ($inactiveStudents as $inactive) {
            SpkResult::updateOrCreate(
                ['student_id' => $inactive->id],
                ['v_score' => 0, 'rank' => 0, 'is_eligible' => false]
            );
        }
    }
}
