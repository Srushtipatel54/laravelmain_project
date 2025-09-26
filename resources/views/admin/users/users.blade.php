@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Users</h3>
                    </div>
                </div>
                @include('flash::message')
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
                                        data-tablesaw-priority="3">Sr. No.
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Role
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Email
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Name
                                    </th>
                                    {{--<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col--}}
                                    {{--data-tablesaw-priority="3">Username--}}
                                    {{--</th>--}}
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Mobile Number
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Status
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Created at
                                    </th>
                                    {{--<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col--}}
                                    {{--data-tablesaw-priority="3">Last Login--}}
                                    {{--</th>--}}
                                    {{--<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col--}}
                                    {{--data-tablesaw-priority="3">Last Login IP--}}
                                    {{--</th>--}}
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" colspan="2">Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(count($users) > 0)
									<?php $i = 1; ?>
                                    @foreach ($users as $rawData)
                                        <tr>
                                            <td>{{$i++ }}</td>
                                            <td>@if (count($rawData->roles)>0)
                                                    @foreach($rawData->roles as $role)
                                                        {{$role->display_name}}
                                                        <br>
                                                    @endforeach
                                                @endif</td>
                                            <td>{{ $rawData->email }}</td>
                                            <td>{{ $rawData->name }}</td>
                                            {{--                                                <td>{{ $rawData->username }}</td>--}}
                                            <td>{{ $rawData->mobile_no }}</td>
                                            <td>@if($rawData->activated == 1) Active @else Not Active @endif</td>
                                            <td>{{ $rawData->created_at }}</td>
                                            {{--<td>{{ $rawData->last_login }}</td>--}}
                                            {{--<td>{{ $rawData->last_login_ip }}</td>--}}
                                            <td>
                                                {{--@if(in_array('user-edit', session('permission')))--}}
                                                <a href="{{URL('/admin/users/edit/'. $rawData->id)}}"
                                                   class="btn btn-blue-alt">
                                                         <span class="btn btn-primary">
                                                        Edit
                                                             </span>
                                                </a>
                                                {{--@endif--}}
                                                {{--                                                    @if(in_array('user-delete', session('permission')))--}}

                                                <a class="delete-btn" id="delete_user"
                                                   href="#" onclick="deleteUser()"
                                                   class="btn btn-danger">
                                                         <span class="btn btn-danger">
                                                            Delete
                                                         </span>
                                                </a>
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
    <script>
        function deleteUser() {
            $('#myModalDeleteUser').modal('show');
        }
    </script>
    <div class="modal fade" id="myModalDeleteUser" role="dialog" align="center">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content" style="border-radius: 37px;">
                <div class="modal-header">
                    {{--<button type="button" class="close" data-dismiss="modal">&times;</button>--}}
                    <div class="sa-icon sa-warning pulseWarning" style="display: block;">
                        <span class="sa-body pulseWarningIns"></span>
                        <span class="sa-dot pulseWarningIns"></span>
                    </div>
                </div>
                <div class="modal-body">
                    <b><h3>Are you sure?</h3></b>
                </div>
				@if(count($users) > 0)
                <form action="{{URL('/admin/users/destroy/' . $rawData->id )}}" method="GET">
                    <div class="modal-body">
                        <p><h4>You want to DELETE this user ?</h4></p>
                    </div>
                    <div class="modal-footer">
                        {{--<input type="hidden" name="lead_status_id" id="lead_status_id">--}}

                        <button class="btn btn-danger" type="submit" value=""
                                style="float: left;margin-left: 191px;">Yes,Delete it !
                        </button>
                        <button type="button" class="btn btn-default cancel" data-dismiss="modal"
                                style="float: right;margin-right: 181px;">Cancel
                        </button>
                    </div>
                </form>
				@endif
            </div>

        </div>
    </div>
@endsection

