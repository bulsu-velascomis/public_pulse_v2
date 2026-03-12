<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                "name" => "Admin",
                "access_permission" =>
                    "Dashboard,User Management,Survey Management,Report Management,Masterlist Management,Roles,Charging,Survey Forms,Create Survey,All Responses",
                "is_read_only" => false,
            ],
            [
                "name" => "User",
                "access_permission" =>
                    "Account Management,View Response,Dashboard,Survey Forms,Survey Management",
                "is_read_only" => false,
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
