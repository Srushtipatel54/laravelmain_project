@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Company</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/companies">Company Information</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Edit Comapny Details</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/companies/update" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
									  <input type="hidden" name="id" value="{{ $company['id'] }}">
                                    <div class="form-body">
                                        <div class="row p-t-20">
                                            <!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Comapany Title</label>
                                                    <input type="text" id="title" name="title" value="{{$company['title']}}"
                                                           class="form-control form-control-danger">
                                                </div>
                                            </div>

											<!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Company Address</label>
                                                    <input type="text" id="address" name="address" value="{{$company['address']}}"
                                                           class="form-control form-control-danger" >
                                                </div>
                                            </div>
                                            <!--/span-->
											<!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Email</label>
                                                    <input type="text" id="email" name="email" value="{{$company['email']}}"
                                                           class="form-control form-control-danger" >
                                                </div>
                                            </div>
                                            <!--/span-->											
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>
                                            Update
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
