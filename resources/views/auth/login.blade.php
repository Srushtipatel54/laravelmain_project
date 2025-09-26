@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="inner-body">
            {{--<div style="background-image: url('{{env('APP_URL')}}/images/Login-Graphics.jpg');height: 390px;"></div>--}}
            <div class="col-md-6 col-md-offset-3 login-box" style = "width: 600px;">
                <div class="col-md-5 login-left">
                    {{--<img src="../images/Login-Graphics.png">--}}
                </div>

                <div class="col-md-6 login-right">
                    <div class="panel-heading"></div>

                    <div class="panel-body">
                        <form class="form-horizontal" method="POST" action="{{ route('login') }}">
                            {{ csrf_field() }}

                            <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                                <label for="email" class="control-label">E-Mail Address</label>

                                <div class="">
                                    <input id="email" type="email" class="form-control" name="email"
                                           value="{{ old('email') }}" required autofocus>

                                    @if ($errors->has('email'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                                <label for="password" class="control-label">Password</label>

                                <div class="">
                                    <input id="password" type="password" class="form-control" name="password" required>

                                    @if ($errors->has('password'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox"
                                                   name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-6 col-md-offset-3">
                                    <button type="submit" class="btn login-button col-md-12">
                                        Login
                                    </button>
                                </div>
                            </div>

                            <div class="form-group forgot">
                                <a class="btn btn-link" href="{{ route('password.request') }}">
                                    <b>Forgot Your Password?</b>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection

<style>
    .content-body {
        background-image: url('{{env('APP_URL')}}/images/BG.png');
        height: 92.2%;
        padding: 100px 0 0;
        background-size: cover;
        background-repeat: no-repeat;
    }

    .login-box {
        background-image: url('{{env('APP_URL')}}/images/login-back.png');
    }

    {{--.login-right {background-image: url('{{env('APP_URL')}}/images/bg-login_1.png');background-size: cover;background-repeat: no-repeat;padding-top: 22px;}--}}
    {{--.login-left {background-image: url('{{env('APP_URL')}}/images/Login-Graphics.png'); height: 379px;--}}
        {{--background-size: cover;}--}}
    .forgot {
        text-align: center;
    }

    .login-button {
        background-color: #ed7239;
        border-color: #ed7239;
        color: #fff;
    }

    .login-box {
        min-height: 415px;
        background-size: cover;
    }

    .login-right .panel-body {
        padding-top: 30px;
        padding-left: 30px;
    }

    @media screen and (max-width: 767px) {
        .content-body {
            height: auto;
        }
    }

    @media screen and (max-width: 420px) {
        .login-box {
            background-image: none
        }
    }

</style>