<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * Safe to run again at any time: creates missing permissions and resets each role to the list below.
 * Extra permissions granted to individual users (special access) are not touched.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Sensitive permissions. Only the super admin has them by default and can grant them
     * to individual users from the user edit page ("Special access").
     */
    public const SPECIAL_ACCESS = [
        'view overall_report' => 'Overall Report',
        'view fee_history'    => 'Student full fee record',
        'view yearly_reports' => 'Yearly reports / annual audit',
        'view secret_donors'  => 'Real names of secret donors',
        'view previous_years' => 'Records of previous years',
    ];

    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // People
            'view persons', 'create persons', 'edit persons', 'delete persons',
            // Groups
            'view groups', 'create groups', 'edit groups', 'delete groups',
            // Students
            'view students', 'create students', 'edit students', 'delete students',
            // Staff
            'manage staff',
            // Box Locations
            'view box_locations', 'create box_locations', 'edit box_locations', 'delete box_locations',
            // Fund Transactions
            'view fund_transactions', 'create fund_transactions', 'edit fund_transactions', 'delete fund_transactions', 'void fund_transactions',
            // Student Fees
            'view student_fees', 'create student_fees', 'edit student_fees',
            // Expenses
            'view expenses', 'create expenses', 'edit expenses', 'void expenses',
            // Mehfil / events and special projects
            'view events', 'manage events',
            'view projects', 'manage projects',
            // Reports
            'view reports', 'export reports',
            // Admin
            'view users', 'create users', 'edit users', 'delete users',
            'view roles', 'manage roles',
            'view audit_logs',
            // Dashboard
            'view dashboard',
            // Special access
            ...array_keys(self::SPECIAL_ACCESS),
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Super Admin - everything
        Role::firstOrCreate(['name' => 'super-admin'])->syncPermissions(Permission::all());

        // Admin - runs the system day to day, but no user management and no special access
        Role::firstOrCreate(['name' => 'admin'])->syncPermissions([
            'view dashboard',
            'view persons', 'create persons', 'edit persons',
            'view groups', 'create groups', 'edit groups',
            'view students', 'create students', 'edit students',
            'manage staff',
            'view box_locations', 'create box_locations', 'edit box_locations',
            'view fund_transactions', 'create fund_transactions', 'edit fund_transactions', 'void fund_transactions',
            'view student_fees', 'create student_fees', 'edit student_fees',
            'view expenses', 'create expenses', 'edit expenses', 'void expenses',
            'view events', 'manage events', 'view projects', 'manage projects',
            'view reports', 'export reports',
            'view previous_years',
        ]);

        // Data Entry / Accountant - enters records for the current year only
        Role::firstOrCreate(['name' => 'data-entry'])->syncPermissions([
            'view dashboard',
            'view persons', 'create persons', 'edit persons',
            'view groups',
            'view students',
            'view box_locations',
            'view fund_transactions', 'create fund_transactions', 'edit fund_transactions',
            'view student_fees', 'create student_fees', 'edit student_fees',
            'view expenses', 'create expenses',
            'view events', 'view projects',
        ]);

        // Report Viewer
        Role::firstOrCreate(['name' => 'report-viewer'])->syncPermissions([
            'view dashboard',
            'view reports', 'export reports',
            'view previous_years',
        ]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
