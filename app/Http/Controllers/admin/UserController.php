<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\LogViewUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserController extends Controller
{
    public function all(Request $request)
    {

        try {
            $query = $request->input('query');

            $users = User::when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('family', 'like', "%{$query}%")
                    ->orWhere('mobile', 'like', "%{$query}%");
            })->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $users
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

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'family'   => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mobile'   => 'required|integer',
            'national_code' => 'required|integer',
            'place_of_service' => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        try {
            $validated['password'] = Hash::make($validated['password']);

            if ($request->hasFile('thumbnail')) {
                $folderName = Str::slug($request->name, '_');
                $fileName = time() . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $request->file('thumbnail')->move(public_path("thumbnails/{$folderName}"), $fileName);
                $validated['thumbnail'] = "thumbnails/{$folderName}/{$fileName}";
            } else {
                $validated['thumbnail'] = null;
            }

            $user = User::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'کاربر با موفقیت ایجاد شد',
                'data'    => $user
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
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'کاربر پیدا نشد'
            ], 404);
        }

        $validated = $request->validate([
            'name'     => 'sometimes|required|string|max:255',
            'family'   => 'sometimes|required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mobile'   => 'sometimes|required|integer',
            'national_code' => 'sometimes|required|integer',
            'place_of_service' => 'sometimes|required|string',
            'email'    => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        try {
            if (isset($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            }

            if ($request->hasFile('thumbnail')) {
                $folderName = Str::slug($request->name ?? $user->name, '_');
                $fileName = time() . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $request->file('thumbnail')->move(public_path("thumbnails/{$folderName}"), $fileName);
                $validated['thumbnail'] = "thumbnails/{$folderName}/{$fileName}";
            }

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'کاربر با موفقیت بروزرسانی شد',
                'data'    => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function destroy(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'کاربر پیدا نشد'
            ], 404);
        }

        try {
            // حذف فایل thumbnail اگر وجود دارد
            if ($user->thumbnail && file_exists(public_path($user->thumbnail))) {
                unlink(public_path($user->thumbnail));
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'کاربر با موفقیت حذف شد'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function getLogViewUser(Request $request)
    {

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        try {
            $logs = LogViewUser::with(['course', 'stage', 'file'])
                ->where('user_id', $request->user_id)
                ->orderBy('stage_id')
                ->get()
                ->map(function ($log) {
                    return [
                        'user_id'     => $log->user_id,
                        'course'      => $log->course,
                        'stage'       => $log->stage,
                        'file'        => $log->file,
                        'viewed_time' => $log->time_user_view,
                        'last_time' => $log->last_time_view,
                        'end_video' => $log->end_video,
                        'created_at'  => $log->created_at->format('Y-m-d H:i:s'),
                    ];
                });

            if ($logs->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'هیچ لاگی برای این کاربر ثبت نشده است'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $logs
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function getUser(Request $request)
    {
        try {
            $user = User::find($request->user_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر پیدا نشد'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $user
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
