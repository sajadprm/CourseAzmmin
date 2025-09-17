<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;


class UserController extends Controller
{
    public function updateEmail(Request $request)
    {
        $token = $request->bearerToken();
        $user = JWTAuth::setToken($token)->authenticate();


        if (!$user) {
            return response()->json(['error' => 'کاربری لاگین نکرده است'], 401);
        }
        Log::info($request->email);

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->email = $request->email;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'ایمیل با موفقیت بروزرسانی شد',
            'user' => $user
        ]);
    }
    public function profile(Request $request)
    {
        $user = $request->user(); // یا auth()->user()

        if (!$user) {
            return response()->json(['error' => 'کاربری لاگین نکرده است'], 401);
        }

        return response()->json([
            'name' => $user->name,
            'family' => $user->family ?? null,
            'thumbnail' => $user->thumbnail ?? null
        ]);
    }
}
