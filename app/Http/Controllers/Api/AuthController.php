<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EntryAndExitLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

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

        EntryAndExitLog::create([
            'user_id'   => auth()->id(),
            'ip_address' =>  $request->ip(),
            'login' => now(),
        ]);


        return $this->respondWithToken($token);
    }
    /**
     * @OA\Get(
     *     path="/api/me",
     *     summary="اطلاعات کاربر لاگین کرده",
     *     tags={"Auth"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="اطلاعات کاربر",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string")
     *         )
     *     )
     * )
     */

    public function me()
    {
        return response()->json(auth()->user());
    }
    /**
     * @OA\Post(
     *     path="/api/refresh",
     *     summary="تازه کردن توکن JWT",
     *     tags={"Auth"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="پاسخ توکن تازه",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="access_token", type="string"),
     *             @OA\Property(property="token_type", type="string"),
     *             @OA\Property(property="expires_in", type="integer")
     *         )
     *     )
     * )
     */    public function refresh()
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


    /**
     * @OA\Post(
     *     path="/api/token/validate",
     *     summary="بررسی معتبر بودن توکن JWT",
     *     description="توکن JWT ارسال شده از فرانت را بررسی می‌کند و وضعیت اعتبار آن را برمی‌گرداند",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"token"},
     *             @OA\Property(property="token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="توکن معتبر است",
     *         @OA\JsonContent(
     *             @OA\Property(property="valid", type="boolean", example=true),
     *             @OA\Property(property="user", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Sajjad Khosravi"),
     *                 @OA\Property(property="email", type="string", example="sajjad@example.com")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="توکن نامعتبر یا منقضی شده است",
     *         @OA\JsonContent(
     *             @OA\Property(property="valid", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="توکن منقضی شده است")
     *         )
     *     )
     * )
     */

    public function tokenIsValid(Request $request)
    {
        // گرفتن توکن از Header Authorization
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'valid' => false,
                'message' => 'توکن ارسال نشده است'
            ], 401);
        }

        try {
            // بررسی اعتبار توکن و گرفتن کاربر
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->json([
                    'valid' => false,
                    'message' => 'کاربر پیدا نشد'
                ], 401);
            }

            // اگر توکن معتبر بود، اطلاعات کاربر هم برگردانده می‌شود
            return response()->json([
                'valid' => true,
                'user' => $user
            ], 200);
        } catch (TokenExpiredException $e) {
            return response()->json(['valid' => false, 'message' => 'توکن منقضی شده است'], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['valid' => false, 'message' => 'توکن نامعتبر است'], 401);
        } catch (JWTException $e) {
            return response()->json(['valid' => false, 'message' => 'خطا در پردازش توکن'], 401);
        }
    }
}
