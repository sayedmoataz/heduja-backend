<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = 'uploads/profiles/default.png';
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/profiles'), $imageName);
            $imagePath = 'uploads/profiles/' . $imageName;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
        ]);

        $token = $user->createToken('heduja_token')->plainTextToken;

        $user->refresh();

        return $this->sendResponse([
            'user' => new UserResource($user),
            'token' => $token
        ], 'تم تسجيل الحساب بنجاح', 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->sendError('بيانات الدخول غير صحيحة', [], 401);
        }

        $token = $user->createToken('heduja_token')->plainTextToken;

        return $this->sendResponse(new UserResource($user), 'تم تسجيل الدخول بنجاح');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sendResponse([], 'تم تسجيل الخروج بنجاح');
    }

    public function profile(Request $request)
    {
        return $this->sendResponse(new UserResource($request->user()), 'Profile retrieved successfully');
    }

    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = $request->user();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/profiles'), $imageName);

            $user->image = 'uploads/profiles/' . $imageName;
            $user->save();

            return $this->sendResponse(new UserResource($user), 'تم تحديث الصورة بنجاح');
        }

        return $this->sendError('لم يتم اختيار صورة');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->has('name'))
            $user->name = $request->name;
        if ($request->has('email'))
            $user->email = $request->email;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/profiles'), $imageName);
            $user->image = 'uploads/profiles/' . $imageName;
        }

        $user->save();

        return $this->sendResponse(new UserResource($user), 'Profile updated successfully');
    }
}
