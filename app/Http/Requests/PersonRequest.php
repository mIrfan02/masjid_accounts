<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'groups' => 'nullable|array',
            'groups.*.group_id' => 'exists:groups,id',
            'groups.*.joined_date' => 'required_with:groups.*.group_id|date',
        ];
    }
}
