<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitorUpdateRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'birthday' => 'string|nullable',
            'image' => 'string|nullable',
           
            'doc_number' => 'string|nullable',
            'doc_emition' => 'string|nullable',
            'phone_number' => 'string|nullable',
            'affiliation' => 'string|nullable',
            /* 'gender_id' => 'string|nullable',
            'nacionality_id' => 'string|nullable',
            'document_id' => 'string|nullable', */
        ];
    }
}
