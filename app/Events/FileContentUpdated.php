<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FileContentUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $fileId;
    public $content;
    public $updatedBy;
    public $updatedAt;

    /**
     * Create a new event instance.
     */
    public function __construct($fileId, $content, $updatedBy, $updatedAt)
    {
        $this->fileId = $fileId;
        $this->content = $content;
        $this->updatedBy = $updatedBy;
        $this->updatedAt = $updatedAt;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('file.' . $this->fileId),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'content.updated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'file_id' => $this->fileId,
            'content' => $this->content,
            'updated_by' => $this->updatedBy,
            'updated_at' => $this->updatedAt,
        ];
    }
}
