<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AudienceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'consultant_name' => $this->consultant_name,
            'consulting_date' => $this->consulting_date,
            'duration_minutes' => $this->duration_minutes,
            'consulting_type' => $this->consulting_type,
            'consulting_status' => $this->consulting_status,
            'consulting_description' => $this->consulting_description,
            'notes' => $this->notes,
            'is_online' => $this->is_online,
            'meeting_link' => $this->meeting_link,
            'meeting_room' => $this->meeting_room,
            'user' => new UserResource($this->whenLoaded('user')),
            'visitor' => new VisitanteResource($this->whenLoaded('visitor')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
