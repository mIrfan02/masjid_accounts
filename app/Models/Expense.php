<?php
namespace App\Models;

use App\Models\Concerns\CurrentYearOnlyForRestrictedUsers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory, SoftDeletes, CurrentYearOnlyForRestrictedUsers;

    protected $table = 'expenses';

    protected $fillable = [
        'organization_type', 'category', 'subcategory', 'custom_description',
        'amount', 'expense_date', 'month', 'year',
        'paid_to', 'payment_method', 'notes',
        'person_id', 'staff_id', 'salary_month_year',
        'created_by', 'updated_by', 'is_voided',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount'       => 'decimal:2',
        'month'        => 'integer',
        'year'         => 'integer',
        'is_voided'    => 'boolean',
    ];

    // ── Category definitions ─────────────────────────────────────────────────
    const CATEGORIES = [
        'masjid' => [
            'salary'      => 'Salary',
            'utility'     => 'Utility Bills',
            'maintenance' => 'Maintenance',
            'other'       => 'Other Expense',
        ],
        'madrassa' => [
            'salary'      => 'Salaries',
            'utility'     => 'Utility Bills',
            'grocery'     => 'Grocery / Food',
            'maintenance' => 'Maintenance',
            'other'       => 'Other Expense',
        ],
    ];

    const SUBCATEGORIES = [
        'salary' => [
            'masjid_staff'  => 'Masjid Staff',
            'school_staff'  => 'School Staff',
            'imam'          => 'Imam',
            'khateeb'       => 'Khateeb',
            'muezzin'       => 'Muezzin',
            'cleaner'       => 'Cleaner',
            'other'         => 'Other',
        ],
        'utility' => [
            'electricity' => 'Electricity',
            'sui_gas'     => 'Sui Gas',
            'water'       => 'Water',
            'other'       => 'Other',
        ],
        'grocery' => [
            'tandoor'    => 'Tandoor / Bread',
            'vegetables' => 'Vegetables',
            'milk'       => 'Milk',
            'rice'       => 'Rice / Flour',
            'oil'        => 'Cooking Oil',
            'other_food' => 'Other Food',
        ],
    ];

    // Madrassa salaries use their own staff roles instead of the generic salary list
    const MADRASSA_SALARY_SUBCATEGORIES = [
        'mudarris_hifz'      => 'Mudarris (Hifz)',
        'mualim_dars_nizami' => 'Mualim (Dars-e-Nizami)',
        'school_teacher'     => 'Teacher (School)',
        'cook'               => 'Cook',
        'cleaner'            => 'Cleaner',
        'guard'              => 'Guard',
        'other'              => 'Other',
    ];

    public static function subcategoriesFor(string $orgType): array
    {
        $subs = self::SUBCATEGORIES;
        if ($orgType === 'madrassa') $subs['salary'] = self::MADRASSA_SALARY_SUBCATEGORIES;
        return $subs;
    }

    // ── Relationships ─────────────────────────────────────────────────────────
    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class)->withTrashed();
    }

    // Staff name for new records, falls back to the linked person on older records
    public function getPayeeNameAttribute(): ?string
    {
        return optional($this->staff)->name ?? optional($this->person)->full_name;
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function attachments()
    {
        return $this->hasMany(ExpenseAttachment::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_voided', false);
    }

    public function scopeMasjid($query)
    {
        return $query->where('organization_type', 'masjid');
    }

    public function scopeMadrassa($query)
    {
        return $query->where('organization_type', 'madrassa');
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }

    public function scopeForYear($query, int $year)
    {
        return $query->where('year', $year);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────
    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->organization_type][$this->category]
            ?? ucfirst($this->category);
    }

    public function getSubcategoryLabelAttribute(): string
    {
        if (!$this->subcategory) return '';
        // Falls back to the generic list so older madrassa entries (e.g. school_staff) keep their label
        return self::subcategoriesFor($this->organization_type)[$this->category][$this->subcategory]
            ?? self::SUBCATEGORIES[$this->category][$this->subcategory]
            ?? ucfirst(str_replace('_', ' ', $this->subcategory));
    }

    public function getFullDescriptionAttribute(): string
    {
        if ($this->category === 'other' && $this->custom_description) {
            return $this->custom_description;
        }
        $label = $this->category_label;
        if ($this->subcategory_label) $label .= ' — ' . $this->subcategory_label;
        return $label;
    }

    public function getMonthNameAttribute(): string
    {
        if (!$this->month) return '';
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }
}
