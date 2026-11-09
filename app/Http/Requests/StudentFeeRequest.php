<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentFeeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
            'amount_due' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|lte:amount_due',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
