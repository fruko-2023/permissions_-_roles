<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission_role extends Model
{
    static public function InsertUpdateRecord($permission_ids, $role_id)
    {
        Permission_role::where('role_id', '=', $role_id)->delete();
        foreach ($permission_ids as $permission_id) {
            $save = new Permission_role;
            $save->permission_id = $permission_id;
            $save->role_id = $role_id;
            $save->save();
        }
    }
    static public function getRolePermission($role_id)
    {
        return Permission_role::where('role_id', '=', $role_id)->get();
    }
    static public function getPermission($slug, $role_id)
    {
        return Permission_role::select('permission_roles.id')
            ->join('permissions', 'permissions.id', '=', 'permission_roles.permission_id')
            ->where('permission_roles.role_id', '=', $role_id)
            ->where('permissions.slug', '=', $slug)
            ->count();

        //             The function checks if a specific role has a specific permission.

        // It looks in the permission_roles table and returns how many times a permission (identified by slug) is assigned to a role (role_id).

        // If it returns 1 → The role has that permission.

        // If it returns 0 → The role does NOT have that permission.

        // Breakdown:

        // It joins permission_roles with permissions

        // It filters by: the role ID and the permission slug Then it counts the matching records.
    }
}
