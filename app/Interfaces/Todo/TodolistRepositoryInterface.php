<?php

namespace App\Interfaces\Todo;

use App\Models\Todolist;
use Illuminate\Database\Eloquent\Collection;

interface TodolistRepositoryInterface
{
    public function createTodoList(array $data): Todolist;
    public function updateTodoList(array $data, $uuid);
    public function findByUuid(string $uuid): ?Todolist;
    public function getTodolistsForUser(int $userId, $paginateCount);
    public function addItemToTodolist(array $data, $uuid);
    public function inviteUser(array $data, $uuid);
    public function isMember(Todolist $todolist, int $userId): bool;
}
