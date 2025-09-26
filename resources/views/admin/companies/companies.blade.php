@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
						<h3 class="text-themecolor m-b-0 m-t-0">Comapny List</h3>						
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
                                            data-tablesaw-priority="3">Sr No.
                                        </th>
										<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3">Comapny Name
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3">Company Address
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3">Email
                                        </th>
                                        <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                            data-tablesaw-priority="3" colspan="2">Action
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if(count($company) > 0)
									<?php $i = 1; ?>
                                        @foreach ($company as $rawData)
                                            <tr>
                                                <td>{{$i++}}</td>									
                                                <td>{{$rawData->title }}</td>
												<td>{{$rawData->address}}</td>
                                                <td>{{$rawData->email}}</td>
                                                <td>
                                                    <a class="delete-btn"
                                                       href="{{URL('/admin/companies/edit/' . $rawData->id )}}"
                                                       class="btn btn-danger">
                                                         <span class="btn btn-success">
                                                            Edit
                                                         </span>
                                                    </a>

                                                    <a class="delete-btn"
                                                       href="#"
                                                       class="btn btn-danger" onclick="deleteCompany()">
                                                         <span class="btn btn-danger">
                                                            Delete
                                                         </span>
                                                    </a>
                                                </td>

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
        function deleteCompany() {
            $('#myModalDeleteLeadSource').modal('show');
        }
    </script>
    <div class="modal fade" id="myModalDeleteLeadSource" role="dialog" align="center">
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
                <form action="{{URL('/admin/companies/destroy/' . $rawData->id )}}" method="GET">
                    <div class="modal-body">
                        <p><h4>You want to DELETE this Company ?</h4></p>
                    </div>
                    <div class="modal-footer">                     

                        <button class="btn btn-danger" type="submit" value=""
                                style="float: left;margin-left: 191px;">Yes,Delete it !
                        </button>
                        <button type="button" class="btn btn-default cancel" data-dismiss="modal"
                                style="float: right;margin-right: 181px;">Cancel
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection

