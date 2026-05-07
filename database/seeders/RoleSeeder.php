<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'name' => 'admin', 'description' => 'Administrator with full access'],
            ['id' => 2, 'name' => 'staff', 'description' => 'Staff member with limited access'],
            ['id' => 3, 'name' => 'customer', 'description' => 'Regular customer'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['id' => $role['id']], $role);
        }
    }
}
