<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       return [
            'name' => 'required|string|max:255',
            'email' => ['required,email', Rule::unique('members','email')->ignore($this->route('member')->id),
            ],
            'phone' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:255',
            'membership_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            
        ];
    }
}
