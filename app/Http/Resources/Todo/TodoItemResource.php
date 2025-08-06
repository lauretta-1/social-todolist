<?php

namespace App\Http\Resources\Todo;

use Illuminate\Http\Request;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TodoItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'is_completed' => $this->is_completed,
            'creator' => UserResource::make($this->creator),
            'created_at' => $this->created_at,
        ];
    }
}
