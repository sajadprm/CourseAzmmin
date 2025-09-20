<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class CourseController extends Controller
{
    public function all()
    {
        try {
            $courses = Course::paginate(10);

            return response()->json([
                'success' => true,
                'data'    => $courses
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',

            ],
            'description' => [
                'nullable',
                'string',
            ],
            'prof_name' => [
                'required',
                'string',
                'max:255',
            ],
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:20480',
            'duration' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
        ]);




        try {
            if ($request->hasFile('thumbnail')) {
                // پاکسازی نام دوره برای استفاده در مسیر (بدون فاصله و کاراکترهای غیرمجاز)
                $folderName = Str::slug($request->name, '_');

                // ذخیره در public/thumbnails/{course_name}/
                $fileName = time() . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $request->file('thumbnail')->move(public_path("thumbnails/{$folderName}"), $fileName);

                // مسیر نسبی که در دیتابیس ذخیره میشه
                $path = "core/public/thumbnails/{$folderName}/{$fileName}";
            } else {
                $path = null;
            }

            $course = Course::create([
                'name'       => $request->name,
                'description' => $request->description,
                'thumbnail' => $path,
                'duration' => $request->duration,
                'prof_name' => $request->prof_name,
                'price'       => $request->price,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'دوره با موفقیت ایجاد شد',
                'data'    => $course
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',

            ],
            'description' => [
                'nullable',
                'string',
            ],
            'prof_name' => [
                'required',
                'string',
                'max:255',
            ],
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:20480',
            'duration' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
        ]);

        try {
            $course = Course::find($id);

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'دوره پیدا نشد'
                ], 404);
            }

            if ($request->hasFile('thumbnail')) {
                $folderName = Str::slug($request->name ?? $course->name, '_');
                $fileName = time() . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $request->file('thumbnail')->move(public_path("thumbnails/{$folderName}"), $fileName);
                $validated['thumbnail'] = "core/public/thumbnails/{$folderName}/{$fileName}";
            }


            $course->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'دوره با موفقیت بروزرسانی شد',
                'data'    => $course
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function destroy($id)
    {
        try {
            $course = Course::find($id);

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'دوره پیدا نشد'
                ], 404);
            }

            $course->delete();

            return response()->json([
                'success' => true,
                'message' => 'دوره با موفقیت حذف شد'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
