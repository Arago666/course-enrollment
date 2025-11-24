<?php

use App\Http\Controllers\Api\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::get('/students/{id}/courses', [EnrollmentController::class, 'getStudentCourses']);
Route::post('/enroll', [EnrollmentController::class, 'enroll']);
Route::get('/courses/{id}/access', [EnrollmentController::class, 'checkAccess']);
