<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="/admin/assets/images/favicon.png">
    <title>FotonVR HRMS</title>
    <!-- Bootstrap Core CSS -->
    <link href="/admin/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/admin/css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
    <link href="/admin/css/colors/blue.css" id="theme" rel="stylesheet">
    <link href="/admin/css/custom.css" id="theme" rel="stylesheet">

    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
</head>

<body onload=display_ct();>
<!-- Preloader - style you can find in spinners.css -->
<div class="preloader">
    <svg class="circular" viewBox="25 25 50 50">
        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10"/>
    </svg>
</div>
<div id="sb-site">
@if(!\Illuminate\Support\Facades\Request::is('admin/login') && !\Illuminate\Support\Facades\Request::is('admin/register'))
    <!-- Topbar -->
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <!-- Logo -->
                <div class="navbar-header">
                    <a class="navbar-brand" href="/home">
                        <!-- Logo icon -->
                        <b>
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                        {{--<img src="/admin/assets/images/VRlogo.png" alt="homepage" class="dark-logo" style="height:134%" />--}}
                        <!-- Light Logo icon -->
                            {{--<img src="/admin/assets/images/VRlogo.png" alt="homepage" class="light-logo" style="height:56%;width:74%;"/>--}}
                            <img height = "40px" src="{{env('APP_URL')}}/images/new_logo.png" class="light-logo" alt="homepage"/>
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span>
                         <!-- dark Logo text -->
                            {{-- <img src="/admin/assets/images/logo-text.png" alt="homepage" class="dark-logo"/>
                                <!-- Light Logo text -->--}}
                         </span>
                    </a>
					
                </div>
                <!-- End Logo -->
				
                <div class="navbar-collapse ">
                    <!-- toggle and nav items -->
                    <ul class="navbar-nav mr-auto mt-md-0">
                        <!-- This is  -->
                        <li class="nav-item"><a
                                    class="nav-link nav-toggler hidden-md-up text-muted waves-effect waves-dark"
                                    href="javascript:void(0)"><i class="mdi mdi-menu"></i></a></li>
                    </ul>

                </div>
				
				
				<div  style="float:right;width: 125px; color: white;font-size: 15px; font-weight: 500; padding-top: 5px;"><canvas id="canvas" width="45" height="45"></canvas></div>
				
				<div id = "ct" style="float:right;width: 435px; color: white;font-size: 15px; font-weight: 500;"></div>
				<div style="float:right;width: auto ; margin-right: 17px; cursor:pointer;">
					<img height="25px" width="25px"  src="{{env('APP_URL')}}/images/alarm.png" onmouseover="hovernotification(this);" onmouseout="unhovernotification(this);">
				</div>
				<?php $empData = DB::table('employees')->select('icon_image','name')->where('user_id','=',	\Illuminate\Support\Facades\Auth::id())->get();
				$empData = json_decode(json_encode($empData), true);
				$profile = "";
				$username = "";
				if(count($empData)>0){
				$profile = $empData[0]['icon_image'];
				$username = $empData[0]['name'];
				}
				?>
				@if($profile != NULL)
					<div style="float:right;width: auto ; margin-right: 17px;">
						<img height="30px" width="30px"  src="{{env('APP_URL')}}/images/profiles/{{$profile}}" style = "border-radius: 20px;" >
					</div>
				@else
					<div style="float:right;width: auto ; margin-right: 17px;">
						<img height="30px" width="30px"  src="{{env('APP_URL')}}/images/profile.png" >
					</div>
				@endif
				@if($username != NULL)
					<div style="float:right;width: auto ; margin-right: 17px; font-size: 9px; color: white;">
						<span>{{$username}}</span>
					</div>
				@else
					<div style="float:right;width: auto ; margin-right: 17px; cursor:pointer;">
						<span>Unkonown</span>
					</div>
				@endif				
				<div style="float:right;width: auto ; margin-right: 17px; cursor:pointer;"> 
					<a href="/admin/logout" class="link" data-toggle="tooltip" title="Logout">
						<img height="25px" width="25px"  src="{{env('APP_URL')}}/images/logout.png" onmouseover="hoverlogout(this);" onmouseout="unhoverlogout(this);">
					</a>
				</div>
				
            </nav>
        </header>
        <!-- Left Sidebar  -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <nav class="sidebar-nav left-menu-top">
                    <div class="left-upper">
                        <span><img src="{{env('APP_URL')}}/images/user-profile.png"> </span>
                        <span class="left-username">
                        {{\Illuminate\Support\Facades\Auth::user()->username}} <br>
                            {{\Illuminate\Support\Facades\Auth::user()->email}}
                        </span>
                    </div>
                </nav>

                <!-- Sidebar navigation-->
                <nav class="sidebar-nav left-menu-bottom">
                    <ul id="sidebarnav">
                        @if(\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'super_admin')
                        <li>
                            <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                                <img src="{{env('APP_URL')}}/images/Roles icon.png"><span class="hide-menu">Roles</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="/admin/roles"><img src="{{env('APP_URL')}}/images/Roles icon.png"><span class="hide-menu">View Roles</span></a></li>
                                <li><a href="/admin/roles/create"><img src="{{env('APP_URL')}}/images/Roles icon.png"><span
                                            class="hide-menu">Add New Role</span></a></li>
                            </ul>
						</li>
						
						<li>
							<a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                                <img src="{{env('APP_URL')}}/images/Roles icon.png"><span class="hide-menu">User</span></a>
							<ul aria-expanded="false" class="collapse">
								<li><a href="/admin/users"><img src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">View Users</span></a></li>
								<li><a href="/admin/users/create"><img src="{{env('APP_URL')}}/images/usericon.png"><span
											class="hide-menu">Add User</span></a></li>
							</ul>
						</li>
						
						@endif
						@if(\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'company')
						<li>
							<a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><img
										src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">User</span></a>
							<ul aria-expanded="false" class="collapse">
								<li><a href="/admin/users"><img src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">View Users</span></a></li>
								<li><a href="/admin/users/create"><img src="{{env('APP_URL')}}/images/usericon.png"><span
												class="hide-menu">Add New User</span></a></li>
							</ul>
						</li>
						
						@endif
						@if(\Illuminate\Support\Facades\Auth::user()->roles->first()->name == 'manager')
						<li>
							<a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><img
										src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">User</span></a>
							<ul aria-expanded="false" class="collapse">
								<li><a href="/admin/users"><img src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">View Users</span></a></li>
								<li><a href="/admin/users/create"><img src="{{env('APP_URL')}}/images/usericon.png"><span
												class="hide-menu">Add New User</span></a></li>
							</ul>
						</li>
						<li>
							<a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><img
										src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">Employee</span></a>
							<ul aria-expanded="false" class="collapse">
								<li><a href="/admin/employees"><img src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">View Employee</span></a></li>
								<li><a href="/admin/employees/create"><img src="{{env('APP_URL')}}/images/usericon.png"><span
												class="hide-menu">Add New Employee</span></a></li>
							</ul>
						</li>
						<li>
							<a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><img
										src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">Holidays</span></a>
							<ul aria-expanded="false" class="collapse">
								<li><a href="/admin/holidays"><img src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">View List</span></a></li>
								<li><a href="/admin/holidays/create"><img src="{{env('APP_URL')}}/images/usericon.png"><span
												class="hide-menu">Add New Holidays</span></a></li>
							</ul>
						</li>
						<li>
							<a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><img
										src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">Sop</span></a>
							<ul aria-expanded="false" class="collapse">
								<li><a href="/admin/sops"><img src="{{env('APP_URL')}}/images/usericon.png"><span class="hide-menu">View Sop</span></a></li>
								<li><a href="/admin/sops/create"><img src="{{env('APP_URL')}}/images/usericon.png"><span
												class="hide-menu">Add New Sop</span></a></li>
							</ul>
						</li>
						@endif	
						
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
            <!-- Bottom points-->
            <div class="sidebar-footer">
                <!-- item-->
            {{--<a href="" class="link" data-toggle="tooltip" title="Settings"><i class="ti-settings"></i></a>--}}
            <!-- item-->
            {{--<a href="" class="link" data-toggle="tooltip" title="Email"><i class="mdi mdi-gmail"></i></a>--}}
            <!-- item-->
                <a href="/admin/logout" class="link" data-toggle="tooltip" title="Logout">Logout<i
                            class="mdi mdi-power"></i></a>
            </div>
            <!-- End Bottom points-->
        </aside>
@endif
@yield('content')
@if(!\Illuminate\Support\Facades\Request::is('admin/login') && !\Illuminate\Support\Facades\Request::is('admin/register'))
    <!-- footer -->
        <footer class="footer" style = "padding: 1px 15px;">

            {{--footer fotonvr logo.png--}}
          <!-- <img src="{{env('APP_URL')}}/images/new_logo.png" height="10%" width="10%">-->
            <span style="float: right">© KACHHUA EDUCATION SERVICES LLP</span>
        </footer>
@endif

<!-- JS & JQuery -->
    <script src="/admin/assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="/admin/assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="/admin/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="/admin/js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="/admin/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="/admin/js/sidebarmenu.js"></script>
    <!--stickey kit -->
    <script src="/admin/assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="/admin/assets/plugins/sparkline/jquery.sparkline.min.js"></script>
    <!--Custom JavaScript -->
    <script src="/admin/js/custom.min.js"></script>
    <!-- Style switcher -->
    <script src="/admin/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
	<script>
	function hoverlogout(element) {		
	  element.setAttribute('src', '{{env('APP_URL')}}/images/logouthover.png');
	  element.setAttribute('width','25px');
	  element.setAttribute('height','25px');
	}

	function unhoverlogout(element) {
	  element.setAttribute('src', '{{env('APP_URL')}}/images/logout.png');
	  element.setAttribute('width','25px');
	  element.setAttribute('height','25px');
	}
	function hovernotification(element) {
	  element.setAttribute('src', '{{env('APP_URL')}}/images/alarm-hover.png');
	  element.setAttribute('width','25px');
	  element.setAttribute('height','25px');
	}

	function unhovernotification(element) {
	  element.setAttribute('src', '{{env('APP_URL')}}/images/alarm.png');
	  element.setAttribute('width','25px');
	  element.setAttribute('height','25px');
	}
	
	function display_c(){
	var refresh=1000; // Refresh rate in milli seconds
	mytime=setTimeout('display_ct()',refresh)
	}
	function display_ct() 
	{
	
		var currentdate = new Date(); 
    var x1 = "Today : " + currentdate.getDate() + "/"
                + (currentdate.getMonth()+1)  + "/" 
                + currentdate.getFullYear() + " - "  
                + currentdate.getHours() + ":"  
                + currentdate.getMinutes() + ":" 
                + currentdate.getSeconds();
		
		document.getElementById('ct').innerHTML = x1;
		display_c();
	}
	
	///---------------clock dial-----------------------
	var canvas = document.getElementById("canvas");
var ctx = canvas.getContext("2d");
var radius = canvas.height / 2;
ctx.translate(radius, radius);
radius = radius * 0.90
setInterval(drawClock, 1000);

function drawClock() {
  drawFace(ctx, radius);
  drawNumbers(ctx, radius);
  drawTime(ctx, radius);
}

function drawFace(ctx, radius) {
  var grad;
  ctx.beginPath();
  ctx.arc(0, 0, radius, 0, 2*Math.PI);
  ctx.fillStyle = 'white';
  ctx.fill();
  grad = ctx.createRadialGradient(0,0,radius*0.95, 0,0,radius*1.05);
  grad.addColorStop(0, '#333');
  grad.addColorStop(0.5, 'white');
  grad.addColorStop(1, '#333');
  ctx.strokeStyle = grad;
  ctx.lineWidth = radius*0.1;
  ctx.stroke();
  ctx.beginPath();
  ctx.arc(0, 0, radius*0.1, 0, 2*Math.PI);
  ctx.fillStyle = '#333';
  ctx.fill();
}

function drawNumbers(ctx, radius) {
  var ang;
  var num;
  ctx.font = radius*0.15 + "px arial";
  ctx.textBaseline="middle";
  ctx.textAlign="center";
  for(num = 1; num < 13; num++){
    ang = num * Math.PI / 6;
    ctx.rotate(ang);
    ctx.translate(0, -radius*0.85);
    ctx.rotate(-ang);
    ctx.fillText(num.toString(), 0, 0);
    ctx.rotate(ang);
    ctx.translate(0, radius*0.85);
    ctx.rotate(-ang);
  }
}

function drawTime(ctx, radius){
    var now = new Date();
    var hour = now.getHours();
    var minute = now.getMinutes();
    var second = now.getSeconds();
    //hour
    hour=hour%12;
    hour=(hour*Math.PI/6)+
    (minute*Math.PI/(6*60))+
    (second*Math.PI/(360*60));
    drawHand(ctx, hour, radius*0.5, radius*0.07);
    //minute
    minute=(minute*Math.PI/30)+(second*Math.PI/(30*60));
    drawHand(ctx, minute, radius*0.8, radius*0.07);
    // second
    second=(second*Math.PI/30);
    drawHand(ctx, second, radius*0.9, radius*0.02);
}

function drawHand(ctx, pos, length, width) {
    ctx.beginPath();
    ctx.lineWidth = width;
    ctx.lineCap = "round";
    ctx.moveTo(0,0);
    ctx.rotate(pos);
    ctx.lineTo(0, -length);
    ctx.stroke();
    ctx.rotate(-pos);
}
	</script>

    @yield('page-script')
</div>

</body>
</html>