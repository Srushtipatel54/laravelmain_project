@extends('admin.layouts.app')


@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Sopcontent</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/sop">Sopcontent</a></li>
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
                                <h4 class="m-b-0 text-white">Edit Sopcontent</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/sopcontent/update/{{$sopcontent['id']}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    											
									<div class="form-body">
                                      
									<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Sop_Id</label>
                                                <input type="text" class="form-control" name="sop_id"
                                                       value="{{$sopcontent['sop_id'] }}"
                                                       placeholder="Sop_Id" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Title</label>
                                                <input type="text" class="form-control" name="title"
                                                       value="{{$sopcontent['title'] }}"
                                                       placeholder="Title" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Content</label>
                                                <input type="text" class="form-control" name="content"
                                                       value="{{$sopcontent['content'] }}"
                                                       placeholder="Content" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Order</label>
                                                <input type="text" class="form-control" name="order"
                                                       value="{{$sopcontent['order'] }}"
                                                       placeholder="Order" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Annaxtures_Id</label>
                                                <input type="text" class="form-control" name="annuxtures_id"
                                                       value="{{$sopcontent['annuxtures_id'] }}"
                                                       placeholder="Annaxtures_Id" required>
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
