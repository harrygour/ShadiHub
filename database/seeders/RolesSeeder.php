<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [

            [

                'name' => 'Super Admin',

                'slug' => 'super-admin',

                'description' => 'System Owner'

            ],

            [

                'name' => 'Admin',

                'slug' => 'admin',

                'description' => 'Administrator'

            ],

            [

                'name' => 'Vendor',

                'slug' => 'vendor',

                'description' => 'Vendor'

            ],

            [

                'name' => 'Vendor Staff',

                'slug' => 'vendor-staff',

                'description' => 'Vendor Staff'

            ],

            [

                'name' => 'Customer',

                'slug' => 'customer',

                'description' => 'Customer'

            ]

        ];

        foreach ($roles as $role) {

            Role::updateOrCreate(

                ['slug' => $role['slug']],

                $role

            );

        }
    }
}