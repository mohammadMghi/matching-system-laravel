<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel; 
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class PriceUpdated implements ShouldBroadcast
{
    use SerializesModels;

    public $pair;
    public $price;

    public function __construct(string $pair, float $price)
    {
        $this->pair = $pair;
        $this->price = $price;
    }

    public function broadcastOn()
    {
        return new Channel('prices');
    }

    public function broadcastAs()
    {
        return 'price.updated';
    }
}
