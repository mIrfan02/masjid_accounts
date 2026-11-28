<?php

use Illuminate\Routing\PendingResourceRegistration;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BoxLocationController;
use App\Http\Controllers\FundTransactionController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MehfilController;
use App\Http\Controllers\SpecialProjectController;
use App\Http\Controllers\StaffController;

// Auth routes
require __DIR__ . '/auth.php';

/**
 * Every page checks a permission (see RolesAndPermissionsSeeder). Hiding a menu link is not enough —
 * without these checks any logged-in user could open any URL directly.
 */
$crud = fn (PendingResourceRegistration $r, string $name) => $r
    ->middlewareFor(['index', 'show'], "permission:view $name")
    ->middlewareFor(['create', 'store'], "permission:create $name")
    ->middlewareFor(['edit', 'update'], "permission:edit $name")
    ->middlewareFor('destroy', "permission:delete $name");

Route::middleware(['auth', 'active.user'])->group(function () use ($crud) {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // People / Funders
    Route::get('/persons/search', [PersonController::class, 'search'])->name('persons.search')->middleware('permission:view persons');
    Route::post('/persons/{person}/toggle-status', [PersonController::class, 'toggleStatus'])->name('persons.toggle-status')->middleware('permission:edit persons');
    $crud(Route::resource('/persons', PersonController::class), 'persons');

    // Groups
    Route::post('/groups/{group}/members', [GroupController::class, 'addMember'])->name('groups.members.add')->middleware('permission:edit groups');
    Route::delete('/groups/{group}/members/{person}', [GroupController::class, 'removeMember'])->name('groups.members.remove')->middleware('permission:edit groups');
    $crud(Route::resource('/groups', GroupController::class), 'groups');

    // Students
    Route::get('/students/search', [StudentController::class, 'search'])->name('students.search')->middleware('permission:view students');
    Route::post('/students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])->name('students.toggle-status')->middleware('permission:edit students');
    // Full fee record of one student (special access)
    Route::get('/students/{student}/fee-history', [StudentFeeController::class, 'history'])->name('students.fee-history')->middleware('permission:view fee_history');
    Route::get('/students/{student}/fee-history/pdf', [StudentFeeController::class, 'historyPdf'])->name('students.fee-history.pdf')->middleware('permission:view fee_history');
    $crud(Route::resource('/students', StudentController::class), 'students');

    // Staff (Masjid / Madrassa employees, used for salary expenses)
    Route::resource('/staff', StaffController::class)->middleware('permission:manage staff');

    // Box Locations
    $crud(Route::resource('/box-locations', BoxLocationController::class)->parameters(['box-locations' => 'boxLocation']), 'box_locations');

    // Fund transactions
    Route::middleware('permission:create fund_transactions')->group(function () {
        Route::get('/fund-transactions/create', [FundTransactionController::class, 'createUnified'])->name('fund-transactions.create-unified');
        Route::get('/fund-transactions/bulk', [FundTransactionController::class, 'bulkCreate'])->name('fund-transactions.bulk-create');
        Route::post('/fund-transactions/bulk', [FundTransactionController::class, 'bulkStore'])->name('fund-transactions.bulk-store');
        Route::post('/fund-transactions', [FundTransactionController::class, 'store'])->name('fund-transactions.store');

        // Older per-fund forms (kept for backward compatibility)
        Route::prefix('masjid')->name('masjid.')->group(function () {
            Route::get('/friday/create', [FundTransactionController::class, 'createMasjidFriday'])->name('friday.create');
            Route::get('/welfare/create', [FundTransactionController::class, 'createMasjidWelfare'])->name('welfare.create');
            Route::get('/box/create', [FundTransactionController::class, 'createMasjidBox'])->name('box.create');
            Route::get('/other/create', [FundTransactionController::class, 'createMasjidOther'])->name('other.create');
        });
        Route::prefix('madrassa')->name('madrassa.')->group(function () {
            Route::get('/welfare/create', [FundTransactionController::class, 'createMadrassaWelfare'])->name('welfare.create');
            Route::get('/box/create', [FundTransactionController::class, 'createMadrassaBox'])->name('box.create');
            Route::get('/other/create', [FundTransactionController::class, 'createMadrassaOther'])->name('other.create');
            Route::get('/ramadan/create', [FundTransactionController::class, 'createMadrassaRamadan'])->name('ramadan.create');
        });
    });
    Route::get('/fund-transactions/funds', [FundTransactionController::class, 'fundsList'])->name('fund-transactions.funds-list')->middleware('permission:view fund_transactions');
    Route::post('/fund-transactions/{fundTransaction}/void', [FundTransactionController::class, 'void'])->name('fund-transactions.void')->middleware('permission:void fund_transactions');
    $crud(Route::resource('/fund-transactions', FundTransactionController::class)->except(['create', 'store'])
        ->parameters(['fund-transactions' => 'fundTransaction']), 'fund_transactions');

    // Student Fees
    Route::get('/student-fees/bulk', [StudentFeeController::class, 'bulkCreate'])->name('student-fees.bulk-create')->middleware('permission:create student_fees');
    Route::post('/student-fees/bulk', [StudentFeeController::class, 'bulkStore'])->name('student-fees.bulk-store')->middleware('permission:create student_fees');
    Route::resource('/student-fees', StudentFeeController::class)->parameters(['student-fees' => 'studentFee'])
        ->middlewareFor(['index', 'show'], 'permission:view student_fees')
        ->middlewareFor(['create', 'store'], 'permission:create student_fees')
        ->middlewareFor(['edit', 'update', 'destroy'], 'permission:edit student_fees');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::middleware('permission:view reports')->group(function () {
            Route::get('/masjid/monthly', [ReportController::class, 'masjidMonthly'])->name('masjid.monthly');
            Route::get('/masjid/monthly/pdf', [ReportController::class, 'masjidMonthlyPdf'])->name('masjid.monthly.pdf');
            Route::get('/madrassa/monthly', [ReportController::class, 'madrassaMonthly'])->name('madrassa.monthly');
            Route::get('/madrassa/monthly/pdf', [ReportController::class, 'madrassaMonthlyPdf'])->name('madrassa.monthly.pdf');
            Route::get('/persons/{person}', [ReportController::class, 'personReport'])->name('person');
            Route::get('/persons/{person}/pdf', [ReportController::class, 'personReportPdf'])->name('person.pdf');
            Route::get('/groups/{group}', [ReportController::class, 'groupReport'])->name('group');
            Route::get('/groups/{group}/pdf', [ReportController::class, 'groupReportPdf'])->name('group.pdf');
            Route::get('/users', [ReportController::class, 'userReport'])->name('user');
            Route::get('/users/pdf', [ReportController::class, 'userReportPdf'])->name('user.pdf');
        });
        // Annual audit (special access)
        Route::middleware('permission:view yearly_reports')->group(function () {
            Route::get('/masjid/yearly', [ReportController::class, 'masjidYearly'])->name('masjid.yearly');
            Route::get('/masjid/yearly/pdf', [ReportController::class, 'masjidYearlyPdf'])->name('masjid.yearly.pdf');
            Route::get('/madrassa/yearly', [ReportController::class, 'madrassaYearly'])->name('madrassa.yearly');
            Route::get('/madrassa/yearly/pdf', [ReportController::class, 'madrassaYearlyPdf'])->name('madrassa.yearly.pdf');
        });
        // Overall report (special access)
        Route::middleware('permission:view overall_report')->group(function () {
            Route::get('/overall', [ReportController::class, 'overall'])->name('overall');
            Route::get('/overall/pdf', [ReportController::class, 'overallPdf'])->name('overall.pdf');
        });
    });

    // Administration
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status')->middleware('permission:edit users');
    $crud(Route::resource('/users', UserController::class), 'users');

    // Audit Logs
    Route::resource('/audit-logs', AuditLogController::class)->only(['index', 'show'])
        ->parameters(['audit-logs' => 'auditLog'])->middleware('permission:view audit_logs');

    // ── Mehfil / Events ───────────────────────────────────────────────────────
    Route::middleware('permission:manage events')->group(function () {
        Route::post('/mehfils/{mehfil}/donations',     [MehfilController::class, 'addDonation'])->name('mehfils.donations.add');
        Route::delete('/mehfils/donations/{donation}', [MehfilController::class, 'deleteDonation'])->name('mehfils.donations.delete');
        Route::post('/mehfils/{mehfil}/expenses',      [MehfilController::class, 'addExpense'])->name('mehfils.expenses.add');
        Route::delete('/mehfils/expenses/{expense}',   [MehfilController::class, 'deleteExpense'])->name('mehfils.expenses.delete');
    });
    Route::get('/mehfils/{mehfil}/pdf', [MehfilController::class, 'pdf'])->name('mehfils.pdf')->middleware('permission:view events');
    Route::resource('/mehfils', MehfilController::class)
        ->middlewareFor(['index', 'show'], 'permission:view events')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:manage events');

    // ── Special Projects ──────────────────────────────────────────────────────
    Route::middleware('permission:manage projects')->group(function () {
        Route::post('/special-projects/{specialProject}/fundings',  [SpecialProjectController::class, 'addFunding'])->name('special-projects.fundings.add');
        Route::delete('/special-projects/fundings/{funding}',       [SpecialProjectController::class, 'deleteFunding'])->name('special-projects.fundings.delete');
        Route::post('/special-projects/{specialProject}/expenses',  [SpecialProjectController::class, 'addExpense'])->name('special-projects.expenses.add');
        Route::delete('/special-projects/expenses/{expense}',       [SpecialProjectController::class, 'deleteExpense'])->name('special-projects.expenses.delete');
    });
    Route::get('/special-projects/{specialProject}/pdf', [SpecialProjectController::class, 'pdf'])->name('special-projects.pdf')->middleware('permission:view projects');
    Route::resource('/special-projects', SpecialProjectController::class)
        ->parameters(['special-projects' => 'specialProject'])
        ->middlewareFor(['index', 'show'], 'permission:view projects')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:manage projects');

    // Expenses
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/',       [ExpenseController::class, 'index'])->name('index')->middleware('permission:view expenses');
        Route::get('/create', [ExpenseController::class, 'create'])->name('create')->middleware('permission:create expenses');
        Route::post('/',      [ExpenseController::class, 'store'])->name('store')->middleware('permission:create expenses');
        // Attachment delete (before /{expense})
        Route::delete('/attachments/{attachment}', [ExpenseController::class, 'deleteAttachment'])->name('attachments.delete')->middleware('permission:edit expenses');
        // Reports (must come before /{expense} to avoid conflict)
        Route::middleware('permission:view reports')->group(function () {
            Route::get('/reports/monthly',     [ExpenseController::class, 'monthlyReport'])->name('reports.monthly');
            Route::get('/reports/monthly/pdf', [ExpenseController::class, 'monthlyReportPdf'])->name('reports.monthly.pdf');
        });
        Route::middleware('permission:view yearly_reports')->group(function () {
            Route::get('/reports/yearly',      [ExpenseController::class, 'yearlyReport'])->name('reports.yearly');
            Route::get('/reports/yearly/pdf',  [ExpenseController::class, 'yearlyReportPdf'])->name('reports.yearly.pdf');
        });
        // CRUD (after all named routes)
        Route::get('/{expense}',       [ExpenseController::class, 'show'])->name('show')->middleware('permission:view expenses');
        Route::get('/{expense}/edit',  [ExpenseController::class, 'edit'])->name('edit')->middleware('permission:edit expenses');
        Route::put('/{expense}',       [ExpenseController::class, 'update'])->name('update')->middleware('permission:edit expenses');
        Route::post('/{expense}/void', [ExpenseController::class, 'void'])->name('void')->middleware('permission:void expenses');
    });
});
