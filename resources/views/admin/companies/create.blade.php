@extends('admin.layouts.app')

@section('content')

    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Company</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Company</a></li>
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add Company Detail</h4>
                            </div>
                           <div class="card-body">
                                <form action="/admin/companies/store" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        <hr>
                                        <div class="row p-t-20">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Company Title</label>
                                                    <input type = "text" id = "title" name = "title" class = "form-control">
                                                </div>
                                            </div>

                                            <!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Address</label>
                                                    <input type = "text" id = "address" name = "address" class = "form-control">
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Email</label>
													<input class="form-control " type="text" id = "email" name = "email" >
                                                </div>
                                            </div>
                                            <!--/span-->											
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Save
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
