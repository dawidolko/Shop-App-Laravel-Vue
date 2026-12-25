<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Accounts: registration, signing in and out with an API token of 30 days, and
 * the name and password of the user. A new password needs the current one and
 * ends every other session.
 */
class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        return $this->signedIn(User::create($request->validated()));
    }

    public function login(LoginRequest $request)
    {
        $fields = $request->validated();
        $user = User::where('email', $fields['email'])->first();

        if (! $user || ! Hash::check($fields['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'The provided credentials are incorrect.']);
        }

        return $this->signedIn($user);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ['message' => 'You are logged out.'];
    }

    public function updateUser(UpdateUserRequest $request)
    {
        $fields = $request->validated();
        $user = $request->user();
        $user->update(Arr::only($fields, isset($fields['password'], $fields['current_password']) ? ['name', 'password'] : ['name']));
        if ($user->wasChanged('password')) {
            $user->tokens()->whereKeyNot($user->currentAccessToken()->getKey())->delete();
        }

        return response()->json(['user' => $user]);
    }

    private function signedIn(User $user): array
    {
        return ['user' => $user, 'token' => $user->createToken('web', ['*'], now()->addDays(30))->plainTextToken];
    }
}
