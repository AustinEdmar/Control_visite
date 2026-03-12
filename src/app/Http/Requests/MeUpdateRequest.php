<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MeUpdateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules()
    {
        $rules = [
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'birthday' => 'sometimes|string|nullable',
            'email' => 'sometimes|email',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'phone_number' => 'sometimes|string|nullable',
            'police_rank_id' => 'sometimes|string|nullable',
            'direction_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'section_id' => 'nullable|integer',
            'gender_id' => 'nullable|integer',
        ];

        // Adiciona validação de senha apenas se ela for enviada
        if ($this->has('password')) {
            $rules['password'] = 'required|string|min:8|max:30|regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).+$/';
        }

        return $rules;
    }
}
