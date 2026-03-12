<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAdministrativeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'object_left' => $this->object_left,
            'motive' => $this->motive,
            'by' => $this->by,
            'pvc_id' => $this->pvc_id,
            'progress_id' => $this->progress_id,
            'user_id' => $this->user_id,
            'visitor_id' => $this->visitor_id,
            'thing_id' => $this->thing_id,
            
            'created_at' => $this->thing->created_at->format('d/m/Y H:i'),
            'updated_at' => $this->thing->updated_at->format('d/m/Y H:i'),
            'user' => $this->whenLoaded('user', [
                'id' => $this->user->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'email' => $this->user->email,
            ]),
            'visitor' => $this->whenLoaded('visitor', [
                'id' => $this->visitor->id,
                'name' => $this->visitor->name,
                'birthday' => $this->visitor->birthday,
                'doc_number' => $this->visitor->doc_number,
                'nacionality' => $this->visitor->nacionality->name ?? null,
            ]),
            'progress' => $this->whenLoaded('progress', [
                'id' => $this->progress->id,
                'name' => $this->progress->name,
            ]),
        ];
    }
}
