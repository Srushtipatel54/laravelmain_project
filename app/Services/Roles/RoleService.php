<?php

namespace App\Services\Roles;

use App;
use Hash;
use Auth;
use App\Repositories\Contracts\RoleRepository;
use App\Repositories\Contracts\PermissionRepository;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;


class RoleService
{
    private $roleRepository, $permissionRepository;
    function __construct(RoleRepository $roleRepository, PermissionRepository $permissionRepository)
    {
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
    }
    public function index()
    {
        $this->roleRepository->pushCriteria(app('Prettus\Repository\Criteria\RequestCriteria'));
        $roles = $this->roleRepository->with('permissions')->all();

        //pagination
        $roles = Pagination::pagination($roles);
        return $roles;
    }
    public function store($request)
    {
        $this->roleRepository->create($request);
    }
    public function show($id)
    {
        return $this->roleRepository->find($id);
    }
    public function findById($id)
    {
        return $this->roleRepository->find($id);
    }
    public function update($request, $id)
    {
        $this->roleRepository->update($request, $id);
    }
    public function destroy($id)
    {
        $this->roleRepository->delete($id);
    }
    public function findAllPermission()
    {
        return $this->permissionRepository->all();
    }
    public function findPermissionByRoleId($role_id)
    {
        $role_permission = $this->roleRepository->with('permissions')->find($role_id);
        return $role_permission->permissions->pluck('name')->toArray();
    }
    public function store_permission($role_id)
    {
        DB::table('permission_role')->where('role_id', $role_id)->delete();
        $role = $this->findById($role_id);

        if (isset($_POST['name'])) {
            $permissions = $_POST['name'];
            foreach ($permissions as $permission) {
                $role->attachPermission($permission);
            }
        }
    }
}
