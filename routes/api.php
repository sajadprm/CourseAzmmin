<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\course\CourseController;
use App\Http\Controllers\dashboard\UserController;
use App\Http\Controllers\dashboard\ReportController;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/token/validate', [AuthController::class, 'tokenIsValid']);


Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::put('/dashboard/update-email', [UserController::class, 'updateEmail']);
    Route::get('/dashboard/profile', [UserController::class, 'profile']);
    Route::get('/dashboard/report_entry_exit', [ReportController::class, 'reportEntryExit']);
});





Route::get('/courses', [CourseController::class, 'all'])->name('courses.all');
Route::get('/courses/{id}', [CourseController::class, 'course'])->name('courses.show');
