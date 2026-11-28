<?php
namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Users without the "view previous_years" permission (data-entry operators) only ever see
 * records of the current year: in lists, searches, totals and when opening a record by URL.
 * Requires a `year` column.
 */
trait CurrentYearOnlyForRestrictedUsers
{
    public static function bootCurrentYearOnlyForRestrictedUsers(): void
    {
        static::addGlobalScope('current_year_only', function (Builder $query) {
            if (current_year_only()) {
                $query->where($query->getModel()->qualifyColumn('year'), now()->year);
            }
        });
    }
}
