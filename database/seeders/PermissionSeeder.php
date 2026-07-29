<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actions = [
            ['id' => 1, 'group' => '1', 'name' => 'View Dashboard'],
            ['id' => 2, 'group' => '2', 'name' => 'View Cashier'],
            ['id' => 3, 'group' => '2', 'name' => 'View Role Management'],
            ['id' => 4, 'group' => '2', 'name' => 'View User Management'],
            ['id' => 5, 'group' => '5', 'name' => 'View Item Category'],
            ['id' => 6, 'group' => '6', 'name' => 'View Item'],
            ['id' => 7, 'group' => '7', 'name' => 'View Service Category'],
            ['id' => 8, 'group' => '8', 'name' => 'View Service'],
            ['id' => 9, 'group' => '9', 'name' => 'View Mechanic'],
            ['id' => 10, 'group' => '11', 'name' => 'View Vendor'],
            ['id' => 11, 'group' => '12', 'name' => 'View Transaction'],
            ['id' => 12, 'group' => '13', 'name' => 'View Purchase'],
            ['id' => 13, 'group' => '14', 'name' => 'View Stock Out'],
            ['id' => 14, 'group' => '15', 'name' => 'View Wage'],
            ['id' => 15, 'group' => '16', 'name' => 'View Report'],
            ['id' => 16, 'group' => '17', 'name' => 'View Profile'],
            ['id' => 17, 'group' => '18', 'name' => 'View Report Period'],
        ];

        foreach ($actions as $act) {
            Permission::updateOrCreate(
                ['id' => $act['id']],
                ['name' => $act['name'], 'group' => $act['group']]
            );
        }
    }
}
