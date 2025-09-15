<?php

namespace App\Http\Controllers\course;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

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
        $courses = Course::orderByDesc('created_at')->paginate(10);

        if ($courses->isEmpty()) {
            return response()->json(['error' => "دوره‌ای یافت نشد"], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $courses
        ], 200);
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
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json(['error' => "دوره با شناسه {$courseId} یافت نشد"], 404);
        }

        return response()->json(['success' => $course], 200);
    }
}
