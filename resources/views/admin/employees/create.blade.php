@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Employee</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/employees">Employees</a></li>
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </div>
                </div>
                @include('flash::message')
                @if (count($errors))
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add Employee</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/employees/store" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Company_Id</label>
                                                <input type="text" class="form-control" name="company_id"
                                                       value="{{ old('company_id')}}"
                                                       placeholder="Company_Id" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Role_Id</label>
                                                <input type="text" class="form-control" name="role_id"
                                                       value="{{ old('role_id')}}"
                                                       placeholder="Role_Id" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Department_Id</label>
                                                <input type="text" class="form-control" name="department_id"
                                                       value="{{ old('department_id')}}"
                                                       placeholder="Department_Id" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Employee_Id</label>
                                                <input type="text" class="form-control" name="e_id"
                                                       value="{{ old('e_id')}}"
                                                       placeholder="Employee_Id" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Role</label>
                                                <input type="text" class="form-control" name="role"
                                                       value="{{ old('role')}}"
                                                       placeholder="Role" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Name</label>
                                                <input type="text" class="form-control" name="name"
                                                       value="{{ old('name')}}"
                                                       placeholder="Name" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Icon_Image</label>
                                                <input type="file" class="form-control" name="icon_image"
                                                       value="{{ old('icon_image')}}"
                                                       placeholder="Icon_Image" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Email</label>
                                                <input type="email" class="form-control" name="email"
                                                       value="{{ old('email')}}"
                                                       placeholder="Email ID" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Basic_Salary</label>
                                                <input type="number" class="form-control" name="basic_salary"
                                                       value="{{ old('basic_salary')}}"
                                                       placeholder="Basic_Salary" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Joining_Date</label>
                                                <input type="date" class="form-control" name="joining_date"
                                                       value="{{ old('joining_date')}}"
                                                       placeholder="Joining_Date" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Position</label>
                                                <input type="text" class="form-control" name="position"
                                                       value="{{ old('position')}}"
                                                       placeholder="Position" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Releving_Date</label>
                                                <input type="date" class="form-control" name="releving_date"
                                                       value="{{ old('releving_date')}}"
                                                       placeholder="Releving_Date" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Releving_Reason</label>
                                                <input type="text" class="form-control" name="releving_reason"
                                                       value="{{ old('releving_reason')}}"
                                                       placeholder="Releving_Reason" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Status</label>
                                                <div class="form-check">
                                                    <label class="custom-control custom-radio">
                                                        <input id="radio1" name="activated" type="radio" checked
                                                               class="custom-control-input" value="1">
                                                        <span class="custom-control-indicator"></span>
                                                        <span class="custom-control-description">Trainee</span>
                                                    </label>
                                                    <label class="custom-control custom-radio">
                                                        <input id="radio2" name="activated" type="radio"
                                                               class="custom-control-input" value="2">
                                                        <span class="custom-control-indicator"></span>
                                                        <span class="custom-control-description">OnRoll</span>
                                                    </label>
													<label class="custom-control custom-radio">
                                                        <input id="radio1" name="activated" type="radio" checked
                                                               class="custom-control-input" value="3">
                                                        <span class="custom-control-indicator"></span>
                                                        <span class="custom-control-description">Relived</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Present_Type</label>
                                                <input type="text" class="form-control" name="present_type"
                                                       value="{{ old('present_type')}}"
                                                       placeholder="Present_Type" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Causal_Leave</label>
                                                <input type="number" class="form-control" name="causal_leave"
                                                       value="{{ old('causal_leave')}}"
                                                       placeholder="Causal_Leave" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Leave_Panulty</label>
                                                <input type="text" class="form-control" name="leave_panulty"
                                                       value="{{ old('leave_panulty')}}"
                                                       placeholder="Leave_Panulty" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Shift_Id</label>
                                                <input type="text" class="form-control" name="shift_id"
                                                       value="{{ old('shift_id')}}"
                                                       placeholder="Shift_Id" required>
                                            </div>
                                        </div>
										
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" name="save" class="btn btn-success"><i class="fa fa-check"></i>
                                        Save
                                        </button>
                                        <button type="button" class="btn btn-inverse">Cancel</button>
										
                                    </div>
                                </form>
								
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
