<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ __('Đăng nhập') }}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/img/favicon.png"/>
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
    <!-- Styles -->
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body class="hold-transition login-page">
<div class="col-md-6 col-sm-8 col-12 d-flex justify-content-center  ">
    <div class="login-box" style="max-width:100%; background: white">
    <img src="/frontend/images/logo/logo_admin.png" style="margin-top:20px; width:300px" class="mx-auto d-block" alt="logo">
        <h3 class="text-center" style="padding-top: 10px; font-weight: bold">Đăng Nhập</h3>
        <div class="card-body">
            <div class="form-login">
                @include('partial.message_box_alert')
                {!! Form::open(['method' => 'POST', 'route' => ADMIN_POST_LOGIN]) !!}
                <div class="input-group mb-3">
                    {!! Form::text('email', old('email'), ['class' => 'form-control', 'placeholder' => __('Email') , 'autofocus' => true]) !!}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>

                    @if ($errors->has('email'))
                        <div class="invalid-feedback" style="display:inline;">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </div>
                <div class="input-group mb-3">
                    {!! Form::password('password', ['class' => 'form-control', 'placeholder' => __('Mật khẩu') ]) !!}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                    @if ($errors->has('password'))
                        <div class="invalid-feedback" style="display:inline;">
                            {{ $errors->first('password') }}
                        </div>
                    @endif
                </div>
                <div class="row row-forgot-pasword">

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit"
                                class="btn btn-primary btn-block">{{ __('Đăng nhập') }}</button>
                    </div>
                    <div class="col-md-12">
                        <a href="{{ route(ADMIN_FORGOT_PASSWORD) }}">Quên mật khẩu?</a>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

</div>
</body>

<!-- jQuery -->
<script src="{{asset('/js/lib/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('js/lib/bootstrap.bundle.min.js')}}"></script>
<!-- js  -->
<script src="{{ asset('js/common.js') }}"></script>

</html>
