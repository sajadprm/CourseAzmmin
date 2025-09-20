<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\LogViewUser;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;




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
            'file'            => 'nullable|file|mimes:mp4,avi,mkv,pdf,doc,docx,png,jpg,jpeg|max:204800',
        ]);

        try {
            $stageData = $validated;
            unset($stageData['file']); // فایل جداست، Stage خودش ندارد

            $stage = Stage::create($stageData);

            if ($request->hasFile('file') && $request->file('file')->isValid()) {
                $file = $request->file('file');
                Log::info($request->file);

                // اطلاعات فایل قبل از move
                $originalName = $file->getClientOriginalName();
                $mimeType     = $file->getClientMimeType();
                $size         = $file->getSize();

                $folder = public_path('uploads/stages/' . $stage->id);
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }

                $filename = time() . '_' . $originalName;
                $file->move($folder, $filename);

                $stage->files()->create([
                    'name' => $originalName,
                    'data' => 'core/public/uploads/stages/' . $stage->id . '/' . $filename, // مسیر نسبی
                    'time' => $request->time ?? null,
                    'type' => $mimeType,
                    'size' => $size,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'مرحله با موفقیت ایجاد شد',
                'data'    => $stage->load('files')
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
        $validated = $request->validate([
            'course_id'       => 'required|exists:courses,id',
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'number_of_steps' => 'required|integer|min:1',
            'start_view_date' => 'required|date',
            'end_view_date'   => 'required|date|after_or_equal:start_view_date',
            'status'          => 'required|integer',
            'file'            => 'nullable|file|mimes:mp4,avi,mkv,pdf,doc,docx,png,jpg,jpeg|max:204800',
        ]);

        try {
            $stage = Stage::findOrFail($id);

            $stageData = $validated;
            unset($stageData['file']);

            $stage->update($stageData);

            if ($request->hasFile('file') && $request->file('file')->isValid()) {

                $file = $request->file('file');

                $originalName = $file->getClientOriginalName();
                $mimeType     = $file->getClientMimeType();
                $size         = $file->getSize();

                $folder = public_path('uploads/stages/' . $stage->id);
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }

                $filename = time() . '_' . $originalName;
                $file->move($folder, $filename);

                // حذف فایل قبلی در صورت وجود
                $oldFile = $stage->files()->first();
                if ($oldFile) {
                    if (file_exists(public_path($oldFile->data))) {
                        unlink(public_path($oldFile->data));
                    }
                    $oldFile->delete();
                }

                $stage->files()->create([
                    'name' => $originalName,
                    'data' => 'core/public/uploads/stages/' . $stage->id . '/' . $filename,
                    'time' => $request->time ?? null,
                    'type' => $mimeType,
                    'size' => $size,
                ]);
                LogViewUser::where('course_id', $validated['course_id'])
                    ->where('stage_id', $stage->id)
                    ->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'مرحله با موفقیت بروزرسانی شد',
                'data'    => $stage->load('files')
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
