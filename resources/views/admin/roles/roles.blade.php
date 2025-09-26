@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Roles</h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <!-- Column -->
                            <div class="card-body" style="margin: 0px;padding: 0px;">
                                <table class="tablesaw table-bordered table-hover table" data-tablesaw-mode="swipe"
                                       data-tablesaw-sortable data-tablesaw-sortable-switch data-tablesaw-minimap
                                       data-tablesaw-mode-switch>
                                    <thead>
                                    <tr>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3">Name
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3">Display Name
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3">Description
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" colspan="2">Action
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if(count($roles) > 0)
                                        @foreach ($roles as $rawData)
                                            <tr>
                                                <td>{{$rawData->name}}</td>
                                                <td>{{$rawData->display_name}}</td>
                                                <td>{{ $rawData->description }}</td>
                                                <td>
                                                {{--@if(in_array('permission-edit', session('permission')))--}}
                                                <a href="{{URL('/admin/roles/give_permission/'. $rawData->id)}}"
                                                   class="btn btn-blue-alt">
                                                     <span class="btn btn-info">
                                                    @if(count($rawData->permissions)>0)
                                                        Edit Permission
                                                    @else
                                                        Give Permission
                                                    @endif
                                                    </span>
                                                </a>
                                                {{--@endif--}}
                                                {{--                                                @if(in_array('role-edit', session('permission')))--}}
                                                <a href="{{URL('/admin/roles/edit/'. $rawData->id)}}"
                                                   class="btn btn-blue-alt">
                                                    <span class="btn btn-success">
                                                    Edit
                                                        </span>
                                                </a>
                                                {{--@endif--}}
                                                {{--                                                @if(in_array('role-delete', session('permission')))--}}
                                                <span class="permission-alert">
                                                     <a class="delete-btn"
                                                        href="{{URL('/admin/roles/destroy/' . $rawData->id )}}"
                                                        class="btn btn-danger">
                                                          <span class="btn btn-danger">
                                                         delete
                                                              </span>
                                                     </a>


                                         </span>
                                                </td>
                                                {{--@endif--}}
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="10">
                                                <div class="alert alert-warning">
                                                    <strong>Warning!</strong> No records found!
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
