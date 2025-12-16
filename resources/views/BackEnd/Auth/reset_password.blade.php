<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin - Đặt lại mật khẩu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/img/favicon.png"/>
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>

    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body class="hold-transition login-page">
<div class="col-md-6 col-sm-8 col-12 d-flex justify-content-center">
    <div class="login-box" style="max-width:100%; background:white">

        <img src="/frontend/images/logo/logo_admin.png"
             style="margin-top:20px; width:300px"
             class="mx-auto d-block" alt="logo">

        <h3 class="text-center" style="padding-top:10px;font-weight:bold">
            Đặt lại mật khẩu Admin
        </h3>

        <div class="card-body">
            <div class="form-login">

                @include('partial.message_box_alert')

                {!! Form::open(['method' => 'POST', 'route' => ADMIN_RESET_PASSWORD]) !!}
                {!! Form::hidden('token', $token) !!}

                <div class="input-group mb-3">
                    {!! Form::password('password', [
                        'class' => 'form-control',
                        'placeholder' => 'Mật khẩu mới'
                    ]) !!}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    {!! Form::password('password_confirmation', [
                        'class' => 'form-control',
                        'placeholder' => 'Nhập lại mật khẩu'
                    ]) !!}
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                @error('password')
                    <div class="invalid-feedback d-block text-center">
                        {{ $message }}
                    </div>
                @enderror

                <div class="row mt-3">
                    <div class="col-md-12">
                        <button class="btn btn-success btn-block">
                            Cập nhật mật khẩu
                        </button>
                    </div>
                </div>

                {!! Form::close() !!}

            </div>
        </div>
    </div>
</div>
</body>

<script src="{{asset('/js/lib/jquery.min.js')}}"></script>
<script src="{{asset('js/lib/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('js/common.js') }}"></cript>
</html>
