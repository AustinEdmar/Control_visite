<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AreaAdminResource extends JsonResource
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
            



            'progress' => $this->whenLoaded('progress'),

            'pvc' => $this->whenLoaded('pvc'),

            'thing' => $this->whenLoaded('thing'),

            'user' => $this->whenLoaded('user'),


            'group' => $this->whenLoaded('user.group'),

            'visitor' => $this->whenLoaded('visitor'),

            'nacionality' => $this->whenLoaded('visitor.nacionality'),
           // 'name' => (string)$this->user()->group()->name,

            // 'users' =>  ManageResource::collection($this->whenLoaded('users')),

            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
        ];
    }
}
