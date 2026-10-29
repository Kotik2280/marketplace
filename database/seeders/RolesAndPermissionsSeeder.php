<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!Role::where("name", "admin")->exists()) {
            $adminRole = Role::create(["name" => "admin"]);
        }
        if (!Role::where("name", "moderator")->exists()) {
            $moderatorRole = Role::create(["name" => "moderator"]);
        }

        Permission::create(["name" => "update product"]);
        Permission::create(["name" => "delete product"]);

        Permission::create(["name" => "create pick-up point"]);
        Permission::create(["name" => "update pick-up point"]);
        Permission::create(["name" => "delete pick-up point"]);

        $moderatorRole->givePermissionTo(["update product", "delete product"]);
        $adminRole->givePermissionTo(["create pick-up point", "update pick-up point", "delete pick-up point"]);
    }
}
