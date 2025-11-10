<?php

namespace App\Http\Controllers;

use App\Http\Resources\RegisterResource;
use App\Http\Resources\LoginResource;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    public function signup(RegisterRequest $request)
    {
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_CLIENT,
        ]);


        $token = $user->createToken('api-token')->plainTextToken;

        return new RegisterResource($user);
    }


    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Incorrect data'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return new LoginResource($user, $token);
    }


    public function logout()
    {
        auth()->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Вы успешно вышли.'], 200);
    }

}
