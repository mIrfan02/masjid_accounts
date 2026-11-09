<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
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
            // Box Locations
            'view box_locations', 'create box_locations', 'edit box_locations', 'delete box_locations',
            // Fund Transactions
            'view fund_transactions', 'create fund_transactions', 'edit fund_transactions', 'delete fund_transactions', 'void fund_transactions',
            // Student Fees
            'view student_fees', 'create student_fees', 'edit student_fees',
            // Reports
            'view reports', 'export reports',
            // Admin
            'view users', 'create users', 'edit users', 'delete users',
            'view roles', 'manage roles',
            'view audit_logs',
            // Dashboard
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Super Admin - all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'view dashboard',
            'view persons', 'create persons', 'edit persons',
            'view groups', 'create groups', 'edit groups',
            'view students', 'create students', 'edit students',
            'view box_locations', 'create box_locations', 'edit box_locations',
            'view fund_transactions', 'create fund_transactions', 'edit fund_transactions', 'void fund_transactions',
            'view student_fees', 'create student_fees', 'edit student_fees',
            'view reports', 'export reports',
        ]);

        // Data Entry User
        $dataEntry = Role::firstOrCreate(['name' => 'data-entry']);
        $dataEntry->givePermissionTo([
            'view dashboard',
            'view persons', 'create persons', 'edit persons',
            'view groups',
            'view students',
            'view fund_transactions', 'create fund_transactions', 'edit fund_transactions',
            'view student_fees', 'create student_fees', 'edit student_fees',
        ]);

        // Report Viewer
        $reportViewer = Role::firstOrCreate(['name' => 'report-viewer']);
        $reportViewer->givePermissionTo([
            'view dashboard',
            'view reports', 'export reports',
        ]);
    }
}
