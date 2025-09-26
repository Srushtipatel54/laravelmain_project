<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    {{--one signal code starts--}}
    <link rel="manifest" href="../../../OneSignal-Web-SDK-HTTPS-Integration-Files/manifest.json" />
    <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
    <script>
        var OneSignal = window.OneSignal || [];
        OneSignal.push(function() {
            OneSignal.init({
                appId:"161a2c37-2c54-45d1-973e-090e627fd658"
            });
        });
    </script>
    {{--one signal code ends--}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker3.standalone.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="/js/jquery.js"></script>
    <script src="/js/jquery.datetimepicker.full.js"></script>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    {{--    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
        <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>--}}

    {{--<script>

        $(document).ready(function() {
            function disableBack() { window.history.forward() }

            window.onload = disableBack();
            window.onpageshow = function(evt)
            {
                if (evt.persisted) disableBack()
            }
        });
    </script>--}}
    <link rel="stylesheet" type="text/css" href="../../../web-audio-recorder/style.css">
    <link rel="stylesheet" type="text/css" href="../../../web-audio-recorder/sectioncss.css">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Home') }}</title>

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">


</head>
<body>

<div id="app">
    <nav class="navbar navbar-default navbar-static-top">
        <div >
            <div class="navbar-header col-md-12">

                {{--<!-- Collapsed Hamburger -->--}}
                {{--<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"--}}
                        {{--data-target="#app-navbar-collapse" aria-expanded="false">--}}
                    {{--<span class="sr-only">Toggle Navigation</span>--}}
                    {{--<span class="icon-bar"></span>--}}
                    {{--<span class="icon-bar"></span>--}}
                    {{--<span class="icon-bar"></span>--}}
                {{--</button>--}}

                <!-- Branding Image -->
                <a class="navbar-brand" href="{{ url('/home') }}">
				<img height = "40px" src="{{env('APP_URL')}}/images/new_logo.png" class="light-logo" alt="homepage" style="margin-top: 8px;"/>
                </a>
            </div>

            {{--logout sidebar starts--}}

            <div class="collapse navbar-collapse" id="app-navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    @if(\Illuminate\Support\Facades\Auth::user())
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                               aria-expanded="false" aria-haspopup="true" style="font-size: 20px;">
                                <img src="/admin/assets/images/users/user.png" alt="user" class="profile-pic"
                                     style="width:42px;"/>
                                <span style="background-color: snow;"> {{\Illuminate\Support\Facades\Auth::user()->username}}</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right scale-up">
                                <ul class="dropdown-user">
                                    <li style="font-size:17px;">
                                        <a href="{{ route('logout') }}"
                                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                            Logout
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                              style="display: none;">
                                            {{ csrf_field() }}
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>

            {{--logout sidebar ends--}}
        </div>
    </nav>


    @yield('content')

</div>

<!-- Scripts -->

<script src="{{ asset('js/app.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js"></script>
<script>
    $(document).ready(function () {
        $('.input-daterange').datepicker({
            format: 'yyyy-mm-dd',
            todayBtn: "linked",
            clearBtn: true,
            multidate: false
        });
    });
</script>

<style>
    .to {
        margin-bottom: 0;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.25;
        color: #495057;
        text-align: center;
        background-color: #e9ecef;
        border: 1px solid rgba(0, 0, 0, .15);
        float: left;
        padding: 5px 12px;
        width: 5%;
        height: 30px;
    }

    .datepickercustom {
        height: 30px;
        width: 15%
    }

    .input-daterange input:first-child {
        border-radius: 0;
    }
</style>
<style>
    .panel-group .panel-heading + .panel-collapse > .panel-body {
        border: 1px solid #ddd;
    }

    .panel-group,
    .panel-group .panel,
    .panel-group .panel-heading,
    .panel-group .panel-heading a,
    .panel-group .panel-title,
    .panel-group .panel-title a,
    .panel-group .panel-body,
    .panel-group .panel-group .panel-heading + .panel-collapse > .panel-body {
        border-radius: 2px;
        border: 0;
    }

    .panel-group .panel-heading {
        padding: 0;
    }

    .panel-group .panel-heading a {
        display: block;
        /*background: #668bb1;*/
        color: #ffffff;
        padding: 15px;
        text-decoration: none;
        position: relative;
        background: #668bb1;
    }

    .panel-group .panel-heading a.collapsed {
        background: #eeeeee;
        color: inherit;
    }

    .panel-group .panel-heading a:after {
        content: '-';
        position: absolute;
        right: 20px;
        top: 5px;
        font-size: 30px;
    }

    .panel-group .panel-heading a.collapsed:after {
        content: '+';
    }

    .panel-group .panel-collapse {
        margin-top: 5px !important;
    }

    .panel-group .panel-body {
        background: #ffffff;
        padding: 15px;
    }

    .panel-group .panel {
        background-color: transparent;
    }

    .panel-group .panel-body p:last-child,
    .panel-group .panel-body ul:last-child,
    .panel-group .panel-body ol:last-child {
        margin-bottom: 0;
    }

    .navbar-brand {
        width: 100%;padding: 0;
    }

    .navbar-brand img {
        /*margin: 0 auto;*/
    }

    .navbar {
        background-image: url('{{env('APP_URL')}}/images/Header bg.png');
        margin-bottom: 0;
    }
</style>
</body>
</html>
