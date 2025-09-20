<?php

namespace App\Http\Controllers\course;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LogViewUser;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;


/**
 * @OA\Tag(
 *     name="Courses",
 *     description="مدیریت و مشاهده دوره‌ها"
 * )
 */


class CourseController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/courses",
     *     tags={"Courses"},
     *     summary="لیست دوره‌ها",
     *     description="نمایش لیست دوره‌ها به صورت صفحه‌بندی شده",
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="شماره صفحه (默認 1)",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="لیست دوره‌ها",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(
     *                     property="data",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="title", type="string", example="Laravel Basics"),
     *                         @OA\Property(property="description", type="string", example="Learn Laravel from scratch"),
     *                         @OA\Property(property="created_at", type="string", format="date-time"),
     *                         @OA\Property(property="updated_at", type="string", format="date-time")
     *                     )
     *                 ),
     *                 @OA\Property(property="per_page", type="integer", example=10),
     *                 @OA\Property(property="total", type="integer", example=25)
     *             )
     *         )
     *     ),
     *     @OA\Response(response=404, description="دوره‌ای یافت نشد")
     * )
     */
    public function all()
    {
        try {
            $courses = Course::orderByDesc('created_at')->paginate(10);

            if ($courses->isEmpty()) {
                return response()->json(['error' => "دوره‌ای یافت نشد"], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $courses
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'خطایی رخ داد',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * @OA\Get(
     *     path="/api/courses/{id}",
     *     tags={"Courses"},
     *     summary="نمایش جزئیات یک دوره",
     *     description="نمایش اطلاعات دوره با شناسه مشخص",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="شناسه دوره",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="اطلاعات دوره",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="title", type="string", example="Laravel Basics"),
     *                 @OA\Property(property="description", type="string", example="Learn Laravel from scratch"),
     *                 @OA\Property(property="created_at", type="string", format="date-time"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=404, description="دوره با شناسه مورد نظر یافت نشد")
     * )
     */


    public function course(int $courseId)
    {
        try {
            $course = Course::find($courseId);

            if (!$course) {
                return response()->json(['error' => "دوره با شناسه {$courseId} یافت نشد"], 404);
            }

            return response()->json(['success' => $course], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطایی رخ داد',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * @OA\Get(
     *     path="/api/courses/{courseId}/stages",
     *     operationId="getCourseStages",
     *     tags={"Courses"},
     *     summary="دریافت استیج‌های یک دوره",
     *     description="این متد تمام استیج‌های یک دوره مشخص را برمی‌گرداند",
     *     @OA\Parameter(
     *         name="courseId",
     *         in="path",
     *         description="شناسه دوره",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="استیج‌های دوره با موفقیت برگشت داده شد",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="success",
     *                 type="boolean",
     *                 example=true
     *             ),
     *             @OA\Property(
     *                 property="stages",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Stage 1"),
     *                     @OA\Property(property="description", type="string", example="توضیحات استیج"),
     *                     @OA\Property(property="created_at", type="string", format="date-time"),
     *                     @OA\Property(property="updated_at", type="string", format="date-time")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="دوره یافت نشد",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="دوره پیدا نشد")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="خطای سرور",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="خطایی رخ داد"),
     *             @OA\Property(property="error", type="string", example="خطای دیتابیس")
     *         )
     *     ),
     *     security={{"bearerAuth":{}}}
     * )
     */
    public function getStages(Request $request)
    {

        try {
            $courseId = $request->course_id;

            $course = Course::with('stages.files')->find($courseId);

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'دوره پیدا نشد'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'stages' => $course->stages
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطایی رخ داد',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/streaming/video-time",
     *     tags={"Streaming"},
     *     summary="ذخیره زمان مشاهده ویدیو توسط کاربر",
     *     description="این متد زمان مشاهده ویدیو را برای هر فایل و مرحله ذخیره می‌کند و اگر قبلا رکوردی وجود داشت، زمان را جمع می‌کند.",
     *     operationId="streamingVideoTime",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_id","stage_id","file_id","time","last_time","token"},
     *             @OA\Property(property="course_id", type="integer", example=1),
     *             @OA\Property(property="stage_id", type="integer", example=2),
     *             @OA\Property(property="file_id", type="integer", example=3),
     *             @OA\Property(property="time", type="integer", example=120),
     *             @OA\Property(property="last_time", type="integer", example=120),
     *             @OA\Property(property="token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="ذخیره موفقیت‌آمیز یا به‌روزرسانی رکورد موجود",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="user_id", type="integer", example=1),
     *                 @OA\Property(property="course_id", type="integer", example=1),
     *                 @OA\Property(property="stage_id", type="integer", example=2),
     *                 @OA\Property(property="file_id", type="integer", example=3),
     *                 @OA\Property(property="time_user_view", type="integer", example=240),
     *                 @OA\Property(property="last_time_view", type="integer", example=120),
     *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-09-15T10:00:00Z"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time", example="2025-09-15T10:05:00Z")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="توکن معتبر نیست یا ارسال نشده",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="توکن نامعتبر است یا ارسال نشده")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="خطای سرور",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="خطای دیتابیس یا دیگر خطاها")
     *         )
     *     )
     * )
     */

    public function streamingVideoTime(Request $request)
    {
        try {
            $token = $request->bearerToken();
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'کاربر پیدا نشد'], 401);
            }

            $view = LogViewUser::where('user_id', $user->id)
                ->where('file_id', $request->file_id)
                ->where('stage_id', $request->stage_id)
                ->where('course_id', $request->course_id)
                ->first();

            if ($view) {
                // جمع کردن زمان قبلی با زمان جدید
                $view->time_user_view += $request->time;
                $view->last_time_view = $request->last_time;
                $view->save();
            } else {
                // ایجاد رکورد جدید
                $view = LogViewUser::create([
                    'user_id'        => $user->id,
                    'course_id'      => $request->course_id,
                    'stage_id'       => $request->stage_id,
                    'file_id'        => $request->file_id,
                    'time_user_view' => $request->time,
                    'last_time_view' => $request->last_time,
                ]);
            }

            return response()->json([
                'success' => true,
                'data'    => $view
            ], 200);
        } catch (JWTException $e) {
            return response()->json(['success' => false, 'message' => 'توکن نامعتبر است یا ارسال نشده'], 401);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/set-full-watch-video",
     *     summary="ثبت وضعیت مشاهده کامل ویدیو",
     *     description="این متد بعد از اینکه کاربر ویدیوی یک فایل را کامل مشاهده کرد، مقدار end_video را برابر 1 می‌کند.",
     *     tags={"Video"},
     * 
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_id","stage_id","file_id","token"},
     *             @OA\Property(property="course_id", type="integer", example=12, description="شناسه دوره"),
     *             @OA\Property(property="stage_id", type="integer", example=5, description="شناسه مرحله"),
     *             @OA\Property(property="file_id", type="integer", example=34, description="شناسه فایل ویدیویی"),
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...", description="JWT Token کاربر")
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=200,
     *         description="وضعیت مشاهده کامل ویدیو ثبت شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="وضعیت مشاهده کامل ویدیو ثبت شد"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=101),
     *                 @OA\Property(property="user_id", type="integer", example=7),
     *                 @OA\Property(property="course_id", type="integer", example=12),
     *                 @OA\Property(property="stage_id", type="integer", example=5),
     *                 @OA\Property(property="file_id", type="integer", example=34),
     *                 @OA\Property(property="end_video", type="integer", example=1),
     *                 @OA\Property(property="created_at", type="string", example="2025-09-15T12:45:00.000000Z"),
     *                 @OA\Property(property="updated_at", type="string", example="2025-09-15T12:50:00.000000Z")
     *             )
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=401,
     *         description="توکن نامعتبر است یا ارسال نشده",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="توکن نامعتبر است یا ارسال نشده")
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=404,
     *         description="ویدیو مشاهده نشده",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="ویدیو مشاهده نشده")
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=500,
     *         description="خطای سرور",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Server Error")
     *         )
     *     )
     * )
     */

    public function setFullWatchVideo(Request $request)
    {
        try {
            $token = $request->bearerToken();
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'کاربر پیدا نشد'], 401);
            }

            $view = LogViewUser::where('user_id', $user->id)
                ->where('course_id', $request->course_id)
                ->where('stage_id', $request->stage_id)
                ->where('file_id', $request->file_id)
                ->first();

            if ($view) {
                $view->end_video = 1;
                $view->save();
            } else {
                $view = LogViewUser::create([
                    'user_id'   => $user->id,
                    'course_id' => $request->course_id,
                    'stage_id'  => $request->stage_id,
                    'file_id'   => $request->file_id,
                    'time_user_view' => $request->time,
                    'last_time_view' => $request->last_time,
                    'end_video' => 1,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'وضعیت مشاهده کامل ویدیو ثبت شد',
                'data'    => $view
            ], 200);
        } catch (JWTException $e) {
            return response()->json(['success' => false, 'message' => 'توکن نامعتبر است یا ارسال نشده'], 401);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/register-course",
     *     summary="ثبت نام کاربر در دوره",
     *     description="کاربر با استفاده از توکن و شناسه دوره در جدول course_user ثبت می‌شود.",
     *     tags={"Course"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_id","token"},
     *             @OA\Property(property="course_id", type="integer", example=15, description="شناسه دوره"),
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...", description="JWT Token کاربر")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="کاربر با موفقیت در دوره ثبت‌نام شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="کاربر با موفقیت در دوره ثبت‌نام شد")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="توکن نامعتبر است یا ارسال نشده",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="توکن نامعتبر است یا ارسال نشده")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=409,
     *         description="کاربر قبلاً در این دوره ثبت‌نام کرده است",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="کاربر قبلاً در این دوره ثبت‌نام کرده است")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="خطای سرور",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Server Error")
     *         )
     *     )
     * )
     */
    public function registerCourse(Request $request)
    {
        try {
            $token = $request->bearerToken();
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر پیدا نشد'
                ], 401);
            }

            // بررسی اینکه کاربر قبلاً ثبت‌نام کرده یا نه
            $exists = DB::table('course_user')
                ->where('user_id', $user->id)
                ->where('course_id', $request->course_id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر قبلاً در این دوره ثبت‌نام کرده است'
                ], 409);
            }

            // ثبت نام کاربر در دوره
            DB::table('course_user')->insert([
                'user_id'    => $user->id,
                'course_id'  => $request->course_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'کاربر با موفقیت در دوره ثبت‌نام شد'
            ], 201);
        } catch (JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => 'توکن نامعتبر است یا ارسال نشده'
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * @OA\Post(
     *     path="/api/show-register-course",
     *     summary="نمایش اطلاعات دوره ثبت‌نام‌شده کاربر",
     *     description="با دریافت course_id و token بررسی می‌شود که آیا کاربر در این دوره ثبت‌نام کرده یا خیر. در صورت ثبت‌نام، اطلاعات دوره نمایش داده می‌شود.",
     *     tags={"Course"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_id","token"},
     *             @OA\Property(property="course_id", type="integer", example=15, description="شناسه دوره"),
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...", description="JWT Token کاربر")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="اطلاعات دوره برگردانده شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=15),
     *                 @OA\Property(property="title", type="string", example="دوره لاراول پیشرفته"),
     *                 @OA\Property(property="description", type="string", example="آموزش کامل لاراول از صفر تا صد"),
     *                 @OA\Property(property="price", type="integer", example=450000),
     *                 @OA\Property(property="created_at", type="string", example="2025-09-15T12:45:00.000000Z"),
     *                 @OA\Property(property="updated_at", type="string", example="2025-09-15T12:45:00.000000Z")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="توکن نامعتبر است یا ارسال نشده",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="توکن نامعتبر است یا ارسال نشده")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="کاربر در این دوره ثبت‌نام نکرده است",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="کاربر در این دوره ثبت‌نام نکرده است")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="خطای سرور",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Server Error")
     *         )
     *     )
     * )
     */
    public function showRegisterCourse(Request $request)
    {
        try {
            // گرفتن کاربر از روی توکن
            $token = $request->bearerToken();
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر پیدا نشد'
                ], 401);
            }

            // بررسی اینکه کاربر در این دوره ثبت نام کرده یا نه
            $exists = DB::table('course_user')
                ->where('user_id', $user->id)
                ->where('course_id', $request->course_id)
                ->exists();

            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر در این دوره ثبت‌نام نکرده است'
                ], 404);
            }

            // گرفتن اطلاعات دوره
            $course = Course::find($request->course_id);

            return response()->json([
                'success' => true,
                'data'    => $course
            ], 200);
        } catch (JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => 'توکن نامعتبر است یا ارسال نشده'
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * @OA\Get(
     *     path="/api/user/logs",
     *     summary="دریافت لاگ‌های مشاهده کاربر برای یک دوره خاص",
     *     description="با ارسال course_id و token لاگ‌های مشاهده کاربر برای یک دوره خاص برگردانده می‌شود",
     *     tags={"User Logs"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_id","token"},
     *             @OA\Property(property="course_id", type="integer", example=1, description="شناسه دوره"),
     *             @OA\Property(property="token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOi...", description="توکن JWT کاربر")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="لیست لاگ‌های مشاهده کاربر",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=10),
     *                     @OA\Property(property="user_id", type="integer", example=5),
     *                     @OA\Property(property="course_id", type="integer", example=1),
     *                     @OA\Property(property="stage_id", type="integer", example=2),
     *                     @OA\Property(property="file_id", type="integer", example=7),
     *                     @OA\Property(property="end_video", type="boolean", example=true),
     *                     @OA\Property(property="created_at", type="string", format="date-time", example="2025-09-15 10:30:00"),
     *                     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-09-15 11:00:00"),
     *                     @OA\Property(
     *                         property="file",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=7),
     *                         @OA\Property(property="name", type="string", example="Video 1")
     *                     ),
     *                     @OA\Property(
     *                         property="stage",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=2),
     *                         @OA\Property(property="title", type="string", example="Stage 1")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="توکن نامعتبر است یا کاربر پیدا نشد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="توکن نامعتبر است یا ارسال نشده")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="هیچ لاگی برای این دوره ثبت نشده است",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="هیچ لاگی برای این دوره ثبت نشده است")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="خطای سرور",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Server error message")
     *         )
     *     )
     * )
     */

    public function getlogsUser(Request $request)
    {
        try {
            // گرفتن کاربر از روی توکن
            $token = $request->bearerToken();
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر پیدا نشد'
                ], 401);
            }

            // گرفتن لاگ‌های کاربر برای یک دوره خاص
            $logs = LogViewUser::where('user_id', $user->id)
                ->where('course_id', $request->course_id)
                ->orderBy('stage_id')
                ->get();

            if ($logs->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'هیچ لاگی برای این دوره ثبت نشده است'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $logs
            ], 200);
        } catch (JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => 'توکن نامعتبر است یا ارسال نشده'
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getlogsCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        try {
            $course = Course::with(['stages.logs'])
                ->find($request->course_id);

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'دوره پیدا نشد'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $course
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
