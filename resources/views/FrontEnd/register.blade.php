@extends('Layout_user')

@section('title')
Register
@endsection

@section('content')
<style>
    label{
        font-size: 17px;
    }
</style>
<div class="rts-register-area rts-section-gap bg_light-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="registration-wrapper-1">
                    <h2 class="title">Đăng Kí Tài Khoản</h2>

                    @if ($errors->any())
                        <p style="color:red;text-align:center">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    <form action="{{ route(USER_REGISTER) }}" method="POST" class="registration-form">
                        @csrf

                        <div class="input-wrapper">
                            <label>Họ Tên*</label>
                            <input type="text" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="input-wrapper">
                            <label>Email*</label>
                            <input type="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="input-wrapper">
                            <label>Username*</label>
                            <input type="username" name="username" value="{{ old('username') }}" required>
                        </div>
                        <div class="input-wrapper">
                            <label>Mật Khẩu*</label>
                            <input type="password" name="password" required>
                        </div>

                        <div class="input-wrapper">
                            <label>Xác Nhận Mật Khẩu*</label>
                            <input type="password" name="password_confirmation" required>
                        </div>

                        <button class="rts-btn btn-primary">
                            Đăng Kí
                        </button>

                        <div class="another-way-to-registration">
                            <p>
                                Bạn đã có tài khoản?
                                <a href="{{ route(USER_LOGIN) }}">Đăng Nhập</a>
                            </p>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
