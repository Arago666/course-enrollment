<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\EnrollRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function __construct(protected EnrollmentService $enrollmentService) {}

    public function getStudentCourses(int $studentId): JsonResponse
    {
        return response()->json($this->enrollmentService->getStudentCourses($studentId));
    }

    public function checkAccess(int $courseId, StudentRequest $request): JsonResponse
    {
        return response()->json($this->enrollmentService->checkCourseAccess($courseId, $request->student_id));
    }

    public function enroll(EnrollRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $enrollment = $this->enrollmentService->enroll(
                $data['student_id'],
                $data['course_id'],
                $data['days']
            );

            return response()->json([
                'message'    => 'Success',
                'student_id' => $enrollment->student_id,
                'course_id'  => $enrollment->course_id,
                'expires_at' => $enrollment->expires_at?->toDateTimeString(),
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => $e->errors()['limit'][0] ?? 'Ошибка валидации данных.',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Ошибка на сервере.'], 500);
        }
    }
}
