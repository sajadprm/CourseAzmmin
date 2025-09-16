<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\course\CourseController;

use App\Http\Controllers\dashboard\UserController;
use App\Http\Controllers\dashboard\ReportController;

use App\Http\Controllers\admin\CourseController as AdminCourseController;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/token/validate', [AuthController::class, 'tokenIsValid']);
Route::get('/courses/{course_id}/stages', [CourseController::class, 'getStages']);

Route::post('/course/streaming-video-time', [CourseController::class, 'streamingVideoTime']);
Route::post('/course/stage/set-full-watch', [CourseController::class, 'setFullWatchVideo']);
Route::post('/course/register', [CourseController::class, 'registerCourse']);
Route::post('/course/show-register-course', [CourseController::class, 'showRegisterCourse']);
Route::get('/course/get-log-user', [CourseController::class, 'getlogsUser']);






Route::middleware([])->prefix('admin')
    ->group(function () {
        Route::post('/courses', [AdminCourseController::class, 'store']);

        Route::put('/courses/{id}', [AdminCourseController::class, 'update']);
        Route::delete('/courses/{id}', [AdminCourseController::class, 'destroy']);
        Route::get('/courses', [AdminCourseController::class, 'all']);
    });


// Route::prefix('admin')->group(function () {
//     // Course Routes
//     Route::post('/courses', [AdminCourseController::class, 'store']);

//     Route::put('/courses/{id}', [AdminCourseController::class, 'update']);
//     Route::delete('/courses/{id}', [AdminCourseController::class, 'destroy']);
//     Route::get('/courses', [AdminCourseController::class, 'all']);
// });



Route::middleware('auth:api')->group(function () {
    Route::post('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);




    Route::put('/dashboard/update-email', [UserController::class, 'updateEmail']);
    Route::get('/dashboard/profile', [UserController::class, 'profile']);
    Route::get('/dashboard/report_entry_exit', [ReportController::class, 'reportEntryExit']);
});





Route::get('/courses', [CourseController::class, 'all'])->name('courses.all');
Route::get('/courses/{id}', [CourseController::class, 'course'])->name('courses.show');
