<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * @OA\Info(title="CourseAzmmin API", version="1.0")
     */



    /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Login with mobile and password",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"mobile","password"},
     *             @OA\Property(property="mobile", type="string", example="09123456789"),
     *             @OA\Property(property="password", type="string", example="12345678")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful login",
     *         @OA\JsonContent(
     *             @OA\Property(property="access_token", type="string"),
     *             @OA\Property(property="token_type", type="string"),
     *             @OA\Property(property="expires_in", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function login(Request $request)
    {
        $request->validate([
            'mobile'   => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('mobile', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'دسترسی غیر مجاز'], 401);
        }

        return $this->respondWithToken($token);
    }

    // اطلاعات کاربر لاگین کرده
    public function me()
    {
        return response()->json(auth()->user());
    }

    // Logout
    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'کاربر با موفقیت خارج شد']);
    }

    // Refresh توکن
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    // پاسخ توکن
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth()->factory()->getTTL() * 60
        ]);
    }
}
