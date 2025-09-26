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
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
                @include('flash::message')
                @if (count($errors))
                    <div class="alert alert-danger">
                        <ul>

                            @foreach($errors->all() as $error)


                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>
                    </div>
                @endif
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Edit Employee</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/employees/update/{{$employee['id']}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        <hr>
                                        <div class="row p-t-20">
                                         
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Role</label>
                                                    <input type="text" class="form-control" name="role"
                                                           value="{{$employee['role'] }}"
                                                           placeholder="Name" required>
                                                </div>
                                            </div>
											<div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Name</label>
                                                    <input type="text" class="form-control" name="name"
                                                           value="{{$employee['name'] }}"
                                                           placeholder="Name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                           value="{{ $employee['email']}}"
                                                           placeholder="Email ID" required>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Basic_Salary</label>
                                                <input type="number" class="form-control" name="basic_salary"
                                                       value="{{$employee['basic_salary']}}"
                                                       placeholder="Basic_Salary" required>
                                            </div>
											</div>
											<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Joining_Date</label>
                                                <input type="date" class="form-control" name="joining_date"
                                                       value="{{ $employee['joining_date']}}"
                                                       placeholder="Joining_Date" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Position</label>
                                                <input type="text" class="form-control" name="position"
                                                       value="{{ $employee['position'] }}"
                                                       placeholder="Position" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Releving_Date</label>
                                                <input type="date" class="form-control" name="releving_date"
                                                       value="{{ $employee['releving_date'] }}"
                                                       placeholder="Releving_Date" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Releving_Reason</label>
                                                <input type="text" class="form-control" name="releving_reason"
                                                       value="{{ $employee['releving_reason']}}"
                                                       placeholder="Releving_Reason" required>
                                            </div>
                                        </div>
										
                                       
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update
                                        </button>
                                        <a type="button" href="{{url ('/admin/employees')}}" class="btn btn-inverse">Back</a>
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
