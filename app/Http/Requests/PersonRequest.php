<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function messages(): array
    {
        return ['secret_nickname.required_if' => 'Please enter a nickname for the secret donor.'];
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'is_secret' => 'boolean',
            'secret_nickname' => 'nullable|required_if:is_secret,1|string|max:100',
            'groups' => 'nullable|array',
            'groups.*.group_id' => 'exists:groups,id',
            'groups.*.joined_date' => 'required_with:groups.*.group_id|date',
        ];
    }
}
