<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;#membantu mengecualikan socket origin saat broadcast.
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable; #memudahkan pemanggilan event via dispatch().
use Illuminate\Queue\SerializesModels;

class SwitchFlipped implements ShouldBroadcastNow #orang berteriak sekarang juga (langsung), bukan menaruh di meja pos untuk dikirim nanti
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $toggleSwitch;
    /**
     * Create a new event instance.
     */
    public function __construct($toggleSwitch)
    {
        $this->toggleSwitch = $toggleSwitch;

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array #menentukan channel bernama "switch" (publik).
    {
        return [
            new Channel('switch'),
        ];
    }

    public function broadcastWith(): array  #menentukan payload yang dikirim (key toggleSwitch).

    {
        return [
            'toggleSwitch' => $this->toggleSwitch,
        ];
    }
}
