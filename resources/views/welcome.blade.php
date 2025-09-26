@extends('layouts.app')

@section('content')
    <html lang="{{ app()->getLocale() }}">

    <div class="container">
        <div class="row">
            {{--<button class="btn btn-default"--}}
                    {{--style="float: right;padding: 2px 25px;font-size: 20px;margin-top: 15px;background-color: #ed7239; border-color: #ed7239;">--}}
                {{--<a href="{{route('login')}}" style="color: #fff;"><b>Login</b></a>--}}
            {{--</button>--}}

            <a href="{{route('login')}}" style="color: #fff;"><button class="btn btn-default"
                                                                      style="color: white;float: right;padding: 2px 25px;font-size: 20px;margin-top: 15px;background-color: #ed7239; border-color: #ed7239;">
                    <b>Login</b>
                </button></a>

           <div class="col-md-8 col-md-offset-2">
                <div class="flex-center position-ref full-height">
                    <div class="content">
                        <body style="background-image: url('{{env('APP_URL')}}/images/BG.png'); background-repeat: no-repeat; background-size: 100% auto; background-position-y: -109px; ">
                       <!--  <div class="flex-center position-ref full-height">
                            <div class="content">
                                <div class="title m-b-md"
                                     style="font-size: 50px;text-align: center;margin-top: 25%; color: #ffce19">
                                    Welcome to FotonVR
                                    <div style="font-size: x-large;color: snow"> science in virtual reality</div>
                                </div>
                            </div>
                        </div>-->
                        </body>
                    </div>
                </div>
            </div> 
        </div>
    </div>
    </html>
@endsection

<style>
    .login-button {
        background-color: #ed7239;
        border-color: #ed7239;
        color: #fff;
    }
</style>
