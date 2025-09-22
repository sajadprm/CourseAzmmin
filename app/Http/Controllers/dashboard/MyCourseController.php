<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;


class MyCourseController extends Controller
{
    public function myCourses(Request $request)
    {
        $token = $request->bearerToken();
        $user = JWTAuth::setToken($token)->authenticate();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'کاربر وارد نشده است یا توکن معتبر نیست'
            ], 401);
        }

        // رابطه‌ی courses باید در مدل User تعریف شده باشه
        $courses = $user->courses()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }
}
