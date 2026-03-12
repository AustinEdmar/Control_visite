<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'birthday' => $this->birthday,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'phone_number' => $this->phone_number,
            'police_rank_id' => $this->police_rank_id,
            'direction_id' => $this->direction_id,
            'department_id' => $this->department_id,
            'section_id' => $this->section_id,
            'administrative_id' => $this->administrative_id,
            'gender_id' => $this->gender_id,
            'status_id' => $this->status_id,
            'level_id' => $this->level_id,
            'area' => $this->administrative,
            // Incluindo relacionamentos se necessário
            'level' => $this->when($this->level, function() {
                return $this->level;
            }),
            'direction' => $this->when($this->direction, function() {
                return $this->direction;
            }),
            'department' => $this->when($this->department, function() {
                return $this->department;
            }),
            'section' => $this->when($this->section, function() {
                return $this->section;
            }),
            'gender' => $this->when($this->gender, function() {
                return $this->gender;
            }),
            'police_rank' => $this->when($this->police_rank, function() {
                return $this->police_rank;
            }),
            'administrative' => $this->when($this->administrative, function() {
                return $this->administrative;
            }),
            'status' => $this->when($this->status, function() {
                return $this->status;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}


/* 'first_name','last_name','birthday','image', 'confirmation_token', 'email','phone_number','police_rank_id',
        'level_id','direction_id','department_id','section_id','gender_id',
        'status_id','password', */