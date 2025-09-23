<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\course\CourseController;

use App\Http\Controllers\dashboard\UserController;
use App\Http\Controllers\dashboard\ReportController;

use App\Http\Controllers\admin\CourseController as AdminCourseController;
use App\Http\Controllers\admin\QuestionController;
use App\Http\Controllers\admin\StageController;
use App\Http\Controllers\admin\TestController;
use App\Http\Controllers\admin\UserController as AdmonUserController;
use App\Http\Controllers\dashboard\MyCourseController;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/token/validate', [AuthController::class, 'tokenIsValid']);
Route::get('/courses/{course_id}/stages', [CourseController::class, 'getStages']);

Route::post('/course/streaming-video-time', [CourseController::class, 'streamingVideoTime']);
Route::post('/course/stage/set-full-watch', [CourseController::class, 'setFullWatchVideo']);
Route::post('/course/register', [CourseController::class, 'registerCourse']);
Route::post('/course/show-register-course', [CourseController::class, 'showRegisterCourse']);
Route::get('/course/get-log-user', [CourseController::class, 'getlogsUser']);
Route::get('/course/get-log-course', [CourseController::class, 'getlogsCourse']);






Route::middleware([])->prefix('admin')
    ->group(function () {
        Route::post('/courses', [AdminCourseController::class, 'store']);

        Route::post('/courses/{id}', [AdminCourseController::class, 'update']);
        Route::delete('/courses/{id}', [AdminCourseController::class, 'destroy']);
        Route::get('/courses', [AdminCourseController::class, 'all']);



        Route::post('/stages', [StageController::class, 'store']);
        Route::post('/stages/{id}', [StageController::class, 'update']);
        Route::delete('/stages/{id}', [StageController::class, 'destroy']);
        Route::get('/stages', [StageController::class, 'all']);


        Route::post('/users', [AdmonUserController::class, 'store']);
        Route::post('/log-view-user', [AdmonUserController::class, 'getLogViewUser']);
        Route::post('/users/{id}', [AdmonUserController::class, 'update']);
        Route::delete('/users/{id}', [AdmonUserController::class, 'destroy']);
        Route::get('/users', [AdmonUserController::class, 'all']);
        Route::post('/get-user', [AdmonUserController::class, 'getUser']);




        Route::get('/tests', [TestController::class, 'all']);
        Route::post('/tests', [TestController::class, 'store']);
        Route::put('/tests/{id}', [TestController::class, 'update']);
        Route::delete('/tests/{id}', [TestController::class, 'destroy']);
        Route::get('/tests/{id}', [TestController::class, 'getTest']);
        Route::post('/tests/get-test-questions', [TestController::class, 'getTestAndQuestion']);
        Route::post('/tests/store-answers', [TestController::class, 'storeAnswers']);
        Route::post('/tests/check-participation', [TestController::class, 'checkParticipation']);



        Route::get('/questions/{test_id}', [QuestionController::class, 'index']);
        Route::post('/questions', [QuestionController::class, 'store']);
        Route::get('/questions/show/{id}', [QuestionController::class, 'show']);
        Route::put('/questions/{id}', [QuestionController::class, 'update']);
        Route::delete('/questions/{id}', [QuestionController::class, 'destroy']);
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




    Route::post('/dashboard/update-email', [UserController::class, 'updateEmail']);
    Route::get('/dashboard/profile', [UserController::class, 'profile']);
    Route::get('/dashboard/report_entry_exit', [ReportController::class, 'reportEntryExit']);
    Route::post('/dashboard/myCourse', [MyCourseController::class, 'myCourses']);
});





Route::get('/courses', [CourseController::class, 'all'])->name('courses.all');
Route::get('/courses/{id}', [CourseController::class, 'course'])->name('courses.show');
