<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Permission_role;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function list()
    {

        $PermissionRole = Permission_role::getPermission('role', Auth::user()->role_id);
        if (empty($PermissionRole)) {
            abort(404);
        }
        $data['PermissionAdd'] = Permission_role::getPermission('add-role', Auth::user()->role_id);
        $data['PermissionEdit'] = Permission_role::getPermission('edit-role', Auth::user()->role_id);
        $data['PermissionDelete'] = Permission_role::getPermission('delete-role', Auth::user()->role_id);

        $data['getRecord'] = Role::getRecord();
        return view('panel.role.list', $data);
    }
    public function add()
    {
        $PermissionRole = Permission_role::getPermission('add-role', Auth::user()->role_id);
        if (empty($PermissionRole)) {
            abort(404);
        }
        // $getPermission = Permission::getRecord();
        // dd($getPermission);
        //These two lines below is for getting Permissiondata
        $getPermission = Permission::getRecord();
        $data['getPermission'] = $getPermission;
        return view('panel.role.add', $data);
    }
    public function insert(Request $request)
    {
        $PermissionRole = Permission_role::getPermission('add-role', Auth::user()->role_id);
        if (empty($PermissionRole)) {
            abort(404);
        }

        // return dd($request->all());
        $save = new Role;
        $save->name = $request->name;
        $save->save();

        //This line below is for inserting ID ie permission_id in the permission_role table
        Permission_role::InsertUpdateRecord($request->permission_id, $save->id);

        return redirect('/panel/role')->with('success', 'Role created successfully');
    }
    public function edit($id)
    {

        $PermissionRole = Permission_role::getPermission('edit-role', Auth::user()->role_id);
        if (empty($PermissionRole)) {
            abort(404);
        }

        $data['getRecord'] = Role::getMoja($id);
        //These two lines below are for getting permission and permission and role

        // $getPermission = Permission::getRecord();
        // $data['getPermission'] = $getPermission;
        $data['getPermission'] = Permission::getRecord();
        $data['getRolePermission'] = Permission_role::getRolePermission($id);
        // dd($data['getRolePermission']);
        return view('panel.role.edit', $data);
    }
    public function update($id, Request $request)
    {
        $PermissionRole = Permission_role::getPermission('edit-role', Auth::user()->role_id);
        if (empty($PermissionRole)) {
            abort(404);
        }

        $save = Role::getMoja($id);
        $save->name = $request->name;
        $save->save();

        //This one line below is for inserting data into Permission_roles table through its model
        Permission_role::InsertUpdateRecord($request->permission_id, $save->id);

        return redirect('/panel/role')->with('success', 'Role updated successfully');
    }
    public function delete($id)
    {
        $PermissionRole = Permission_role::getPermission('delete-role', Auth::user()->role_id);
        if (empty($PermissionRole)) {
            abort(404);
        }

        $save = Role::getMoja($id);
        $save->delete();
        return redirect('/panel/role')->with('success', 'Role deleted successfully');
    }
}
