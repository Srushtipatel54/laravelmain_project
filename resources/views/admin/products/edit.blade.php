@extends('admin.layouts.app')


@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Products</h3>
                        <ol class="breadcrumb">
                            {{-- <li class="breadcrumb-item"><a href="/admin/employees">Holidays</a></li>
                            <li class="breadcrumb-item active">Edit</li> --}}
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
                                <h4 class="m-b-0 text-white">Edit Products</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/products/update/{{$product['id']}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        <hr>
                                        <div class="row p-t-20">

                                            <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Product Name</label>
                                                <input type="text" class="form-control" name="productname"
                                                       value="{{ $product['productname']}}"
                                                       placeholder="productname" required>
                                            </div>
                                        </div>

                                         	{{-- <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Date</label>
                                                    <input type="date" class="form-control" name="date"
                                                           value="{{$holidays['date'] }}"
                                                           placeholder="Name" required>
                                                </div>
                                            </div> --}}
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Description</label>
                                                    <input type="text" class="form-control" name="description"
                                                    value="{{ $product['description']}}"
                                                    
                                                           placeholder="description" required>
                                                </div>
                                            </div>
                                            
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update
                                        </button>
                                        <a type="button" href="{{url ('/admin/products')}}" class="btn btn-inverse">Back</a>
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
