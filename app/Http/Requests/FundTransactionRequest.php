<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FundTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        // Unchecked switch sends nothing, so default it explicitly (needed for edits that turn it off)
        $this->merge(['is_secret' => $this->boolean('is_secret')]);
        if (!$this->boolean('is_secret')) {
            $this->merge(['secret_nickname' => null]);
        }
    }

    public function messages(): array
    {
        return ['secret_nickname.required_if' => 'Please enter a nickname for the secret funder.'];
    }

    public function rules(): array
    {
        return [
            'organization_type' => 'required|in:masjid,madrassa',
            'fund_type' => 'required|string',
            'donation_type' => 'nullable|string',
            'person_id' => 'nullable|exists:persons,id',
            'group_id' => 'nullable|exists:groups,id',
            'student_id' => 'nullable|exists:students,id',
            'box_location_id' => 'nullable|exists:box_locations,id',
            'is_secret' => 'boolean',
            'secret_nickname' => 'nullable|required_if:is_secret,true|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'transaction_date' => 'nullable|date',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
