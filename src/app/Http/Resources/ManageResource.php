<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManageResource extends JsonResource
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
            'by' => (string)$this->by,
            'thing_id' => (string)$this->thing_id,
            'user_name' => (string)$this->user_name,
             
            'progress' => $this->whenLoaded('progress'),
            'administrative' => $this->whenLoaded('administrative'),

            'pvc' => $this->whenLoaded('pvc'),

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

            'nacionality' => $this->whenLoaded('visitor.nacionality'),
           // 'name' => (string)$this->user()->group()->name,

            // 'users' =>  ManageResource::collection($this->whenLoaded('users')),

            'created_at' => (string)$this->created_at->format('d-m-Y H:i'),
            'updated_at' => (string)$this->updated_at->format('d-m-Y H:i'),
        ];
    }
}
