<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SetRedisEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    protected string $key;
    protected array $data;
    public function __construct(string $key, array $data)
    {
       $this->key = $key;
       $this->data = $data;
    }
}
