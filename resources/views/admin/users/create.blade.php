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
                                <h4 class="m-b-0 text-white">Add User</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/users/store" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        <hr>
                                        <div class="col-md-12">
                                            <div class="form-group">
											@if($hide == 1)
                                                <label class="control-label">Select Company</label>
												@if(count($company)>0)
                                           		<select id = "company_id" name = "company_id">
													<option value = "">---Select Company---</option>
													 @foreach($company as $rawData)
													<option value = "{{$rawData['id']}}">{{$rawData['title']}}</option>
													  @endforeach
												</select><br>
												@endif
											@endif
												<label class="control-label">Asign Role:</label>
												@if(count($roles)>0)
													 @foreach($roles as $rawData)						
													<?php  
													if(\Illuminate\Support\Facades\Auth::user()->role == "Admin")
													{
														if($rawData['name']== "company"){ ?>
															<div class="col-sm-4">
																<div class="card-permission">
																	<div class="form-group" id="role-checkbox">
																		<label class="control-label">{{$rawData['display_name']}}</label>
																		<input type="checkbox" name="roles[]"
																			   class="form-control"
																			   id="{{$rawData['display_name']}}"
																			   value="{{$rawData['id']}}">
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
																					   value="{{$rawData['id']}}">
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
																					   value="{{$rawData['id']}}">
																			</div>
																		</div>
																	</div>
															<?php } } ?>
															@endforeach
                                                    @endif
                                                </div>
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
                                                <label class="control-label">Email</label>
                                                <input type="email" class="form-control" name="email"
                                                       value="{{ old('email')}}"
                                                       placeholder="Email ID" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Password</label>
                                                <input type="password" class="form-control" name="password"
                                                       placeholder="Password" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Confirm Password</label>
                                                <input type="password" class="form-control" name="password_confirmation"
                                                       placeholder="Password" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Username</label>
                                                <input type="text" class="form-control" name="username"
                                                       placeholder="Username" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Mobile Number</label>
                                                <input type="number" class="form-control" name="mobile_no"
                                                       placeholder="Mobile Number" required>
                                            </div>
                                        </div>
                                        
                                        <script>
                                            $(document).ready(function () {
                                                $('#child_executive').hide();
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
                                                        <input id="radio1" name="activated" type="radio" checked
                                                               class="custom-control-input" value="1">
                                                        <span class="custom-control-indicator"></span>
                                                        <span class="custom-control-description">Active</span>
                                                    </label>
                                                    <label class="custom-control custom-radio">
                                                        <input id="radio2" name="activated" type="radio"
                                                               class="custom-control-input" value="0">
                                                        <span class="custom-control-indicator"></span>
                                                        <span class="custom-control-description">Not Active</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>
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
