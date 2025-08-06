<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\User\LoginRequest;
use App\Http\Resources\User\UserResource;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Interfaces\User\UserRepositoryInterface;

class AuthController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(CreateUserRequest $request)
    {
        $validated_data = $request->validated();
        $user = $this->userRepository->createUser($validated_data);
        return res_created($user, "User created successfully");
    }

    public function login(LoginRequest $request)
    {
        $validated_data = $request->validated();
        $response = $this->userRepository->loginUser($validated_data);
        return res_success($response, "Login successfully");
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return res_general_success('Logged out successfully');
    }

    public function show(Request $request)
    {
        return res_success(UserResource::make($request->user()));
    }

    public function update(UpdateUserRequest $request)
    {
        $validated_data = $request->validated();
        return res_success($this->userRepository->updateUser($validated_data), 'User details updated successfully');
    }
}
