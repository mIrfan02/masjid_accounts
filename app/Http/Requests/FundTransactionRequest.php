<?php
namespace App\Http\Requests;

use App\Models\Person;
use Illuminate\Foundation\Http\FormRequest;

class FundTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        // Unchecked switch sends nothing, so default it explicitly (needed for edits that turn it off)
        $this->merge(['is_secret' => $this->boolean('is_secret')]);

        // Secret donor is set once on the person: always apply it from there
        if ($this->filled('person_id') && ($person = Person::find($this->person_id)) && $person->is_secret) {
            $this->merge(['is_secret' => true, 'secret_nickname' => $person->secret_nickname ?: 'Secret Donor']);
        }
        if (!$this->boolean('is_secret')) {
            $this->merge(['secret_nickname' => null]);
        }

        // A registered person was chosen, so the typed-in donor name/phone is not used
        if ($this->filled('person_id')) {
            $this->merge(['manual_donor_name' => null, 'manual_donor_phone' => null]);
        }
    }

    public function messages(): array
    {
        return [
            'secret_nickname.required_if' => 'Please enter a nickname for the secret funder.',
            'manual_donor_phone.regex'    => 'Please enter a valid phone number.',
            'year.in'                     => 'You can only add records for the current year (' . now()->year . '). Ask the Super Admin for older records.',
        ];
    }

    public function rules(): array
    {
        return [
            'organization_type' => 'required|in:masjid,madrassa',
            'fund_type' => 'required|string',
            'donation_type' => 'nullable|string',
            'person_id' => 'nullable|exists:persons,id',
            'manual_donor_name' => 'nullable|string|max:150',
            'manual_donor_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'group_id' => 'nullable|exists:groups,id',
            'student_id' => 'nullable|exists:students,id',
            'box_location_id' => 'nullable|exists:box_locations,id',
            'is_secret' => 'boolean',
            'secret_nickname' => 'nullable|required_if:is_secret,true|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'transaction_date' => 'nullable|date',
            'month' => 'nullable|integer|min:1|max:12',
            // Data-entry operators may only record the current year
            'year' => current_year_only() ? 'nullable|integer|in:' . now()->year : 'nullable|integer|min:2000|max:2100',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
