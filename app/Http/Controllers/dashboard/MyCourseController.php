<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyCourseController extends Controller
{
    public function myCourses(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['error' => 'کاربر وارد نشده است'], 401);
        }

        $courses = $user->courses()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }
}
