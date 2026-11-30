<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AcademyController;
use App\Http\Controllers\Api\CourseController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/academy/{academy}/courses', [AcademyController::class, 'courses']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('academies', AcademyController::class);

    Route::apiResource('courses', CourseController::class);

    Route::get('/course/{course}/students', [CourseController::class, 'students']);

    Route::post('/courses/{course}/enroll/{student}', [CourseController::class, 'enroll']);

    Route::delete('/courses/{course}/unenroll/{student}', [CourseController::class, 'unenroll']);


});