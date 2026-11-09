<?php
namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseAttachment;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpenseService
{
    public function create(array $data, array $files = []): Expense
    {
        return DB::transaction(function () use ($data, $files) {
            if (empty($data['expense_date'])) {
                $data['expense_date'] = now()->toDateString();
            }
            if (empty($data['month'])) $data['month'] = now()->month;
            if (empty($data['year']))  $data['year']  = now()->year;
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            $expense = Expense::create($data);
            $this->storeAttachments($expense, $files);
            AuditLog::record('created', $expense, [], $expense->toArray());
            return $expense;
        });
    }

    public function update(Expense $expense, array $data, array $files = []): Expense
    {
        return DB::transaction(function () use ($expense, $data, $files) {
            $oldValues = $expense->toArray();
            $data['updated_by'] = auth()->id();
            $expense->update($data);
            $this->storeAttachments($expense, $files);
            AuditLog::record('updated', $expense, $oldValues, $expense->fresh()->toArray());
            return $expense->fresh();
        });
    }

    public function void(Expense $expense): Expense
    {
        $oldValues = $expense->toArray();
        $expense->update(['is_voided' => true, 'updated_by' => auth()->id()]);
        AuditLog::record('voided', $expense, $oldValues, $expense->fresh()->toArray());
        return $expense->fresh();
    }

    public function deleteAttachment(ExpenseAttachment $attachment): void
    {
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();
    }

    private function storeAttachments(Expense $expense, array $files): void
    {
        foreach ($files as $file) {
            if (!$file || !$file->isValid()) continue;
            $path = $file->store('expenses/' . $expense->id, 'public');
            ExpenseAttachment::create([
                'expense_id'    => $expense->id,
                'file_path'     => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'file_size'     => $file->getSize(),
            ]);
        }
    }

    public function getMonthlyReport(string $orgType, int $month, int $year): array
    {
        $query = Expense::where('organization_type', $orgType)->active()->forMonth($month, $year);
        $categories = Expense::CATEGORIES[$orgType] ?? [];
        $byCategory = [];
        foreach (array_keys($categories) as $cat) {
            $byCategory[$cat] = (clone $query)->where('category', $cat)->sum('amount');
        }
        return [
            'by_category'  => $byCategory,
            'total'        => (clone $query)->sum('amount'),
            'transactions' => (clone $query)->with(['person', 'staff', 'createdBy', 'attachments'])->orderByDesc('expense_date')->get(),
        ];
    }

    public function getYearlyReport(string $orgType, int $year): array
    {
        $query = Expense::where('organization_type', $orgType)->active()->forYear($year);
        $categories = Expense::CATEGORIES[$orgType] ?? [];
        $byCategory = [];
        foreach (array_keys($categories) as $cat) {
            $byCategory[$cat] = (clone $query)->where('category', $cat)->sum('amount');
        }
        $monthlyBreakdown = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyBreakdown[$m] = (clone $query)->where('month', $m)->sum('amount');
        }
        return [
            'by_category'       => $byCategory,
            'total'             => (clone $query)->sum('amount'),
            'monthly_breakdown' => $monthlyBreakdown,
        ];
    }
}
