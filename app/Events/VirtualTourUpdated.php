<?php

namespace App\Events;

use App\Models\VirtualTour;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VirtualTourUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $virtualTour;
    public $action;

    /**
     * Create a new event instance.
     */
    public function __construct(VirtualTour $virtualTour, string $action = 'updated')
    {
        $this->virtualTour = $virtualTour;
        $this->action = $action;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new Channel('virtual-tours');
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith()
    {
        return [
            'id' => $this->virtualTour->id,
            'action' => $this->action,
            'tour' => $this->virtualTour,
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs()
    {
        return 'virtual-tour.updated';
    }
}
