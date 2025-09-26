<?php

namespace App\Services\Employees;

use App\Repositories\Contracts\EmployeesRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class EmployeeService
{

    private $employeeRepository;

    function __construct( EmployeesRepository $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }
	
	public function store($request)
	{
		
		$data = array(
					'company_id' =>$request['company_id'],
					'role_id' =>$request['role_id'],
					'department_id' =>$request['department_id'],
					'e_id' =>$request['e_id'],
					'role' =>$request['role'],
					'name' =>$request['name'],
					'icon_image' =>$request['icon_image'],
					'email' =>$request['email'],
					'basic_salary' =>$request['basic_salary'],
					'joining_date' =>$request['joining_date'],
					'position' =>$request['position'],
					'releving_reason' =>$request['releving_reason'],
					'releving_date' =>$request['releving_date'],
					'present_type' =>$request['present_type'],
					'causal_leave' =>$request['causal_leave'],				
					'shift_id' =>$request['shift_id'],
					);
		$this->employeeRepository->create($data);			
		
	}
	public function listEmployee()
	{
		$listEmployee = $this->employeeRepository->all();
		return $listEmployee;
	}
	
	public function getEmployeeById($employeeId)
    {
        return $this->employeeRepository->find($employeeId);
    }
	
	public function update($request, $id)
    {
       // print_r($request);
		//exit;
           
            $data=$this->employeeRepository->update($request, $id);
            return 'employee Updated.';

        
	}
   public function destroy($id)
  {
    $this->employeeRepository->delete($id);
    return;
 }
}
