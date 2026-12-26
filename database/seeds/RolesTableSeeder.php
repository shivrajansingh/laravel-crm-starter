<?php

use Illuminate\Database\Seeder;
use jeremykenedy\LaravelRoles\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            [
                'name'        => 'Admin',
                'slug'        => 'admin',
                'description' => 'Full access to every area of the CRM',
                'level'       => 5,
            ],
            [
                'name'        => 'Staff',
                'slug'        => 'staff',
                'description' => 'Manages clients, documents and employee records',
                'level'       => 3,
            ],
            [
                'name'        => 'Carer',
                'slug'        => 'carer',
                'description' => 'Employee who can view and complete their own reviews',
                'level'       => 2,
            ],
            [
                'name'        => 'User',
                'slug'        => 'user',
                'description' => 'Standard authenticated user',
                'level'       => 1,
            ],
            [
                'name'        => 'Unverified',
                'slug'        => 'unverified',
                'description' => 'Registered user waiting for email activation',
                'level'       => 0,
            ],
        ];

        foreach ($roles as $role) {
            if (Role::where('slug', '=', $role['slug'])->first() === null) {
                Role::create($role);
            }
        }
    }
}
