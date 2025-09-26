<html>
	<head>
	<style>
		#hr1{
			  border-color: #ec540b;
		    }
		#d2{
			  border-radius:8px;
			  text-align:left;
			  margin-top:30px;
		   }
		#d3{
			  
			  border-radius:8px;
			  text-align:left;
			  margin-bottom:20px;
		   }
	    #hr2{
			   border-color: black;
			   background-color:#ec540b;
			   color:blue;
			}
		.main
		{
		webkit-box-shadow: 13px 11px 30px -15px rgba(0,0,0,0.5);
-moz-box-shadow: 13px 11px 30px -15px rgba(0,0,0,0.5);
box-shadow: 13px 11px 30px -15px rgba(0,0,0,0.5);	
			
		}		
			
			
.box:hover {
  
 webkit-box-shadow: 13px 11px 30px -15px rgba(0,0,0,0.5);
-moz-box-shadow: 13px 11px 30px -15px rgba(0,0,0,0.5);
box-shadow: 13px 11px 30px -15px rgba(0,0,0,0.5);
}

		 
	</style>
	</head>
	<body style="background-color:white;">
	<center><div class="main" id="d1" style="width:850px; border-radius:8px;background-color:#efefef;padding-bottom:20px;">
	<div style="height:40px;h:850px; background-color:orange;border-top-left-radius: 10px;border-top-right-radius: 10px;">
			<div>
			<img  style="margin-left: 20px;margin-top: 2px; height:50px;width:190px;"src="{{env('APP_URL')}}/images/new_logo.png" alt="Kachhua ERP" align="left">
			</div>
			<div style="float:right ;margin-right: 20px;text-align: right;padding-top: 4px;">
			<div style="font-weight: bold;font-size:15px; padding-left: 10px; color:white;">{{$viewgeneratesop['sop_title']}} </div>
			<div style="font-size:15px; padding-left: 10px; color:white;">RevisionNo:{{$viewgeneratesop['revision_no']}}</div>
		</div>
	</div>
	<div style="width:800px;border-radius: 10px;">
			
		@if(count($viewgeneratesop) > 0)
		<?php 
			$i = 1; 
			$j = 1;
			$x = 0;
			$count = count($viewgeneratesop);
		?>
	    @foreach ($viewgeneratesop as $rawData)
			@if($x ==($count-2))
				@break;
			@endif
			<?php $x++;?>
			<div style="border-radius:10px; background-color:white;" class="box">
			<div style="padding:20px;" id="d2"><div style="color: orange;font-weight: bold;"> {{$i++}} | {{$rawData['title']}}<hr id="hr1"></hr></div>
				<div style="">{{$rawData['content']}}</div></div>
			<div id="d3"><div style="padding-left: 20px;padding-right: 20px;font-weight: bold;"><hr>Annexture {{$j++}} <span style="font-weight:normal;"> {{$rawData['anx_title']}}</span></hr></div>
				<div style="padding-left: 20px;padding-top:10px;padding-bottom: 20px;">
				{{$rawData['anx_pdf']}}
				</div>
				</div>
			</div>
			
		@endforeach
		@endif
	</div>
	<div style="padding:20px;" id="d2">
	<span style="font-weight:normal;padding-right: 300px;">kachhua ERP</span></div>
	</div>
	</center>
	</body>
</html>
 