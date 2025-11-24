<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    public function getStudentCourses(int $studentId): array
    {
        $courses = Course::query()
            ->with(['enrollments' => function ($q) use ($studentId) {
                $q->where('student_id', $studentId);
            }])
            ->get();

        return $courses
            ->map(function (Course $course) {
                $enrollment = $course->enrollments->first();
                $expiresAt = $enrollment?->expires_at;

                return [
                    'id'         => $course->id,
                    'title'      => $course->title,
                    'has_access' => $expiresAt?->isFuture() ?? false,
                    'expires_at' => $expiresAt?->toDateTimeString(),
                ];
            })
            ->sortByDesc('has_access')
            ->values()
            ->toArray();
    }

    public function enroll(int $studentId, int $courseId, int $days): Enrollment
    {
        return DB::transaction(function () use ($studentId, $courseId, $days) {
            $now = now();

            $this->LockTransactionByStudent($studentId);

            $existingEnrollment = Enrollment::where('student_id', $studentId)
                ->where('course_id', $courseId)
                ->first();

            $this->CheckActiveCurses($studentId, $now, $existingEnrollment);

            return $this->CreateOrUpdateEnrollment($existingEnrollment, $studentId, $courseId, $now, $days);
        });
    }

    public function checkCourseAccess(int $courseId, int $studentId): array
    {
        $enrollment = Enrollment::query()
            ->where('course_id', $courseId)
            ->where('student_id', $studentId)
            ->with('course')
            ->first();

        if (!$enrollment) {
            return [
                'id' => $courseId,
                'title' => null,
                'has_access' => false,
                'expires_at' => null,
            ];
        }

        return [
            'id' => $enrollment->course->id,
            'title' => $enrollment->course->title,
            'has_access' => $enrollment->expires_at?->isFuture() ?? false,
            'expires_at' => $enrollment->expires_at?->toDateTimeString(),
        ];
    }

    private function getBaseExpirationDate(Enrollment $enrollment, Carbon $fallback): Carbon
    {
        if ($enrollment->exists && $enrollment->expires_at && $enrollment->expires_at->isFuture()) {
            return $enrollment->expires_at;
        }

        return $fallback;
    }

    private function CheckActiveCurses(int $studentId, Carbon $now, $existingEnrollment): void
    {
        $activeEnrollmentsCount = Enrollment::where('student_id', $studentId)
            ->where('expires_at', '>', $now)
            ->when($existingEnrollment, function ($query) use ($existingEnrollment) {
                $query->where('id', '!=', $existingEnrollment->id);
            })
            ->count();

        $isNewOrExpired = !$existingEnrollment || !$existingEnrollment->isActive();

        if ($isNewOrExpired && $activeEnrollmentsCount >= 2) {
            throw ValidationException::withMessages([
                'limit' => 'У вас не может быть больше двух купленных курсов!',
            ]);
        }
    }

    private function CreateOrUpdateEnrollment($existingEnrollment, int $studentId, int $courseId, Carbon $now, int $days): Enrollment
    {
        $enrollment = $existingEnrollment ?? new Enrollment([
            'student_id' => $studentId,
            'course_id' => $courseId,
        ]);

        $baseDate = $this->getBaseExpirationDate($enrollment, $now);
        $enrollment->expires_at = $baseDate->copy()->addDays($days);
        $enrollment->save();
        return $enrollment;
    }

    private function LockTransactionByStudent(int $studentId): void
    {
        Student::where('id', $studentId)->lockForUpdate()->firstOrFail();
    }
}
