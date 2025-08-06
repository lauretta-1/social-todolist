<?php

namespace App\Events\Todo;

use App\Models\TodoItem;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class TodoItemCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $item;
    
    /**
     * Create a new event instance.
     */
    public function __construct(TodoItem $item)
    {
        $this->item = $item;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel('todolist.' . $this->item->todolist->uuid);

        // return [
        //     new PrivateChannel('channel-name'),
        // ];
    }

    public function broadcastWith()
    {
        return ['item' => $this->item];
    }
}
