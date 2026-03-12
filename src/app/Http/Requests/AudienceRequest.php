<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AudienceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     *  
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            
            'consulting_date' => 'nullable|date',
            'from_at' => 'nullable|string|max:255', 
            
            'consulting_status' => 'required|string|in:scheduled,completed,cancelled',
            'consulting_description' => 'nullable|string',
            'email' => 'nullable|string',
            
            'is_online' => 'boolean',
            'meeting_link' => 'nullable|string|url|max:255',
            'meeting_room' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
            'visitor_id' => 'required|exists:visitors,id',
        ];
    }
}
