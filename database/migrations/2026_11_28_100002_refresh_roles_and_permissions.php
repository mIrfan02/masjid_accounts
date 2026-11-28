<?php

use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Database\Migrations\Migration;

// Adds the new permissions (expenses, events, special access, ...) and resets the roles,
// so a deploy only needs `php artisan migrate`.
return new class extends Migration
{
    public function up(): void
    {
        (new RolesAndPermissionsSeeder())->run();
    }

    public function down(): void
    {
        // Permissions are left in place
    }
};
