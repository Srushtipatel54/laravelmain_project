 @extends('admin.layouts.app')
@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Annaxtures For
						 @foreach ($annaxtures as $rawData)
						<td>{{ $rawData['title'] }}</td>
						@endforeach
						</h3>
                    </div>
					
                </div>
				
                @include('flash::message')
                <div class="row">
                    <div class="col-12">
                        <!-- Column -->
                        <div class="card-body" style="margin: 0px;padding: 0px;">
							<a class="btn btn-blue-alt" id="sop_content"
							   href="{{URL('/admin/annaxtures/create/'.$id)}}">
							
						   <span class="btn btn-primary">
										ADD
							   </span>
							</a>
							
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
                                        data-tablesaw-priority="3">Content
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Pdf
                                    </th>
									
                                </tr>
                                </thead>
                                <tbody>
                                @if(count($annaxtures) > 0)
									<?php $i = 1; ?>
                                    @foreach ($annaxtures as $rawData)
                                        <tr>
                                            <td>{{$i++ }}</td>
											
											<td>{{ $rawData['title'] }}</td>
											
                                            <td>{{ $rawData['content']}}</td>
											<td>{{ $rawData['pdf']}}</td>																																																																																																																																														
                                            
                                          
                                            <td>
                                                
                                                <a href="{{URL('/admin/annaxtures/edit/'. $rawData['id'])}}"
                                                   class="btn btn-blue-alt">
                                                         <span class="btn btn-primary">
                                                        Edit
                                                             </span>
                                                </a>
                                               <a class="delete-btn" id="delete_user"
                                                   href="#" onclick="deleteUser()"
                                                   class="btn btn-danger">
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
        function deleteUser() {
            $('#myModalDeleteUser').modal('show');
        }
    </script>
    <div class="modal fade" id="myModalDeleteUser" role="dialog" align="center">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content" style="border-radius: 37px;">
                <div class="modal-header">
                   <div class="sa-icon sa-warning pulseWarning" style="display: block;">
                        <span class="sa-body pulseWarningIns"></span>
                        <span class="sa-dot pulseWarningIns"></span>
                    </div>
                </div>
                <div class="modal-body">
                    <b><h3>Are you sure?</h3></b>
                </div>
				@if(count($annaxtures) > 0)
                <form action="{{URL('/admin/annaxtures/destroy/' . $rawData['id'])}}" method="GET">
                    <div class="modal-body">
                        <p><h4>You want to DELETE this user ?</h4></p>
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
				@endif
            </div>

        </div>
    </div>
@endsection

 