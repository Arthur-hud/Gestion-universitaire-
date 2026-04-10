<?php

namespace App\Services;

use App\Models\User;

final class StudentGradeSummary
{
    /**
     * Moyenne générale : moyenne pondérée par les crédits ECTS de chaque matière,
     * chaque moyenne de matière étant la moyenne des notes ramenées sur /20.
     * La moyenne n'est renvoyée que si toutes les évaluations des cours suivis ont une note.
     *
     * @return array{
     *     total_exercises: int,
     *     graded_exercises: int,
     *     all_graded: bool,
     *     general_average: float|null,
     *     has_evaluations: bool
     * }
     */
    public static function forStudent(User $user): array
    {
        $courses = $user->courses()->with([
            'exercises.marks' => static fn ($q) => $q->where('student_id', $user->id),
        ])->get();

        $totalExercises = 0;
        $gradedExercises = 0;
        $weightedNum = 0.0;
        $weightedDen = 0.0;

        foreach ($courses as $course) {
            $exercises = $course->exercises;
            if ($exercises->isEmpty()) {
                continue;
            }

            $totalExercises += $exercises->count();
            $normalizedScores = [];

            foreach ($exercises as $exercise) {
                $mark = $exercise->marks->first();
                if ($mark !== null && $mark->score !== null) {
                    $gradedExercises++;
                    $max = max((float) $exercise->max_score, 1.0);
                    $normalizedScores[] = ((float) $mark->score / $max) * 20.0;
                }
            }

            if (count($normalizedScores) === $exercises->count()) {
                $courseAverage = array_sum($normalizedScores) / count($normalizedScores);
                $credits = max(1, (int) $course->credits);
                $weightedNum += $courseAverage * $credits;
                $weightedDen += $credits;
            }
        }

        $hasEvaluations = $totalExercises > 0;
        $allGraded = $hasEvaluations && $gradedExercises === $totalExercises;

        $generalAverage = null;
        if ($allGraded && $weightedDen > 0) {
            $generalAverage = round($weightedNum / $weightedDen, 2);
        }

        return [
            'total_exercises' => $totalExercises,
            'graded_exercises' => $gradedExercises,
            'all_graded' => $allGraded,
            'general_average' => $generalAverage,
            'has_evaluations' => $hasEvaluations,
        ];
    }
}
