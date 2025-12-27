<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransferEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    public string $message;
    public int $account_id;

    /**
     * Create a new event instance.
     */
    public function __construct(string $message, int $account_id)
    {
        $this->message = $message;
        $this->account_id = $account_id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel('transfer-channel.' . $this->account_id)];
//        return ['transfer-channel'];
//        return [new Channel('transfer-channel')];
    }

    public function broadcastAs(): string
    {
        return 'transfer.broadcast';
    }
}
