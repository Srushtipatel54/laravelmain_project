<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Roles\RoleService;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    private $roleService;

    function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index()
    {
        $roles = $this->roleService->index();
        return view('admin.roles.roles', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {

        $this->roleService->store($request->all());

        flash('Role created')->success();
        return redirect('/admin/roles');
    }

    public function show($id)
    {
        $role = $this->roleService->show($id);
        return view('roles.show', compact('role'));
    }

    public function edit($id)
    {
        $role = $this->roleService->findById($id);
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $this->roleService->update($request->all(), $id);
        flash('Role updated.')->success();
        return redirect('/admin/roles');
    }
    public function destroy($id)
    {
        $this->roleService->destroy($id);
        flash('Role Deleted.')->success();
        return redirect()->back();
    }
    public function give_permission($id)
    {
        $permission = $this->roleService->findAllPermission();
        $role_permission = $this->roleService->findPermissionByRoleId($id);
        return view('admin.roles.permissions', compact('id', 'permission', 'role_permission'));
    }
    public function store_permission($id)
    {
        $this->roleService->store_permission($id);
        flash('Permission Updated.')->success();
        return redirect('/admin/roles');
    }
}
