<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}
    public function register(RegisterRequest $request)
    {

        $data = $this->authService->register($request);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $data['user'],
            'token' => $data['token']
        ], 201);
    }



    public function login(LoginRequest $request)
    {
        $data = $this->authService->login($request);

        return response()->json([
            'message' => ' login successfully',
            'user' => $data['user'],
            'token' => $data['token']
        ], 201);
    }



    public function logout()
    {
        $this->authService->logout();
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }


    public function myprofile()
    {
        $user = $this->authService->myprofile();
        return response()->json([
            'message' => 'User profile retrieved successfully',
            'user' => $user
        ]);
    }
}
