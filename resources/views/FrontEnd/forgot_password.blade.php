@extends('Layout_user')

@section('title')
Quên mật khẩu
@endsection

@section('content')
<div class="rts-register-area rts-section-gap bg_light-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="registration-wrapper-1">
                    <h2 class="title">Quên Mật Khẩu</h2>

                    @if(session('success'))
                        <p style="color:green;text-align:center">{{ session('success') }}</p>
                    @endif

                    @error('email')
                        <p style="color:red;text-align:center">{{ $message }}</p>
                    @enderror

                    <form action="{{ route(USER_SEND_RESET) }}" method="POST" class="registration-form">
                        @csrf

                        <div class="input-wrapper">
                            <label>Email*</label>
                            <input type="email" name="email" required>
                        </div>

                        <button class="rts-btn btn-primary">
                            Gửi link đặt lại mật khẩu
                        </button>

                        <div class="another-way-to-registration">
                            <p>
                                <a href="{{ route(USER_LOGIN) }}">Quay lại đăng nhập</a>
                            </p>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
