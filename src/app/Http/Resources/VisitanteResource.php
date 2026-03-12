<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitanteResource extends JsonResource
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
            'name' => (string)$this->name,
            'birthday' => (string)$this->birthday,
           
            'doc_number' => (string)$this->doc_number,
            'doc_emition' => (string)$this->doc_emition,
           
            'phone_number' => (string)$this->phone_number,
             
            'nacionality' => $this->whenLoaded('nacionality'),
            'document' => $this->whenLoaded('document'),
            'document_id' => (string)$this->document->id,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
        ];
    }
}
