@extends('Layout_user')

@section('title')
Đặt lại mật khẩu
@endsection

@section('content')
<div class="rts-register-area rts-section-gap bg_light-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="registration-wrapper-1">
                    <h2 class="title">Đặt Lại Mật Khẩu</h2>

                    @error('password')
                        <p style="color:red;text-align:center">{{ $message }}</p>
                    @enderror

                    <form action="{{ route(USER_RESET_PASSWORD) }}" method="POST" class="registration-form">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="input-wrapper">
                            <label>Mật khẩu mới*</label>
                            <input type="password" name="password" required>
                        </div>

                        <div class="input-wrapper">
                            <label>Nhập lại mật khẩu*</label>
                            <input type="password" name="password_confirmation" required>
                        </div>

                        <button class="rts-btn btn-primary">
                            Cập nhật mật khẩu
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
