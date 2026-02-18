<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateProfileImageRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: '/register',
        summary: 'Register a new user',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['name', 'email', 'password'],
                    properties: [
                        new OA\Property(property: 'name', type: 'string', example: 'Sayed Moataz'),
                        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                        new OA\Property(property: 'password', type: 'string', format: 'password', example: '12345678'),
                        new OA\Property(property: 'image', type: 'string', format: 'binary', description: 'Profile Image'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'User registered successfully'),
            new OA\Response(response: 422, description: 'Invalid data'),
        ]
    )]
    public function register(RegisterRequest $request)
    {
        $imagePath = 'uploads/profiles/default.png';
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/profiles'), $imageName);
            $imagePath = 'uploads/profiles/'.$imageName;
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
            'token' => $token,
        ], 'تم تسجيل الحساب بنجاح', 201);
    }

    #[OA\Post(
        path: '/login',
        summary: 'Login user',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: '12345678'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login successful'),
        ]
    )]
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return $this->sendError('بيانات الدخول غير صحيحة', [], 401);
        }

        $token = $user->createToken('heduja_token')->plainTextToken;

        return $this->sendResponse(new UserResource($user), 'تم تسجيل الدخول بنجاح');
    }

    #[OA\Post(
        path: '/logout',
        summary: 'Logout user',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Logout successful'),
        ]
    )]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sendResponse([], 'تم تسجيل الخروج بنجاح');
    }

    #[OA\Get(
        path: '/profile',
        summary: 'Get authenticated user profile',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profile retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/UserResource')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function profile(Request $request)
    {
        return $this->sendResponse(new UserResource($request->user()), 'Profile retrieved successfully');
    }

    #[OA\Post(
        path: '/update-image',
        summary: 'Update user profile image',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['image'],
                    properties: [
                        new OA\Property(property: 'image', type: 'string', format: 'binary', description: 'New Profile Image'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Image updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function updateProfileImage(UpdateProfileImageRequest $request)
    {
        $user = $request->user();

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/profiles'), $imageName);

            $user->image = 'uploads/profiles/'.$imageName;
            $user->save();

            return $this->sendResponse(new UserResource($user), 'تم تحديث الصورة بنجاح');
        }

        return $this->sendError('لم يتم اختيار صورة');
    }

    #[OA\Post(
        path: '/update-profile',
        summary: 'Update user profile data',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: 'name', type: 'string', example: 'Sayed Moataz'),
                        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                        new OA\Property(property: 'password', type: 'string', format: 'password', example: 'newpassword123'),
                        new OA\Property(property: 'image', type: 'string', format: 'binary', description: 'Optional Profile Image'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Profile updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/profiles'), $imageName);
            $user->image = 'uploads/profiles/'.$imageName;
        }

        $user->save();

        return $this->sendResponse(new UserResource($user), 'Profile updated successfully');
    }
}
