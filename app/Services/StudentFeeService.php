<?php
namespace App\Services;

use App\Models\Student;
use App\Models\StudentFeeRecord;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class StudentFeeService
{
    public function recordFee(array $data): StudentFeeRecord
    {
        return DB::transaction(function () use ($data) {
            $existing = StudentFeeRecord::where('student_id', $data['student_id'])
                ->where('month', $data['month'])
                ->where('year', $data['year'])
                ->first();

            if ($existing) {
                $oldValues = $existing->toArray();
                $existing->update($data + ['recorded_by' => auth()->id()]);
                AuditLog::record('updated', $existing, $oldValues, $existing->fresh()->toArray());
                return $existing->fresh();
            }

            $data['recorded_by'] = auth()->id();
            $data['payment_status'] = $this->determineStatus($data['amount_due'] ?? 0, $data['amount_paid'] ?? 0, $data['discount'] ?? 0);
            $record = StudentFeeRecord::create($data);
            AuditLog::record('created', $record, [], $record->toArray());
            return $record;
        });
    }

    public function determineStatus(float $due, float $paid, float $discount = 0): string
    {
        $net = max(0, $due - $discount);
        if ($paid >= $net) return 'paid'; // also covers a 100% discount
        if ($paid <= 0) return 'unpaid';
        return 'partial';
    }

    public function getMonthlyReport(int $month, int $year): array
    {
        $records = StudentFeeRecord::with('student')
            ->where('month', $month)->where('year', $year)
            ->get();

        return [
            'records' => $records,
            'total_students' => $records->count(),
            'paid_count' => $records->where('payment_status', 'paid')->count(),
            'partial_count' => $records->where('payment_status', 'partial')->count(),
            'unpaid_count' => $records->where('payment_status', 'unpaid')->count(),
            'total_fee' => $records->sum('amount_due'),
            'total_discount' => $records->sum('discount'),
            'total_expected' => $records->sum(fn($r) => $r->net_due),
            'total_collected' => $records->sum('amount_paid'),
            'outstanding' => $records->sum(fn($r) => $r->remaining_amount),
        ];
    }
}
