

@extends('admin.layouts.app')
@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">GenerateSop</h3>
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
                                        data-tablesaw-priority="3">Sop_Id
                                    </th>
									<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Content
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Revision_No
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Generated_Date
                                    </th>
									<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Applicable_Date
                                    </th>
									<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Training_Done
                                    </th>
									<th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Annaxtures_ID
                                    </th>
									
                                </tr>
                                </thead>
                                <tbody>
                                @if(count($generatesop) > 0)
									<?php $i = 1; ?>
                                    @foreach ($generatesop as $rawData)
                                        <tr>
                                            <td>{{$i++ }}</td>
											<td>{{ $rawData['sop_id'] }}</td>
											<td>{{ $rawData['content'] }}</td>
											
                                            <td>{{ $rawData['revision_no']}}</td>
											<td>{{ $rawData['generated_date']}}</td>
											<td>{{ $rawData['applicable_date']}}</td>
											<td>{{ $rawData['training_done']}}</td>
											<td>{{ $rawData['annuxtures_id']}}</td>
											
                                         																																																																																																																																																																																																																																																																																																																						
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
			
            </div>

        </div>
    </div>
@endsection

 