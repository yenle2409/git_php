<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="/images/favicon.ico" />
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
    <title>{{ __('messages.common.forgot_password') }}</title>

    <!-- Styles -->
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body class="hold-transition login-page">

    <div class="col-md-6 col-sm-8 col-12 d-flex justify-content-center  ">
        <div class="login-box" style="max-width:100%">
            <!-- /.login-logo -->
            <img src="https://app-v2.pgcfulfill.com/static/media/logo-pgf.7617b683.png" alt="logo" class="logo-login d-block mx-auto">

            <div class="card-body">
                <div class="d-flex justify-content-center row-login-register">
                    <div role="tab" aria-disabled="false" aria-selected="true" tabindex="0" class="ant-tabs-tab-active ant-tabs-tab" id="tab-1" aria-controls="tabpane-1">Forgot Password</div>

                </div>
                <div class="form-login">
                    @include('partial.message_box_alert')
                    <form action="{{route(ADMIN_POST_SEND_MAIL_FORGOT_PASSWORD)}}" method="post">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="text" name="email" class="form-control" value="{{ old('email') }}" autocomplete="email" autofocus placeholder="{{ __('messages.common.email_address') }}">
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
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-block">{{ __('messages.common.request_new_password') }}</button>
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>
                    <p class="mt-3 mb-1">
                        <a href="{{ route(ADMIN_LOGIN) }}">{{ __('messages.common.login') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ./wrapper -->
    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="{{asset('/js/lib/jquery.min.js')}}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{asset('js/lib/bootstrap.bundle.min.js')}}"></script>
    <!-- js  -->
    <script src="{{ asset('js/common.js') }}"></script>

</body>

</html>