<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Question;
use App\Models\QuestionUser;
use App\Models\Test;
use App\Models\TestUser;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;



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


    public function storeAnswers(Request $request)
    {
        $token = $request->bearerToken();
        $user = JWTAuth::setToken($token)->authenticate();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'کاربر وارد نشده است'
            ], 401);
        }

        $validated = $request->validate([
            'test_id' => 'required|exists:tests,id',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.answer'      => 'required|string'
        ]);

        try {
            $responses = [];
            $correctCount = 0;

            // تعداد کل سوالات آزمون
            $totalQuestions = Question::where('test_id', $validated['test_id'])->count();
            $scorePerQuestion = $totalQuestions > 0 ? 100 / $totalQuestions : 0;

            foreach ($validated['answers'] as $answer) {
                $question = Question::find($answer['question_id']);
                $isCorrect = $question && $question->true_answer === $answer['answer'];

                if ($isCorrect) {
                    $correctCount++;
                }

                QuestionUser::updateOrCreate(
                    [
                        'user_id'     => $user->id,
                        'test_id'     => $validated['test_id'],
                        'question_id' => $answer['question_id'],
                    ],
                    [
                        'answer'             => $answer['answer'],
                        'is_correct_answer'  => $isCorrect,
                    ]
                );

                $responses[] = [
                    'question_id'       => $answer['question_id'],
                    'user_answer'       => $answer['answer'],
                    'true_answer'       => $question ? $question->true_answer : null,
                    'is_correct_answer' => $isCorrect,
                ];
            }

            // محاسبه نمره نهایی
            $finalScore = round($correctCount * $scorePerQuestion);

            // ذخیره یا آپدیت در جدول test_users
            TestUser::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'test_id' => $validated['test_id'],
                ],
                [
                    'score' => $finalScore,
                ]
            );

            return response()->json([
                'success'     => true,
                'message'     => 'پاسخ‌ها و نمره با موفقیت ذخیره شدند',
                'score'       => $finalScore,
                'results'     => $responses
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function checkParticipation(Request $request)
    {
        $token = $request->bearerToken();
        $user = JWTAuth::setToken($token)->authenticate();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'کاربر وارد نشده است'
            ], 401);
        }

        $validated = $request->validate([
            'test_id' => 'required|exists:tests,id',
        ]);

        try {
            // بررسی وجود رکورد
            $answers = QuestionUser::where('user_id', $user->id)
                ->where('test_id', $validated['test_id'])
                ->get();

            if ($answers->isEmpty()) {
                return response()->json([
                    'success'          => true,
                    'test_id'          => $validated['test_id'],
                    'has_participated' => false,
                    'answers'          => []
                ]);
            }

            // آماده‌سازی خروجی
            $results = $answers->map(function ($answer) {
                $question = Question::find($answer->question_id);

                return [
                    'question_id'       => $answer->question_id,
                    'user_answer'       => $answer->answer,
                    'true_answer'       => $question ? $question->true_answer : null,

                ];
            });

            return response()->json([
                'success'          => true,
                'test_id'          => $validated['test_id'],
                'has_participated' => true,
                'answers'          => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
