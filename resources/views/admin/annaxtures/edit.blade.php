@extends('admin.layouts.app')
@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Annaxtures</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/annaxtures">Annaxtures</a></li>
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
                                <h4 class="m-b-0 text-white">Edit Annaxtures</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/annuxtures/update/{{$annaxtures['id']}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    											
									<div class="form-body">
                                      
									<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Sop_Id</label>
                                                <input type="text" class="form-control" name="sop_id"
                                                       value="{{$annaxtures['sop_id'] }}"
                                                       placeholder="Sop_Id" required>
                                            </div>
                                        </div>
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Title</label>
                                                <input type="text" class="form-control" name="title"
                                                       value="{{$annaxtures['title'] }}"
                                                       placeholder="Title" required>
                                            </div>
                                        </div>
										
										<div class="col-md-12">

                                                <div class="form-group">
                                                    <label class="control-label" for="title"
                                                           style="font-size: 19px;">Anxtype</label>
                                                    <select class="form-control" name="content" id="content" required="true">
														<option value="">choose</option>
														<option value="content">content</option>
														<option value="file">file</option>
													</select>
												</div>											
										</div>
										<div class="form-group content">
																											   
										</div>								
									<div class="form-body" Style="display: none;">
                                       	<div class="col-md-12 model">
                                            <div class="form-group" id = "content">
                                                <label class="control-label">Content</label>
                                                
													<input type="text" class="form-control" id = "content" name="content"
                                                       value="{{$annaxtures['content'] }}"
                                                       placeholder="Content"   required>
												
                                            </div>
                                        </div>
									</div>
									<div class="form-body" Style="display: none;">
                                       	<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Pdf</label>
                                                <input type="file" class="form-control" id = "pdf" name="pdf"
                                                       value="{{$annaxtures['pdf'] }}" 
                                                       placeholder="Pdf" required>
                                            </div>
                                        </div>
									</div>
										

											
                                            
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Update
                                        </button>
                                        <a type="button" href="{{url ('/admin/annaxtures')}}" class="btn btn-inverse">Back</a>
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
