<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{
    public function updateEmail(Request $request)
    {
        $user = $request->user(); // یا auth()->user()

        if (!$user) {
            return response()->json(['error' => 'کاربری لاگین نکرده است'], 401);
        }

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
