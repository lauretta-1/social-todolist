<?php

namespace App\Models;

use App\Models\TodoItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Todolist extends Basemodel
{
    protected function has_uuid(): bool
    {
        return true;
    }
    
    /**
     * Get the owner of the todolist.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the items for the todolist.
     */
    public function items(): HasMany
    {
        return $this->hasMany(TodoItem::class);
    }

    /**
     * The users that belong to the todolist (members).
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'todolist_members', 'todolist_id', 'user_id');
    }
}
