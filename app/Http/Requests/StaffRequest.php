<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'phone_number'      => 'nullable|string|max:20',
            'designation'       => 'nullable|string|max:100',
            'organization_type' => 'required|in:masjid,madrassa,both',
            'monthly_salary'    => 'nullable|numeric|min:0',
            'joining_date'      => 'nullable|date',
            'notes'             => 'nullable|string|max:1000',
            'is_active'         => 'boolean',
        ];
    }
}
