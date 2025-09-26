<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Http\Requests;
use Prettus\Validator\Contracts\ValidatorInterface;
use App\Services\Employees\EmployeeService;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Requests\EmployeesCreateRequest;
use App\Http\Requests\EmployeesUpdateRequest;
use App\Repositories\Contracts\EmployeesRepository;
use App\Validators\EmployeesValidator;

class EmployeesController extends Controller
{
    
    protected $employeeService;
    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

	public function create()
	{
		return view('admin.employees.create');
	}
	public function store(Request $request)
	{
		$employees =  $this->employeeService->store($request->all());
		
       
           flash()->success('Employee Created.');
           return redirect('/admin/employees');
	}
	public function listEmployee()
	{
		$employees = $this->employeeService->listEmployee();
		return view('admin.employees.employees',compact('employees'));
	}
	public function destroy($id)
    {
        $this->employeeService->destroy($id);
        flash('Employee Deleted.')->success();
		return redirect()->back();
        //return view('admin.employees.employees',compact('employees'));
    }
	public function edit($id)
    {
        $employee = $this->employeeService->getEmployeeById($id);
        return view('admin.employees.edit', compact('employee'));
    }
	
	public function update(Request $request, $id)
    {
        $msg = $this->employeeService->update($request->all(), $id);
        return redirect('/admin/employees');
    }
}
