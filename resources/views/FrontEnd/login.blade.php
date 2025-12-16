@extends('Layout_user')

@section('title')
Login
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
                    <h2 class="title">Đăng Nhập Tài Khoản</h2>

                    {{-- MESSAGE --}}
                    @if(session('success'))
                        <p style="color:green;text-align:center">{{ session('success') }}</p>
                    @endif

                    @error('email')
                        <p style="color:red;text-align:center">{{ $message }}</p>
                    @enderror

                    <form action="{{ route(USER_LOGIN) }}" method="POST" class="registration-form">
                        @csrf

                        <div class="input-wrapper">
                            <label>Email*</label>
                            <input type="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="input-wrapper">
                            <label>Mật Khẩu*</label>
                            <input type="password" name="password" required>
                        </div>

                        <button class="rts-btn btn-primary">
                            Đăng Nhập
                        </button>

                        <div class="another-way-to-registration">
                            <p style="text-align:right">
                                <a href="{{ route(USER_FORGOT_PASSWORD) }}">Quên mật khẩu?</a>
                            </p>

                            <p>
                                Bạn chưa có tài khoản?
                                <a href="{{ route(USER_REGISTER) }}">Đăng kí</a>
                            </p>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
