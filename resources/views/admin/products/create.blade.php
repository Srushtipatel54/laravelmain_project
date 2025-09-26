@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Products</h3>
                        <ol class="breadcrumb">
                            {{-- <li class="breadcrumb-item"><a href="/admin/employees">Products</a></li> --}}
                            {{-- <li class="breadcrumb-item active">Add</li> --}}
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
                                <h4 class="m-b-0 text-white">Add Detail</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/products/store" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Product Name</label>
                                                <input type="text" class="form-control" name="productname"
                                                       value="{{ old('productname')}}"
                                                       placeholder="productname" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Description</label>
                                                <input type="text" class="form-control" name="description"
                                                       value="{{ old('description')}}"
                                                       placeholder="description" required>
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
