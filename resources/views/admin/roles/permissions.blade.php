@extends('admin.layouts.app')
@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Permissions</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/admin/roles">Roles</a></li>
                            <li class="breadcrumb-item active">Permission</li>
                        </ol>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Give Permission</h4>
                            </div>
                            <div class="card-body">
                                <form action="/admin/roles/store_permission/{{$id}}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                        <hr>
                                        <div class="row p-t-20">
                                            @if(count($permission)>0)

                                                @foreach($permission as $rawData)

                                                    <div class="col-md-4">
                                                        <div class="card-permission">
                                                        <div class="form-group" >
                                                            <label class="control-label">{{$rawData['display_name']}}</label>
                                                            <input type="checkbox" id="name" name="name[]"
                                                                   class="form-control" value="{{$rawData['id']}}" @if(count($role_permission)>0 and in_array($rawData['name'], $role_permission)))
                                                                   checked="checked"
                                                                    @endif>
                                                        </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Save
                                        </button>
                                        <button type="button" class="btn btn-inverse">Cancel</button>
                                    </div>
                                    @else
                                        <tr>
                                            <td colspan="10">
                                                <div class="alert alert-warning">
                                                    <strong>Warning!</strong> No records found!
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
