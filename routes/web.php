<?php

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

// Auth routes
require __DIR__ . '/auth.php';

Route::middleware(['auth', 'active.user'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // People / Funders
    Route::get('/persons/search', [PersonController::class, 'search'])->name('persons.search');
    Route::post('/persons/{person}/toggle-status', [PersonController::class, 'toggleStatus'])->name('persons.toggle-status');
    Route::resource('/persons', PersonController::class);

    // Groups
    Route::post('/groups/{group}/members', [GroupController::class, 'addMember'])->name('groups.members.add');
    Route::delete('/groups/{group}/members/{person}', [GroupController::class, 'removeMember'])->name('groups.members.remove');
    Route::resource('/groups', GroupController::class);

    // Students
    Route::get('/students/search', [StudentController::class, 'search'])->name('students.search');
    Route::post('/students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])->name('students.toggle-status');
    Route::resource('/students', StudentController::class);

    // Staff (Masjid / Madrassa employees, used for salary expenses)
    Route::resource('/staff', \App\Http\Controllers\StaffController::class);

    // Box Locations
    Route::resource('/box-locations', BoxLocationController::class)->parameters(['box-locations' => 'boxLocation']);

    // Unified fund transaction form
    Route::get('/fund-transactions/create', [FundTransactionController::class, 'createUnified'])->name('fund-transactions.create-unified');
    // Fund listings by org
    Route::get('/fund-transactions/funds', [FundTransactionController::class, 'fundsList'])->name('fund-transactions.funds-list');

    // Fund Transactions - Masjid (keep for backward compat)
    Route::prefix('masjid')->name('masjid.')->group(function () {
        Route::get('/friday/create', [FundTransactionController::class, 'createMasjidFriday'])->name('friday.create');
        Route::get('/welfare/create', [FundTransactionController::class, 'createMasjidWelfare'])->name('welfare.create');
        Route::get('/box/create', [FundTransactionController::class, 'createMasjidBox'])->name('box.create');
        Route::get('/other/create', [FundTransactionController::class, 'createMasjidOther'])->name('other.create');
    });

    // Fund Transactions - Madrassa
    Route::prefix('madrassa')->name('madrassa.')->group(function () {
        Route::get('/welfare/create', [FundTransactionController::class, 'createMadrassaWelfare'])->name('welfare.create');
        Route::get('/box/create', [FundTransactionController::class, 'createMadrassaBox'])->name('box.create');
        Route::get('/other/create', [FundTransactionController::class, 'createMadrassaOther'])->name('other.create');
        Route::get('/ramadan/create', [FundTransactionController::class, 'createMadrassaRamadan'])->name('ramadan.create');
    });

    // Fund Transactions - General CRUD
    Route::post('/fund-transactions/{fundTransaction}/void', [FundTransactionController::class, 'void'])->name('fund-transactions.void');
    Route::post('/fund-transactions', [FundTransactionController::class, 'store'])->name('fund-transactions.store');
    Route::resource('/fund-transactions', FundTransactionController::class)->except(['create', 'store'])
        ->parameters(['fund-transactions' => 'fundTransaction']);

    // Student Fees
    Route::get('/student-fees/bulk', [StudentFeeController::class, 'bulkCreate'])->name('student-fees.bulk-create');
    Route::post('/student-fees/bulk', [StudentFeeController::class, 'bulkStore'])->name('student-fees.bulk-store');
    Route::resource('/student-fees', StudentFeeController::class)->parameters(['student-fees' => 'studentFee']);

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/masjid/monthly', [ReportController::class, 'masjidMonthly'])->name('masjid.monthly');
        Route::get('/masjid/monthly/pdf', [ReportController::class, 'masjidMonthlyPdf'])->name('masjid.monthly.pdf');
        Route::get('/masjid/yearly', [ReportController::class, 'masjidYearly'])->name('masjid.yearly');
        Route::get('/masjid/yearly/pdf', [ReportController::class, 'masjidYearlyPdf'])->name('masjid.yearly.pdf');
        Route::get('/madrassa/monthly', [ReportController::class, 'madrassaMonthly'])->name('madrassa.monthly');
        Route::get('/madrassa/monthly/pdf', [ReportController::class, 'madrassaMonthlyPdf'])->name('madrassa.monthly.pdf');
        Route::get('/madrassa/yearly', [ReportController::class, 'madrassaYearly'])->name('madrassa.yearly');
        Route::get('/madrassa/yearly/pdf', [ReportController::class, 'madrassaYearlyPdf'])->name('madrassa.yearly.pdf');
        Route::get('/persons/{person}', [ReportController::class, 'personReport'])->name('person');
        Route::get('/persons/{person}/pdf', [ReportController::class, 'personReportPdf'])->name('person.pdf');
        Route::get('/groups/{group}', [ReportController::class, 'groupReport'])->name('group');
        Route::get('/groups/{group}/pdf', [ReportController::class, 'groupReportPdf'])->name('group.pdf');
        Route::get('/users', [ReportController::class, 'userReport'])->name('user');
        Route::get('/users/pdf', [ReportController::class, 'userReportPdf'])->name('user.pdf');
        Route::get('/overall', [ReportController::class, 'overall'])->name('overall');
        Route::get('/overall/pdf', [ReportController::class, 'overallPdf'])->name('overall.pdf');
    });

    // Administration
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::resource('/users', UserController::class);

    // Audit Logs
    Route::resource('/audit-logs', AuditLogController::class)->only(['index', 'show'])
        ->parameters(['audit-logs' => 'auditLog']);

    // ── Mehfil / Events ───────────────────────────────────────────────────────
    Route::post('/mehfils/{mehfil}/donations',        [\App\Http\Controllers\MehfilController::class, 'addDonation'])->name('mehfils.donations.add');
    Route::delete('/mehfils/donations/{donation}',    [\App\Http\Controllers\MehfilController::class, 'deleteDonation'])->name('mehfils.donations.delete');
    Route::post('/mehfils/{mehfil}/expenses',         [\App\Http\Controllers\MehfilController::class, 'addExpense'])->name('mehfils.expenses.add');
    Route::delete('/mehfils/expenses/{expense}',      [\App\Http\Controllers\MehfilController::class, 'deleteExpense'])->name('mehfils.expenses.delete');
    Route::get('/mehfils/{mehfil}/pdf',               [\App\Http\Controllers\MehfilController::class, 'pdf'])->name('mehfils.pdf');
    Route::resource('/mehfils', \App\Http\Controllers\MehfilController::class);

    // ── Special Projects ──────────────────────────────────────────────────────
    Route::post('/special-projects/{specialProject}/fundings',       [\App\Http\Controllers\SpecialProjectController::class, 'addFunding'])->name('special-projects.fundings.add');
    Route::delete('/special-projects/fundings/{funding}',            [\App\Http\Controllers\SpecialProjectController::class, 'deleteFunding'])->name('special-projects.fundings.delete');
    Route::post('/special-projects/{specialProject}/expenses',        [\App\Http\Controllers\SpecialProjectController::class, 'addExpense'])->name('special-projects.expenses.add');
    Route::delete('/special-projects/expenses/{expense}',            [\App\Http\Controllers\SpecialProjectController::class, 'deleteExpense'])->name('special-projects.expenses.delete');
    Route::get('/special-projects/{specialProject}/pdf',             [\App\Http\Controllers\SpecialProjectController::class, 'pdf'])->name('special-projects.pdf');
    Route::resource('/special-projects', \App\Http\Controllers\SpecialProjectController::class)
        ->parameters(['special-projects' => 'specialProject']);

    // Expenses
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/',               [\App\Http\Controllers\ExpenseController::class, 'index'])->name('index');
        Route::get('/create',         [\App\Http\Controllers\ExpenseController::class, 'create'])->name('create');
        Route::post('/',              [\App\Http\Controllers\ExpenseController::class, 'store'])->name('store');
        // Attachment delete (before /{expense})
        Route::delete('/attachments/{attachment}', [\App\Http\Controllers\ExpenseController::class, 'deleteAttachment'])->name('attachments.delete');
        // Reports (must come before /{expense} to avoid conflict)
        Route::get('/reports/monthly',     [\App\Http\Controllers\ExpenseController::class, 'monthlyReport'])->name('reports.monthly');
        Route::get('/reports/monthly/pdf', [\App\Http\Controllers\ExpenseController::class, 'monthlyReportPdf'])->name('reports.monthly.pdf');
        Route::get('/reports/yearly',      [\App\Http\Controllers\ExpenseController::class, 'yearlyReport'])->name('reports.yearly');
        Route::get('/reports/yearly/pdf',  [\App\Http\Controllers\ExpenseController::class, 'yearlyReportPdf'])->name('reports.yearly.pdf');
        // CRUD (after all named routes)
        Route::get('/{expense}',      [\App\Http\Controllers\ExpenseController::class, 'show'])->name('show');
        Route::get('/{expense}/edit', [\App\Http\Controllers\ExpenseController::class, 'edit'])->name('edit');
        Route::put('/{expense}',      [\App\Http\Controllers\ExpenseController::class, 'update'])->name('update');
        Route::post('/{expense}/void',[\App\Http\Controllers\ExpenseController::class, 'void'])->name('void');
    });
});
