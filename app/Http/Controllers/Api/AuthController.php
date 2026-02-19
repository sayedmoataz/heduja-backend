<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CheckOtpRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UpdateProfileImageRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    public function __construct(protected OtpService $otpService) {}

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

    public function sendOtpForEmail(string $email)
    {
        $otp = $this->otpService->generateOtp($email);
        $this->otpService->sendOtp($email, $otp);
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

    #[OA\Post(
        path: '/verify-email',
        summary: 'Verify email using OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                    new OA\Property(property: 'otp', type: 'string', example: '123456'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Email verified successfully'),
            new OA\Response(response: 400, description: 'Invalid OTP'),
        ]
    )]
    public function verifyEmail(VerifyEmailRequest $request)
    {
        if ($this->otpService->verifyOtp($request->email, $request->otp)) {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                // $user->email_verified_at = now(); // If we were tracking verification
                // $user->save();
                $this->otpService->deleteOtp($request->email, $request->otp);

                return $this->sendResponse([], 'Email verified successfully');
            }
        }

        return $this->sendError('Invalid or expired OTP');
    }

    #[OA\Post(
        path: '/check-otp',
        summary: 'Check if OTP is valid',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                    new OA\Property(property: 'otp', type: 'string', example: '123456'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OTP is valid'),
            new OA\Response(response: 400, description: 'Invalid OTP'),
        ]
    )]
    public function checkOtp(CheckOtpRequest $request)
    {
        if ($this->otpService->verifyOtp($request->email, $request->otp)) {
            return $this->sendResponse([], 'OTP is valid');
        }

        return $this->sendError('Invalid or expired OTP');
    }

    #[OA\Post(
        path: '/forgot-password',
        summary: 'Send OTP for password reset',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OTP sent successfully'),
        ]
    )]
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $code = $this->otpService->generateOtp($request->email);
        $this->otpService->sendOtp($request->email, $code);

        return $this->sendResponse([], 'OTP sent successfully');
    }

    #[OA\Post(
        path: '/reset-password',
        summary: 'Reset password using OTP',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'otp', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sayed@heduja.com'),
                    new OA\Property(property: 'otp', type: 'string', example: '123456'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'newpass123'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'newpass123'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password reset successfully'),
            new OA\Response(response: 400, description: 'Invalid OTP'),
        ]
    )]
    public function resetPassword(ResetPasswordRequest $request)
    {
        if ($this->otpService->verifyOtp($request->email, $request->otp)) {
            $user = User::where('email', $request->email)->first();
            $user->password = Hash::make($request->password);
            $user->save();
            $this->otpService->deleteOtp($request->email, $request->otp);

            return $this->sendResponse([], 'Password reset successfully');
        }

        return $this->sendError('Invalid or expired OTP');
    }
}
