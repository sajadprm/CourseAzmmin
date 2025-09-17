<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Stage;
use Illuminate\Http\Request;

class StageController extends Controller
{



    /**
     * @OA\Get(
     *     path="/api/stages",
     *     summary="لیست همه Stage ها",
     *     description="دریافت همه Stage ها گروه‌بندی شده بر اساس course",
     *     tags={"Stage"},
     *     @OA\Response(
     *         response=200,
     *         description="لیست Stage ها با موفقیت دریافت شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="course_id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Laravel Basics"),
     *                     @OA\Property(property="stages", type="array",
     *                         @OA\Items(
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="title", type="string", example="Introduction"),
     *                             @OA\Property(property="description", type="string", example="شروع کار با لاراول"),
     *                             @OA\Property(property="number_of_steps", type="integer", example=5),
     *                             @OA\Property(property="status", type="string", example="active")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function all()
    {
        try {
            $stages = Stage::with('course')
                ->get()
                ->groupBy('course_id');

            return response()->json([
                'success' => true,
                'data' => $stages
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * @OA\Post(
     *     path="/api/stages",
     *     summary="ایجاد یک Stage جدید",
     *     description="یک Stage جدید برای یک دوره مشخص ایجاد می‌کند",
     *     tags={"Stage"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_id","title","number_of_steps"},
     *             @OA\Property(property="course_id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Introduction"),
     *             @OA\Property(property="description", type="string", example="شرح مرحله"),
     *             @OA\Property(property="number_of_steps", type="integer", example=5),
     *             @OA\Property(property="start_view_date", type="string", format="date", example="2025-09-17"),
     *             @OA\Property(property="end_view_date", type="string", format="date", example="2025-10-17")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="مرحله با موفقیت ایجاد شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="مرحله با موفقیت ایجاد شد"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id'       => 'required|exists:courses,id',
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'number_of_steps' => 'required|integer|min:1',
            'start_view_date' => 'nullable|date',
            'end_view_date'   => 'nullable|date|after_or_equal:start_view_date',
        ]);
        try {
            $stage = Stage::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'مرحله با موفقیت ایجاد شد',
                'data'    => $stage
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * @OA\Post(
     *     path="/api/stages/{id}",
     *     summary="بروزرسانی یک Stage",
     *     description="اطلاعات یک Stage مشخص را بروزرسانی می‌کند",
     *     tags={"Stage"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="شناسه Stage",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="course_id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Introduction"),
     *             @OA\Property(property="description", type="string", example="شرح مرحله"),
     *             @OA\Property(property="number_of_steps", type="integer", example=5),
     *             @OA\Property(property="start_view_date", type="string", format="date", example="2025-09-17"),
     *             @OA\Property(property="end_view_date", type="string", format="date", example="2025-10-17"),
     *             @OA\Property(property="status", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Stage با موفقیت بروزرسانی شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="دوره با موفقیت بروزرسانی شد"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */

    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id'       => 'required|exists:courses,id',
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'number_of_steps' => 'required|integer|min:1',
            'start_view_date' => 'required|date',
            'end_view_date'   => 'required|date|after_or_equal:start_view_date',
            'status' => 'required|integer'
        ]);
        try {
            $stage = Stage::find($id);

            if (!$stage) {
                return response()->json([
                    'success' => false,
                    'message' => 'مرحله پیدا نشد'
                ], 404);
            }

            $stage->update([
                'course_id'   => $request->course_id ?? $stage->course_id,
                'title'        => $request->title ?? $stage->title,
                'description' => $request->description ?? $stage->description,
                'number_of_steps'   => $request->number_of_steps ?? $stage->number_of_steps,
                'start_view_date'    => $request->start_view_date ?? $stage->start_view_date,
                'end_view_date'   => $request->end_view_date ?? $stage->end_view_date,
                'status'       => $request->status ?? $stage->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'دوره با موفقیت بروزرسانی شد',
                'data'    => $stage
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/stages/{id}",
     *     summary="حذف یک Stage",
     *     description="یک Stage مشخص را حذف می‌کند",
     *     tags={"Stage"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="شناسه Stage",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Stage با موفقیت حذف شد",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="مرحله با موفقیت حذف شد")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        try {
            $stage = Stage::find($id);

            if (!$stage) {
                return response()->json([
                    'success' => false,
                    'message' => 'مرحله پیدا نشد'
                ], 404);
            }

            $stage->delete();

            return response()->json([
                'success' => true,
                'message' => 'مرحله با موفقیت حذف شد'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
