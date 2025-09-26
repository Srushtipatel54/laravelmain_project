@extends('admin.layouts.app')
@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">GenerateSop</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/generatesop">GenerateSop</a></li>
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
                                <h4 class="m-b-0 text-white">Add Detail</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/generatesop/store/" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                       
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Contents</label>
                                                <input type="text" class="form-control" name="content"
                                                       value="{{ old('content')}}"
                                                       placeholder="Contents" required>
                                            </div>
                                        </div>
									<div class="form-body">
                                       	<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Revision_No</label>
                                                <input type="number" class="form-control" name="revision_no"
                                                       value="{{ old('revision_no')}}"
                                                       placeholder="Revision_No" required>
                                            </div>
                                        </div>
									</div>
									<div class="form-body">
                                       	<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Generated_Date</label>
                                                <input type="date" class="form-control" name="generated_date"
                                                       value="{{ old('generated_date')}}"
                                                       placeholder="Generated_Date" required>
                                            </div>
                                        </div>
									</div>
									<div class="form-body">
                                       	<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Applicable_Date</label>
                                                <input type="date" class="form-control" name="applicable_date"
                                                       value="{{ old('applicable_date')}}"
                                                       placeholder="Applicable_Date" required>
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

												