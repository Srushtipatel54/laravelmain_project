@extends('admin.layouts.app')


@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">User</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/users">Users</a></li>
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
                                <h4 class="m-b-0 text-white">Edit User</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/users/update/{{$user['id']}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        <hr>
                                        <div class="row p-t-20">
                                            @if(count($roles)>0)
                                                @foreach($roles as $rawData)
                                                    <?php $selected_roles =
                                                        \Illuminate\Support\Facades\DB::table('role_user')
                                                            ->where('user_id', $user['id'])
                                                            ->where('role_id', $rawData['id'])
                                                            ->first();
															
														if(\Illuminate\Support\Facades\Auth::user()->role == "Admin")
															{
																if($rawData['name']== "company")
																{ ?>
																	<div class="col-sm-4">
																		<div class="card-permission">
																			<div class="form-group" id="role-checkbox">
																				<label class="control-label">{{$rawData['display_name']}}</label>
																				<input type="checkbox" name="roles[]"
																					   class="form-control"
																					   id="{{$rawData['display_name']}}"
																					   value="{{$rawData['id']}}"
																					    @if($selected_roles!=null) checked="checked" @endif>
																			</div>
																		</div>
																	</div>
															<?php } }
															if(\Illuminate\Support\Facades\Auth::user()->role == "Company")
															{
																if($rawData['name']== "manager"){ ?>
																	<div class="col-sm-4">
																		<div class="card-permission">
																			<div class="form-group" id="role-checkbox">
																				<label class="control-label">{{$rawData['display_name']}}</label>
																				<input type="checkbox" name="roles[]"
																					   class="form-control"
																					   id="{{$rawData['display_name']}}"
																					   value="{{$rawData['id']}}"
																					    @if($selected_roles!=null) checked="checked" @endif>
																			</div>
																		</div>
																	</div>
															<?php } } 
															if(\Illuminate\Support\Facades\Auth::user()->role == "Manager")
															{
																if($rawData['name']== "employee"){ ?>
																	<div class="col-sm-4">
																		<div class="card-permission">
																			<div class="form-group" id="role-checkbox">
																				<label class="control-label">{{$rawData['display_name']}}</label>
																				<input type="checkbox" name="roles[]"
																					   class="form-control"
																					   id="{{$rawData['display_name']}}"
																					   value="{{$rawData['id']}}"
																					    @if($selected_roles!=null) checked="checked" @endif>
																			</div>
																		</div>
																	</div>
															<?php } } ?>                                                 
													@endforeach
                                            @endif
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Name</label>
                                                    <input type="text" class="form-control" name="name"
                                                           value="{{$user['name'] }}"
                                                           placeholder="Name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                           value="{{ $user['email']}}"
                                                           placeholder="Email ID" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Password</label>
                                                    <input type="password" class="form-control" name="password"
                                                           placeholder="Password">
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Confirm Password</label>
                                                    <input type="password" class="form-control"
                                                           name="password_confirmation"
                                                           placeholder="Password">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Username</label>
                                                    <input type="text" class="form-control" name="username"
                                                           placeholder="Username" value="{{$user['username']}}"
                                                           required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Mobile Number</label>
                                                    <input type="number" class="form-control" name="mobile_no"
                                                           placeholder="Mobile Number" value="{{$user['mobile_no']}}"
                                                           required>
                                                </div>
                                            </div>                                          
             
                                            <script>
                                                $(document).ready(function () {
                                                    if ($('#Manager').is(":checked")) {
                                                        $('#child_executive').show();
                                                    } else {
                                                        $('#child_executive').hide();
                                                    }
                                                    $('.form-control').click(function () {
                                                        if ($('#Manager').is(":checked")) {
                                                            $('#child_executive').show();
                                                        } else {
                                                            $('#child_executive').hide();
                                                        }
                                                    })
                                                });
                                            </script>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Status</label>
                                                    <div class="form-check">
                                                        <label class="custom-control custom-radio">
                                                            <input id="radio1" name="activated" type="radio"
                                                                   class="custom-control-input"
                                                                   value="1" {{($user['activated']=='1')?'checked':''}}>
                                                            <span class="custom-control-indicator"></span>
                                                            <span class="custom-control-description">Active</span>
                                                        </label>
                                                        <label class="custom-control custom-radio">
                                                            <input id="radio2" name="activated" type="radio"
                                                                   class="custom-control-input"
                                                                   value="0" {{($user['activated']=='0')?'checked':''}}>
                                                            <span class="custom-control-indicator"></span>
                                                            <span class="custom-control-description">Not Active</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update
                                        </button>
                                        <a type="button" href="{{url('/admin/users')}}" class="btn btn-inverse">Back</a>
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
