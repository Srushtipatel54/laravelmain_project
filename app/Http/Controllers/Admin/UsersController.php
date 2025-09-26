<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserUpdateRequest;
use App\Services\Roles\RoleService;
use App\Services\Users\UserService;
use App\Services\Companies\CompanieService;
use App\Http\Requests\UserCreateRequest;
use phpseclib\Crypt\Hash;


class UsersController extends Controller
{
    private $roleService, $userService, $companieService;

    function __construct(UserService $userService, RoleService $roleService,CompanieService $companieService)
    {
        $this->userService = $userService;
        $this->roleService = $roleService;
		$this->companieService = $companieService;
    }

    public function index()
    {
		
		if(\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'super_admin')
		{
			$users = $this->userService->findCompanyUser();
			return view('admin.users.users', compact('users'));
		}
		
		if(\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'company')
		{
			$users = $this->userService->findCompanyManagerUser();
		}
		
		if(\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'manager'){
			 $users = $this->userService->findCompanyManagerEmpUser();
		}		
        return view('admin.users.users', compact('users'));
    }

    public function create()
    {
		$hide=0;
		if (\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'super_admin') 
		{
			$hide = 1;
		}
		else
		{
			$hide = 0;
		}
        $roles = $this->roleService->index();
		$company = $this->companieService->findAll();
        return view('admin.users.create', compact('roles','company','hide'));
    }

    public function store(UserCreateRequest $request)
    {
       $user =  $this->userService->registerUser($request->all());
       if($user['success'] == true){
           flash()->success('User Created.');
           return redirect('/admin/users');
       }else{
           return redirect()->back()->withErrors($user['msg'])->withInput();
       }

    }

    public function show($id)
    {
        $user = $this->userService->getUserById($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $roles = $this->roleService->index();
        $user = $this->userService->getUserById($id);
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $msg = $this->userService->updateUser($request->all(), $id);
        flash($msg)->success();
        return redirect('/admin/users');
    }

    public function destroy($id)
    {
        $this->userService->deleteUser($id);
        flash('User Deleted.')->success();
        return redirect()->back();
    }

}
