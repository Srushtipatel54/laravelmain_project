<?php

namespace App\Http\Middleware;

use App\Repositories\Entities\Permission;
use Closure;
use Auth;


class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user()->id;

            $permissions = Permission::join('permission_roles', 'permission_roles.permission_id', '=', 'permissions.id')
                ->join('roles', 'roles.id', '=', 'permission_roles.role_id')
                ->join('role_users', 'role_users.role_id', '=', 'roles.id')
                ->where('role_users.user_id', $user)
                ->select('permissions.name')
                ->get();

            $permission_list = $permissions->pluck('name')->toArray();
            redirect('check_permission')->with('permission', $permission_list);
        }

        return $next($request);
    }
}
