<?php

namespace App\Services\Users;

use App\Repositories\Contracts\UserRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use App\Validators\UserValidator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class UserService
{

    private $validator, $userRepository;

    function __construct(UserValidator $userValidator, UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
        $this->validator = $userValidator;
    }

    public function findAllUser()
    {
        $this->userRepository->with('roles')->pushCriteria(app('Prettus\Repository\Criteria\RequestCriteria'));
        $users = $this->userRepository->findWhere(['deleted_at' => null]);
        // pagination
        $users = Pagination::pagination($users);
        return $users;
    }
	
	public function findAdmin()
    {
        $users = $this->userRepository->findWhere(['role' => "Admin"]);
        return $users;
    }

	public function findCompanyUser()
    {
		
        $users =$this->userRepository->findWhere(['role' => "Company"]);
        return $users;
    }
	
	public function findCompanyManagerUser()
    {
		$array = array('role' => "Manager",
						'company_id' => \Illuminate\Support\Facades\Auth::user()->company_id,);
        $users = $this->userRepository->findWhere($array);      
	   return $users;
    }
	
	public function findCompanyManagerEmpUser()
    {
		$array = array('role' => "Employee",
						'company_id' => \Illuminate\Support\Facades\Auth::user()->company_id,);
        $users = $this->userRepository->findWhere($array);      
	   return $users;
    }
	
    public function registerUser($request)
    {
        $validator = Validator::make($request,[
            'name' => 'required',
            'email' =>  'required|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);
        if($validator->fails()){
            $response = [
                'success' =>false,
                'msg' =>$validator
            ];
            return $response;
//          return redirect()->back()->withInput()->withErrors($validator);
        }else{
        try {
            $this->validator->with($request)->passesOrFail(ValidatorInterface::RULE_CREATE);
            $request['password'] = Hash::make($request['password']);
            $request['activated'] = true;
          
			$user = $this->userRepository->create($request);
			
			
			
            //add assigned roles to the role_user table
            if (isset($request['roles'])) {
                $roles = $request['roles'];
				
                foreach ($roles as $role) {
                    if ($role == 1) {
                        $role_in_user_table = 'Admin';
						$company_id = 0;						
						
                    }elseif ($role == 2) {
                        $role_in_user_table = 'Manager';
						$company_id = \Illuminate\Support\Facades\Auth::user()->company_id;
						
                    }elseif ($role == 3) {
                        $role_in_user_table = 'Employee';
						$company_id = \Illuminate\Support\Facades\Auth::user()->company_id;
						
                    }elseif ($role == 4) {
                        $role_in_user_table = 'Company';
						$company_id = $request['company_id'];						
                    }				
                    $user->roles()->attach($role);
					$data = array('role' => $role_in_user_table,'company_id' => $company_id);                   
                }
				 $this->userRepository->update($data,$user['id']);
            }


            //send credential through mail
//            if (isset($request['password'])) {
//                $this->activationService->sendPasswordMail($user);
//                $request['activated'] = true;
//                $password = Hash::make($request['password']);
//                $user->update(['password' => $password]);
//            }
            $response =[
                'success' => 'true',
                'data' => $user
            ];
        } catch (ValidatorException $e) {
            $response =[
                'success' => 'false',
                'msg' =>$e->getMessage()
            ];
        }
            return $response;
        }

    }

    public function getUserById($userId)
    {
        return $this->userRepository->find($userId);
    }

    public function updateUser($request, $id)
    {
        try {
//            dd($request);

            //update roles of user
            DB::table('role_user')->where('user_id', $id)->delete();
            $user = $this->userRepository->find($id);
            if (isset($request['roles'])) {
                $roles = $request['roles'];
                foreach ($roles as $role) {
                    if ($role == 1) {
                        $request['role'] = 'Admin';
                    } elseif ($role == 2) {
                        $request['role'] = 'Manager';                        
                    } elseif ($role == 3) {
                        $request['role'] = 'Employee';                     
                    }elseif ($role == 4) {
                        $request['role'] = 'Company';                       
					}
                    $user->roles()->attach($role);
                }
            }
            if (!empty($request['password']) && !empty($request['password']) &&$request['password'] == $request['password_confirmation']) {
                $request['password'] = \Illuminate\Support\Facades\Hash::make($request['password']);
            } else {
                $request['password'] = $user['password'];
            }         

            //update other data
            $this->validator->with($request)->passesOrFail(ValidatorInterface::RULE_UPDATE);
            $data=$this->userRepository->update($request, $id);
            return 'User Updated.';

        } catch (ValidatorException $e) {
            return redirect()->back()->withErrors($e->getMessageBag())->withInput();
        }
}
public
function deleteUser($id)
{
    $this->userRepository->delete($id);
    return;
}

}
