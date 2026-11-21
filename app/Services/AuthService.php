<?php

namespace App\Services;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function register(RegisterRequest $request)

    {

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'type' => 'customer'
        ]);
        Customer::create([
            'user_id'=>$user->id,
            'gender'=>$request->gender,
            'birth_date'=>$request->birth_date

        ]);
        $token = $user->createToken('token')->plainTextToken;
        return [
            "user" => $user,
            'token' => $token
        ];
    }



    public function login(LoginRequest $request)
    {

        $user = User::query()->where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                "message" => "invalid credentials",

            ]);
        }
        $token = $user->createToken('token')->plainTextToken;

        return [
            "user" => $user,
            'token' => $token
        ];
    }

    public function logout()
    {
        auth()->user()->currentAccessToken()->delete();
    }
   public function myprofile()
    {
        return auth()->user();
    }

}
