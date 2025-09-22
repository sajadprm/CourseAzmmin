<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;


class TestController extends Controller
{
    public function all()
    {
        try {
            $tests = Test::with('course')->paginate(10);

            return response()->json([
                'success' => true,
                'data'    => $tests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_id'   => "required|exists:courses,id|unique:tests,course_id,{$request->course_id}",
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_date'  => 'required|date',
                'end_date'    => 'required|date|after_or_equal:start_date',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors()
            ], 422);
        }

        try {
            $test = Test::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'آزمون با موفقیت ایجاد شد',
                'data'    => $test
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
        try {
            $validated = $request->validate([
                'course_id'   => "required|exists:courses,id|unique:tests,course_id,{$id}",
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_date'  => 'required|date',
                'end_date'    => 'required|date|after_or_equal:start_date',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors()
            ], 422);
        }

        try {
            $test = Test::findOrFail($id);
            $test->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'آزمون با موفقیت بروزرسانی شد',
                'data'    => $test
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function destroy(Request $request, $id)
    {
        try {
            $test = Test::findOrFail($id);
            $test->delete();

            return response()->json([
                'success' => true,
                'message' => 'آزمون با موفقیت حذف شد'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getTest(Request $request, $id)
    {

        try {
            $test = Test::with('course')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data'    => $test
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getTestAndQuestion(Request $request)
    {

      

        try {

            $course = Course::with(['test.questions'])
                ->find($request->course_id);

            if (!$course) {
                return response()->json([
                    'success' => false,
                    'message' => 'Course not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $course
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
