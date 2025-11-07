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
}
