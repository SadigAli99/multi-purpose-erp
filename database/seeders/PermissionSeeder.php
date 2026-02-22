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
        Permission::findOrCreate('User.List', 'Users');
        Permission::findOrCreate('User.Create', 'Users');
        Permission::findOrCreate('User.Edit', 'Users');
        Permission::findOrCreate('User.Delete', 'Users');
    }
}
