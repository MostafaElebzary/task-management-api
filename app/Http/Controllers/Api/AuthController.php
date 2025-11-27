<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return msgdata(false, 'Register Failed',
                $validator->errors()
            , Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = $this->authService->register($request->all());
        $token = $this->authService->createToken($user);


        return msgdata(true, 'User registered successfully', [
            'user' => new UserResource($user),
            'token' => $token,
        ], Response::HTTP_CREATED);

    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return msgdata(false, 'login Failed',
                $validator->errors()
                , Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $user = $this->authService->login($request->only('email', 'password'));
            $token = $this->authService->createToken($user);


            return msgdata(true, 'Login successful', [
                'user' => new UserResource($user),
                'token' => $token,
            ], Response::HTTP_OK);


        } catch (\Exception $e) {
            return msg(false, $e->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return msg(true, 'Logged out successfully',   Response::HTTP_OK);
    }

    public function user(Request $request): JsonResponse
    {
        return msgdata(true, 'User data retrieved successful', [
             new UserResource($request->user()),
        ], Response::HTTP_OK);
    }
}
