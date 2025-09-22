<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function index($test_id)
    {
        $questions = Question::where('test_id', $test_id)->get();

        return response()->json([
            'success' => true,
            'data' => $questions
        ]);
    }

    // ساخت سوال جدید
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'test_id'     => 'required|exists:tests,id',
                'subject'     => 'required|string',
                'answers'     => 'required|array|min:2',   // مثلا حداقل دو گزینه
                'true_answer' => ['required', 'string'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors()
            ], 422);
        }
        try {
            $question = Question::create($validated);

            return response()->json([
                'success' => true,
                'data' => $question
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // نمایش یک سوال خاص
    public function show($id)
    {
        try {
            $question = Question::find($id);

            if (!$question) {
                return response()->json([
                    'success' => false,
                    'message' => 'سوال پیدا نشد'
                ], 404);
            }
            return response()->json([
                'success' => true,
                'data' => $question
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    // ویرایش سوال
    public function update(Request $request, $id)
    {
        try {
            $question = Question::find($id);

            if (!$question) {
                return response()->json([
                    'success' => false,
                    'message' => 'سوال پیدا نشد'
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }


        try {
            $validated = $request->validate([
                'subject'     => 'sometimes|string',
                'answers'     => 'sometimes|array|min:2',
                'true_answer' => 'sometimes|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors()
            ], 422);
        }


        try {
            $question->update($validated);

            return response()->json([
                'success' => true,
                'data' => $question
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // حذف سوال
    public function destroy($id)
    {
        try {
            $question = Question::find($id);

            if (!$question) {
                return response()->json([
                    'success' => false,
                    'message' => 'سوال پیدا نشد'
                ], 404);
            }

            $question->delete();

            return response()->json([
                'success' => true,
                'message' => 'سوال با موفقیت حذف شد'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
