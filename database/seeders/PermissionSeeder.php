<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            //************* user ********//
            'admin.dashbord',
            //************* user ********//
            'user.dashbord',
            'email.send',
            'user.index',
            'user.create',
            'user.store',
            'user.show',
            'user.edit',
            'user.update',
            'user.destroy',

            //************* department ********//
            'department.index',
            'department.create',
            'department.store',
            'department.edit',
            'department.update',
            'department.destroy',

            //************* designation ********//
            'designation.index',
            'designation.create',
            'designation.store',
            'designation.edit',
            'designation.update',
            'designation.destroy',

            //************** roles ************//
            'role.index',
            'role.create',
            'role.store',
            'role.edit',
            'role.update',
            'role.destroy'
        ];

        //***************** Admin-Role ****************//
        $adminrole = Role::updateOrcreate(['name' => "admin"]);
        $adminuser = User::updateOrCreate([
            "first_name" => "admin",
            "last_name" => "hrms",
            "email" => "admin@hrms.com",
            'password' => Hash::make('123123'),
        ]);

        foreach ($permissions as $per) {
            Permission::updateOrCreate([
                'name' => $per,
                'guard_name' => 'web',
            ]);
        }

        $permission = Permission::all();
        $adminrole->syncPermissions($permission);
        $adminuser->assignRole($adminrole);


        //***************** User-Role ****************//
        $userrole = Role::updateOrCreate(['name' => "user"]);
        $userrole->syncPermissions([
            'user.dashbord',
            'user.show'
        ]);
    }
}
