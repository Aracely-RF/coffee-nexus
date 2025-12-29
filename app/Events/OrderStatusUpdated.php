<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('orders'),
            new PrivateChannel('orders.user.' . $this->order->user_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'order' => $this->order->load(['user', 'items.product', 'barista']),
            'message' => 'Estado del pedido actualizado',
        ];
    }

    public function broadcastAs(): string
    {
        return 'order.status.updated';
    }
}
