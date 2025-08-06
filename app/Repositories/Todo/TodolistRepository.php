<?php

namespace App\Repositories\Todo;

use App\Models\User;
use App\Models\Todolist;
use App\Events\Todo\TodoItemCreated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;
use App\Interfaces\Todo\TodolistRepositoryInterface;

class TodolistRepository implements TodolistRepositoryInterface
{
    public function createTodoList(array $data): Todolist
    {
        return Todolist::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'user_id' => Auth::id(),
        ]);
    }
    
    public function updateTodoList(array $data, $uuid)
    {
        $todolist = $this->findByUuid($uuid);
        if (!$todolist || $todolist->user_id != Auth::id()) {
            return false;
        }
        $validatedData = [
            'title' => $data["title"],
            'description' => $data["description"],
        ];
        $todolist->update($validatedData);

        return $todolist;
    }

    public function findByUuid(string $uuid): ?Todolist
    {
        return Todolist::with(['owner', 'members', 'items.creator'])->where('uuid', $uuid)->first();
    }

    public function getTodolistsForUser(int $userId, $paginateCount)
    {
        return Todolist::where('user_id', $userId)
            ->orWhereHas('members', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with(['owner', 'members', 'items'])
            ->paginate($paginateCount);
    }

    public function addItemToTodolist(array $data, $uuid)
    {
        $todolist = $this->findByUuid($uuid);
        if (!$todolist || !$this->isMember($todolist, Auth::id())) {
            return false;
        }
        
        $item = $todolist->items()->create([
            'title' => $data['title'],
            'user_id' => Auth::id(),
        ]);
        broadcast(new TodoItemCreated($item->load('creator')))->toOthers();
        return $item;
    }

    public function inviteUser(array $data, $uuid)
    {
        $todolist = $this->findByUuid($uuid);
    
        // Authorization check
        if (!$todolist || $todolist->user_id != Auth::id()) {
            return 'unauthorized';
        }
        
        $userToInvite = User::where('username', $data["username"])->first();
        
        // Check if the user to invite exists
        if (!$userToInvite) {
            return 'user_not_found';
        }

        // Check if the user is already a member or the owner
        if ($todolist->members->contains($userToInvite->id) || $todolist->user_id == $userToInvite->id) {
            return 'already_member';
        }
        
        // Attach the user to the todolist's members
        $todolist->members()->attach($userToInvite->id);

        return 'success'; 
    }

    public function isMember(Todolist $todolist, int $userId): bool
    {
        return $todolist->user_id === $userId || $todolist->members()->where('user_id', $userId)->exists();
    }
}
