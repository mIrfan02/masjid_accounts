<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'organization_type'  => 'required|in:masjid,madrassa',
            'category'           => 'required|string|max:50',
            'subcategory'        => 'nullable|string|max:50',
            'custom_description' => 'nullable|string|max:255',
            'amount'             => 'required|numeric|min:1',
            'expense_date'       => 'nullable|date',
            'month'              => 'nullable|integer|min:1|max:12',
            'year'               => 'nullable|integer|min:2000|max:2100',
            'paid_to'            => 'nullable|string|max:255',
            'payment_method'     => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'notes'              => 'nullable|string|max:1000',
            'person_id'          => 'nullable|exists:persons,id',
            'staff_id'           => 'nullable|exists:staff,id',
            'salary_month_year'  => 'nullable|string|max:50',
            'attachments'        => 'nullable|array|max:5',
            'attachments.*'      => 'file|max:5120|mimes:jpg,jpeg,png,pdf,webp',
        ];
    }

    public function messages(): array
    {
        return [
            'attachments.*.max'   => 'Each file must be under 5 MB.',
            'attachments.*.mimes' => 'Only JPG, PNG, PDF files are allowed.',
        ];
    }
}
