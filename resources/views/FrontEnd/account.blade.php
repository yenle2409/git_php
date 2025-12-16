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
                        <a href="{{ route(ACCOUNT_INDEX) }}"><button class="nav-link active" id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="true"><i class="fa-light fa-user"></i>Thông Tin Chung</button></a>
                        <a href="{{ route(ACCOUNT_ORDERS) }}"><button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false"><i class="fa-regular fa-bag-shopping"></i>Đơn Hàng</button></a>
                        <a href="{{ route(ACCOUNT_ADDRESS) }}"><button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false"><i class="fa-sharp fa-regular fa-location-dot"></i>Sổ Địa Chỉ</button></a>
                        <a href="{{ route(ACCOUNT_PASSWORD_FORM) }}"><button class="nav-link" id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="false"><i class="fa-light fa-user"></i>Đổi Mật Khẩu</button></a>
                        <a href="javascript:;"  onclick="event.preventDefault(); document.getElementById('logout-form-user').submit();"><button class="nav-link" id="v-pills-settingsb-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsb" type="button" role="tab" aria-controls="v-pills-settingsb" aria-selected="false"><i class="fa-light fa-right-from-bracket"></i>Đăng Xuất</button></a>
                    </div>
                </div>
                <div class="col-lg-9 pl--50 pl_md--10 pl_sm--10 pt_md--30 pt_sm--30">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade  show active" id="v-pills-settingsa" role="tabpanel" aria-labelledby="v-pills-settingsa-tab" tabindex="0">
                            <form method="POST"
                                action="{{ route(ACCOUNT_UPDATE) }}"
                                class="account-details-area">
                                @csrf

                                <h2 class="title">Thông Tin Tài Khoản</h2>

                                <div class="input-half-area">
                                    <div class="single-input">
                                        <label>Họ Tên</label>
                                        <input type="text"
                                            name="name"
                                            value="{{ old('name', $user->name) }}"
                                            placeholder="Nhập Họ Tên">
                                    </div>

                                    <div class="single-input">
                                        <label>Số Điện Thoại</label>
                                        <input type="text"
                                            name="phone"
                                            value="{{ old('phone', $user->phone) }}"
                                            placeholder="Nhập Số Điện Thoại">
                                    </div>
                                </div>

                                <div class="input-half-area">
                                    <div class="single-input">
                                        <label>Ngày Sinh</label>
                                        <input type="date"
                                            name="dob"
                                            value="{{ old('dob', $user->dob) }}">
                                    </div>

                                    <div class="single-input" style="display:grid;">
                                        <label>Giới Tính</label>
                                        <select name="gender">
                                            <option value="">-- Chọn Giới Tính --</option>
                                            <option value="1" {{ $user->gender == 1 ? 'selected' : '' }}>Nam</option>
                                            <option value="2" {{ $user->gender == 2 ? 'selected' : '' }}>Nữ</option>
                                            <option value="3" {{ $user->gender == 3 ? 'selected' : '' }}>Khác</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="single-input">
                                    <label>Email</label>
                                    <input type="email"
                                        value="{{ $user->email }}"
                                        disabled>
                                </div>

                                <div class="single-input">
                                    <label>Username</label>
                                    <input type="text"
                                        value="{{ $user->username }}"
                                        disabled>
                                </div>

                                <button class="rts-btn btn-primary">
                                    Lưu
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
