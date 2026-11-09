<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Group;

class GroupsSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            ['name' => 'Welfare Group', 'description' => 'Members who contribute to welfare fund for both Masjid and Madrassa', 'is_active' => true],
        ];

        foreach ($groups as $group) {
            Group::firstOrCreate(['name' => $group['name']], $group);
        }
    }
}
