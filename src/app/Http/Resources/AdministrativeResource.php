<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdministrativeResource extends JsonResource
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
            'name' => $this->name,
            
            // Relacionamentos:
            'direction' => $this->whenLoaded('direction', function () {
                return [
                    'id' => $this->direction?->id,
                    'name' => $this->direction?->name,
                    // Outros campos da tabela directions
                ];
            }),
            'department' => $this->whenLoaded('department', function () {
                return [
                    'id' => $this->department?->id,
                    'name' => $this->department?->name,
                    
                ];
            }),
            'section' => $this->whenLoaded('section', function () {
                return [
                    'id' => $this->section?->id,
                    'name' => $this->section?->name,
                    // Outros campos da tabela sections
                ];
            }),
        ];
    }
}
