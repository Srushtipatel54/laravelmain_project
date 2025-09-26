@extends('admin.layouts.app')


@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Sop</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/sop">Sop</a></li>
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
                                <h4 class="m-b-0 text-white">Edit Sop</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/sops/update/{{$sops['id']}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    											
									<div class="form-body">
                                       
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Title</label>
                                                <input type="text" class="form-control" name="title"
                                                       value="{{$sops['title'] }}"
                                                       placeholder="Title" required>
                                            </div>
                                        </div>
									<div class="form-body">
                                       	<div class="col-md-12">
										    <label class="control-label">Department</label>
											<select class="form-group" name="dep_ids" id="dep_ids">
												<option  value="">Select</option>
												@foreach($departments as $rawData)
												<option value="{{$rawData['id']}}">{{$rawData['name']}}</option>
												@endforeach
											</select>
									    </div>	
									</div>
									<div class="form-body">
                                       	<div class="col-md-12">
										<label class="control-label">Employees</label>
											<select class="form-group" name="emp_ids[]" id = "emp_ids[]" multiple>
												<option  value="">Choose</option>
												@foreach($employees as $rawData)
												<option  value="{{$rawData['id']}}">{{$rawData['name']}}</option>
												@endforeach
											
											</select>
									    </div>	
									</div>
											
                                            
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update
                                        </button>
                                        <a type="button" href="{{url ('/admin/holidays')}}" class="btn btn-inverse">Back</a>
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
