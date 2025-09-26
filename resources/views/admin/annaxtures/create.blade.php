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
                            <form action="/admin/annaxtures/store/{{$sop_id}}" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-body">
                                       
										<div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label">Title</label>
                                                <input type="text" class="form-control" name="title"
                                                       value="{{ old('title')}}"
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
														<!--<input type="hidden" name="MAX_FILE_SIZE" value="4194304" />-->
													</select>
												</div>											
										</div>
																		
									
                                       	<div class="col-md-12 model">
                                            <div class="form-group content" >
                                               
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
<script>
$(document).ready(function() {
 $('#content').change(function (e) {
	$(".content").empty();
	var content = this.value;
    if(content == "content")
	{
		$(".content").append('<input type="text" class="form-control" id = "content" name="content"  placeholder="Content">');
	}
	else
	{
		$(".content").append('<input type="file" class="form-control" id = "pdf" name="pdf"  placeholder="Pdf" accept=".pdf">'); 
	}
	
	
});

});	
</script>
@endsection

												