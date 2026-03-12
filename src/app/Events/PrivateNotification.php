<?php

namespace App\Events;

use App\Models\Manage_subject;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class PrivateNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $sender;
    public $manage;

    // Aceitar explicitamente uma Collection
    public function __construct(Manage_subject $manage, User $sender)
    {
        $this->sender = $sender;
        $this->manage = $manage;
    }

    
    public function broadcastOn()
    {
        return new PrivateChannel('manage.' . $this->manage->administrative_id);
    }

    public function broadcastWith()
    {
        return [
           'manage' => $this->manage->motive,
           'administrative_id' => $this->manage->administrative_id,
           'administrative_name' => $this->manage->administrative->name,
           'manage_user_firt_name' => optional($this->sender)->first_name,
           'manage_user_last_name' => optional($this->sender)->last_name,
          /*  'user_id' => $this->manage->user_id,
           'first_name' => $this->manage->user->first_name,
           'last_name' => $this->manage->user->last_name, */ 
           'sent_at' => $this->manage->created_at,
           'unique_key' => uniqid(),
        ];
    }
}