@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Sop</h3>
                    </div>
                </div>
                @include('flash::message')
                <div class="row">
                    <div class="col-12">
                        <!-- Column -->
                        <div class="card-body" style="margin: 0px;padding: 0px;">
                            <table class="tablesaw table-bordered table-responsive table-hover table" data-tablesaw-mode="swipe"
                                   data-tablesaw-sortable data-tablesaw-sortable-switch data-tablesaw-minimap
                                   data-tablesaw-mode-switch>
                                <thead>
                                <tr>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Sr. No.
                                    </th>
									<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Title
                                    </th>
									<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">For_dep_Id.
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Company_Id
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">User_Id
                                    </th>
                                    
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Employees
                                    </th>
                                   
                                    
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Created at
                                    </th>
                                    
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" colspan="2">Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(count($sops) > 0)
									<?php $i = 1; ?>
                                    @foreach ($sops as $rawData)
                                        <tr>
                                            <td>{{$i++ }}</td>
											<td>{{ $rawData->title }}</td>
											<td>{{ $rawData->for_dep_id }}</td>
											<td>{{ $rawData->company_id}}</td>
											<?php 
												
												$user_data = DB::table('users')->select('name')->where('id','=', $rawData->user_id)->get();
												$user_data = json_decode(json_encode($user_data), True); 
												if(!isset($user_data[0]['name'])){$user_data[0]['name'] = "";}
											?>
											<td>{{$user_data[0]['name']}}<td>
											<?php $explodeids = explode(',',$rawData->for_users);
												$val = array();
												foreach($explodeids as $emp_id)
												{
													
													$emp_name = DB::table('employees')->select('name')->where('id','=',$emp_id)->get()->toArray();
													$emp_name = json_decode(json_encode($emp_name), True); 	
                                                    if(count($emp_name)>0)	
                                                    {
                                                        $val[]= $emp_name[0]['name'];
                                                    }											
													
													
												}
												$emp_names = implode(",",$val);												
												?>	
												
                                            <td>{{ $emp_names }}</<td>
                                            
                                                                  
                                            <td>{{ $rawData->created_at }}</td>
                                            
                                            <td>
                                                {{--@if(in_array('sopsedit', session('permission')))--}}
                                                <a href="{{URL('/admin/sops/edit/'. $rawData->id)}}"
                                                   class="btn btn-blue-alt">
                                                         <span class="btn btn-primary">
                                                        Edit
                                                             </span>
                                                </a>
                                                {{--@endif--}}
                                                {{--                                                    @if(in_array('sops-delete', session('permission')))--}}

                                                <a class="delete-btn" id="delete_user"
                                                   href="#" onclick="deleteUser()"
                                                   class="btn btn-danger">
                                                         <span class="btn btn-danger">
                                                            Delete
                                                         </span>
                                                </a>
												<a class="btn btn-blue-alt" id="sop_content"
                                                   href="{{URL('/admin/sopcontent/'. $rawData->id)}}">
                                                   <span class="btn btn-primary">
                                                            SopContent
                                                   </span>
                                                </a>
												<a class="btn btn-blue-alt" id="sop_content"
                                                   href="{{URL('/admin/annaxtures/'. $rawData->id)}}">
                                                   <span class="btn btn-primary">
                                                            Annaxtures
                                                   </span>
                                                </a>
												<a class="btn btn-blue-alt" id="sop_content"
                                                   href="{{URL('/admin/generatesop/'. $rawData->id)}}">
                                                   <span class="btn btn-primary">
                                                            GenerateSop
                                                   </span>
                                                </a>
												<a class="btn btn-blue-alt" id="sop_content"
                                                   href="{{URL('/admin/generatesop/viewgeneratesop/'. $rawData->id)}}">
                                                   <span class="btn btn-primary">
                                                            View GenerateSop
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
                <form action="{{URL('/admin/sops/destroy/' . $rawData->id )}}" method="GET">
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
            </div>

        </div>
    </div>
@endsection

 