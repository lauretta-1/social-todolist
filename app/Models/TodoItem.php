<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TodoItem extends Basemodel
{
    protected function has_uuid(): bool
    {
        return true;
    }
    
    /**
     * Get the todolist that the item belongs to.
     */
    public function todolist(): BelongsTo
    {
        return $this->belongsTo(Todolist::class);
    }

    /**
     * Get the user who created the item.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
