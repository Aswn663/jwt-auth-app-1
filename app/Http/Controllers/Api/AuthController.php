<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\helpers\ApiResponse;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = JWTAuth::fromUser($user);

        return ApiResponse::created([
            'user'  => $user,
            'token' => $token
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (! $token = JWTAuth::attempt($credentials)) {
            return ApiResponse::unauthorized('Invalid credentials');
        }

        return ApiResponse::ok([
            'token' => $token
        ]);
    }

    public function profile()
    {
        $user = auth()->user();

        if (! $user) {
            return ApiResponse::unauthorized('Not authenticated');
        }

        return ApiResponse::ok($user);
    }

    public function logout()
    {
        auth()->logout();

        return ApiResponse::ok(['message' => 'Successfully logged out']);
    }
}
