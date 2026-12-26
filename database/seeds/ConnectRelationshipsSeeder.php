<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use jeremykenedy\LaravelRoles\Models\Permission;
use jeremykenedy\LaravelRoles\Models\Role;

class ConnectRelationshipsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::where('slug', '=', 'admin')->first();
        $staffRole = Role::where('slug', '=', 'staff')->first();

        if ($adminRole !== null) {
            foreach (Permission::all() as $permission) {
                $this->attachOnce($adminRole, $permission);
            }
        }

        if ($staffRole !== null) {
            $staffPermissions = Permission::whereIn('slug', [
                'view.users', 'create.users', 'edit.users', 'user.management',
            ])->get();

            foreach ($staffPermissions as $permission) {
                $this->attachOnce($staffRole, $permission);
            }
        }
    }

    /**
     * Attach a permission to a role only when the pivot row does not exist yet.
     *
     * @param Role       $role
     * @param Permission $permission
     *
     * @return void
     */
    private function attachOnce(Role $role, Permission $permission)
    {
        $exists = DB::table('permission_role')
            ->where('role_id', $role->id)
            ->where('permission_id', $permission->id)
            ->exists();

        if (!$exists) {
            $role->attachPermission($permission);
        }
    }
}
