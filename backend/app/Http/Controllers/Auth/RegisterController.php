<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(RegisterRequest $request)
    {
        $user = User::create($request->getData());

        if(!$user) {
            throw ValidationException::withMessages([
                'message' => 'User could not be created'
            ]);
        }

        $customerRole = Role::where('slug', 'customer')->first();

        if($customerRole) {
            $user->roles()->attach($customerRole->id);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registration successful',
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('slug'), // or ->pluck('name')
            ],
            'token' => $token,
        ], 201);
    }
}
