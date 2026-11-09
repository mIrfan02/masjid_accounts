<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DefaultAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@masjid.local'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@masjid.local',
                'phone' => '03001234567',
                'password' => Hash::make('admin123'),
                'is_active' => true,
            ]
        );
        $admin->assignRole('super-admin');
    }
}
