<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (integer)$this->id,
            'object_left' => (string)$this->object_left,
            'motive' => (string)$this->motive,
            'thing_id' => (string)$this->thing_id,
            'by' => (string)$this->by,
            'user_name' => (string)$this->user_name,
            'administrative' => $this->whenLoaded('administrative'),
            'visitor' => $this->whenLoaded('visitor'),
            


            'progress' => $this->whenLoaded('progress'),

            'pvc' => $this->whenLoaded('pvc'),

            //'thing' => $this->whenLoaded('thing'),
            'thing' => $this->whenLoaded('thing', function() {
    return [
        'id' => $this->thing->id,
        'namer' => $this->thing->name,
        'created_at' => $this->thing->created_at->format('d/m/Y H:i'),
        'updated_at' => $this->thing->updated_at->format('d/m/Y H:i'),
    ];
}),

            'user' => $this->whenLoaded('user'),

            'visitor' => $this->whenLoaded('visitor'),
            'administrative' => $this->whenLoaded('administrative'),


            /* 'nacionalidade' => $this->whenLoaded('visitor.nacionality'), */

           // 'nacionalidade' => (string)$this->visitor()->nacionalidade()->name,

            // 'users' =>  ManageResource::collection($this->whenLoaded('users')),

           // 'created_at' => (string)$this->created_at->format('d.m.Y H:i:s'),
            'created_at' => $this->created_at->format('d/m/Y H:i'),
            'updated_at' => (string)$this->updated_at->format('d/m/Y H:i'),
        ];
    }
}
