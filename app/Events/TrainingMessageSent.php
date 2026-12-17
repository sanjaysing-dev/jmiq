<?php

namespace App\Events;

use App\Models\Tranningmessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class TrainingMessageSent implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     *
     * @param  \App\Models\Tranningmessage  $message
     * @return void
     */
    public function __construct(Tranningmessage $message)
    {
        // Make sure to load the user relation
         \Log::info('Broadcasting TrainingMessageSent', ['lecture_id' => $message->training_id]);
        $this->message = $message->load('user');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        // Ensure it's using a PrivateChannel
         return new PrivateChannel('training.' . $this->message->training_id . '.' . $this->message->group_id);
    }

    /**
     * Optional: Custom event name
     */
    public function broadcastAs()
    {
        return 'TrainingMessageSent';
    }

    /**
     * Optional: Define the broadcast payload (you can use $this->message directly too)
     */
    public function broadcastWith()
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'message' => $this->message->message,
                'user' => [
                    'id' => $this->message->user->id,
                    'name' => $this->message->user->first_name,
                ],
                'created_at' => $this->message->created_at->toDateTimeString(),
            ]
        ];
    }
}
