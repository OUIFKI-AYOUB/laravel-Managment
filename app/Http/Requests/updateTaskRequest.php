<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'=>'sometimes|string|max:50',
            'description'=>'sometimes|nullable|string|max:255',
            'priority'=>'sometimes|integer|min:1|max:5'
        ];
    }

    public function messages(): array
    {
        return [
            'title.string' => 'Title must be a string.',
            'title.max' => 'Title must not exceed 50 characters.',

            'description.string' => 'Description must be a string.',
            'description.max' => 'Description must not exceed 255 characters.',

            'priority.integer' => 'Priority must be a number.',
            'priority.min' => 'Priority must be at least 1.',
            'priority.max' => 'Priority must not be greater than 5.',
        ];
    }
}
