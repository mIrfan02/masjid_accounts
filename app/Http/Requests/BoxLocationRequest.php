<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BoxLocationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'box_name' => 'required|string|max:255',
            'location_name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'organization_type' => 'required|in:masjid,madrassa,both',
            'is_active' => 'boolean',
        ];
    }
}
