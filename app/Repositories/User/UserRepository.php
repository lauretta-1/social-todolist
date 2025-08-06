<?php

namespace App\Repositories\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\User\UserResource;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use App\Interfaces\User\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function createUser(array $data): array
    {
        $data["password"] = Hash::make($data["password"]);
        $data["role"] = $validatedData['type'] ?? 'user';
        
        $user = User::create($data);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'token' => $token,
            'user' => new UserResource($user),
        ];
    }

    public function loginUser(array $data): array
    {
        $user = User::where('email', $data["email"])->first();
        if (!$user || !Hash::check($data["password"], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return [
            'token' => $token,
            'user' => new UserResource($user),
        ];
    }
    
    public function getAll($paginateCount, ?string $username = null)
    {
        $query = User::query();

        if ($username) {
            $query->where('username', 'like', "%{$username}%");
        }

        return $query->paginate($paginateCount);
    }
    
    public function findByUsername(string $username): ?User
    {
        return User::where('username', $username)->first();
    }

    public function updateUser(array $data)
    {
        $user = User::find(Auth::id());
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return UserResource::make($user);
    }
}
