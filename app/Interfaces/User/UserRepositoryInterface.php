<?php

namespace App\Interfaces\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function createUser(array $validated_data): array;
    public function loginUser(array $validated_data): array;
    public function getAll($paginateCount, ?string $username = null);
    public function findByUsername(string $username): ?User;
    public function updateUser(array $validated_data);
}
