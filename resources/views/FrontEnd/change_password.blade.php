@extends('Layout_user')

@section('title')
Login
@endsection

@section('content')
<style>
    .single-input label{
        margin-bottom: 10px;
    }
</style>
    <div class="account-tab-area-start rts-section-gap">
        <div class="container-2">
            <div class="row">
                <div class="col-lg-3">
                    <div class="nav accout-dashborard-nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a href="{{ route(ACCOUNT_INDEX) }}"><button class="nav-link " id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="false"><i class="fa-light fa-user"></i>Thông Tin Chung</button></a>
                        <a href="{{ route(ACCOUNT_ORDERS) }}"><button class="nav-link " id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false"><i class="fa-regular fa-bag-shopping"></i>Đơn Hàng</button></a>
                        <a href="{{ route(ACCOUNT_ADDRESS) }}"><button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false"><i class="fa-sharp fa-regular fa-location-dot"></i>Sổ Địa Chỉ</button></a>
                        <a href="{{ route(ACCOUNT_PASSWORD_FORM) }}"><button class="nav-link active" id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="true"><i class="fa-light fa-user"></i>Đổi Mật Khẩu</button></a>
                        <a href="javascript:;"  onclick="event.preventDefault(); document.getElementById('logout-form-user').submit();"><button class="nav-link" id="v-pills-settingsb-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsb" type="button" role="tab" aria-controls="v-pills-settingsb" aria-selected="false"><i class="fa-light fa-right-from-bracket"></i>Đăng Xuất</button></a>
                    </div>
                </div>
                <div class="col-lg-9 pl--50 pl_md--10 pl_sm--10 pt_md--30 pt_sm--30">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade  show active" id="v-pills-settingsa" role="tabpanel" aria-labelledby="v-pills-settingsa-tab" tabindex="0">
                            <form method="POST"
                                action="{{ route(ACCOUNT_PASSWORD_CHANGE) }}"
                                class="account-details-area">
                                @csrf

                                <h2 class="title">Đổi Mật Khẩu</h2>

                                <div class="single-input">
                                    <label>Mật khẩu hiện tại</label>
                                    <input type="password"
                                        name="current_password"
                                        placeholder="Nhập mật khẩu hiện tại">
                                    @error('current_password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="single-input">
                                    <label>Mật khẩu mới</label>
                                    <input type="password"
                                        name="password"
                                        placeholder="Nhập mật khẩu mới">
                                </div>

                                <div class="single-input">
                                    <label>Xác nhận mật khẩu mới</label>
                                    <input type="password"
                                        name="password_confirmation"
                                        placeholder="Nhập lại mật khẩu mới">
                                </div>

                                <button class="rts-btn btn-primary">
                                    Đổi mật khẩu
                                </button>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="v-pills-settingsb" role="tabpanel" aria-labelledby="v-pills-settingsb-tab" tabindex="0">...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
