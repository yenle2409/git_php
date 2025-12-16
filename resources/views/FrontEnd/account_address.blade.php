@extends('Layout_user')
@section('title', 'Sổ Địa Chỉ')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@section('content')
    {{-- PHẦN STYLE (GIỮ NGUYÊN) --}}
    <style>
        .single-input label {
            margin-bottom: 6px;
            display: block
        }

        .single-input input,
        .single-input select {
            width: 100%;
            height: 44px;
            border-radius: 10px;
            border: 1px solid #e5e5e5;
            padding: 0 12px
        }

        .single-input select {
            height: 50px
        }

        .single-input label {
            margin-bottom: 8px;
        }

        .single-input input {
            border: 1px solid rgb(232, 232, 232);
            height: 42px;
            border-radius: 10px;
        }

        .single-input select {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            outline: none;
            background: #fff;
            font-size: 14px;
        }

        .single-input select:focus {
            border-color: #c7a17a;
        }

        .nice-select {
            width: 100%;
        }


        .address-grid {
            border: 1px solid #959191;
            border-radius: 14px;
            padding: 18px;
            height: 100%;
            transition: .3s;
            position: relative
        }

        .address-grid p {
            margin-bottom: 15px;
        }

        .address-grid.default {
            border-color: #629d23;
            background: #f4f8ff
        }

        .badge-default {
            background: #629d23;
            color: #fff;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            position: absolute;
            top: 14px;
            right: 14px
        }

        .btn-mini {
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 20px;
            width: 45%;
        }

        .btn-edit {
            color: white;
            background: #629d23;
            border: 1px solid #629d23;
        }

        .btn-delete {
            background: #ffecec;
            color: #e53935;
            border: 1px solid #e53935;
        }
    </style>

    {{-- PHẦN HTML LAYOUT (GIỮ NGUYÊN) --}}
    <div class="account-tab-area-start rts-section-gap">
        <div class="container-2">
            <div class="row">

                {{-- Menu bên trái --}}
                <div class="col-lg-3">
                                        <div class="nav accout-dashborard-nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a href="{{ route(ACCOUNT_INDEX) }}"><button class="nav-link " id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="false"><i class="fa-light fa-user"></i>Thông Tin Chung</button></a>
                        <a href="{{ route(ACCOUNT_ORDERS) }}"><button class="nav-link " id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="true"><i class="fa-regular fa-bag-shopping"></i>Đơn Hàng</button></a>
                        <a href="{{ route(ACCOUNT_ADDRESS) }}"><button class="nav-link active" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false"><i class="fa-sharp fa-regular fa-location-dot"></i>Sổ Địa Chỉ</button></a>
                        <a href="{{ route(ACCOUNT_PASSWORD_FORM) }}"><button class="nav-link" id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="false"><i class="fa-light fa-user"></i>Đổi Mật Khẩu</button></a>
                        <a href="javascript:;"  onclick="event.preventDefault(); document.getElementById('logout-form-user').submit();"><button class="nav-link" id="v-pills-settingsb-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsb" type="button" role="tab" aria-controls="v-pills-settingsb" aria-selected="false"><i class="fa-light fa-right-from-bracket"></i>Đăng Xuất</button></a>
                    </div>
                </div>

                {{-- Nội dung Sổ Địa Chỉ --}}
                <div class="col-lg-9 pl--50">
                    <div class="d-flex justify-content-between mb-4">
                        <h2>Sổ Địa Chỉ</h2>
                        {{-- Nút Thêm mới --}}
                        <button class="rts-btn btn-primary" onclick="openAdd()">+ Thêm địa chỉ</button>
                    </div>

                    <div class="row g-4">
                        @foreach ($addresses as $ad)
                            <div class="col-lg-6">
                                <div class="address-grid {{ $ad->is_default ? 'default' : '' }}">
                                    @if ($ad->is_default)
                                        <span class="badge-default">Mặc định</span>
                                    @endif

                                    <h6 class="mt-2">{{ $ad->receiver_name }}</h6>
                                    <p>{{ $ad->phone }}</p>
                                    <p>{{ $ad->address }}, {{ $ad->district }}, {{ $ad->city }}</p>
                                    <div class="d-flex gap-2 mt-3">
                                        
                                        {{-- NÚT SỬA (ĐÃ SỬA: gọi openEdit và truyền dữ liệu JSON) --}}
                                        <button class="btn-mini btn-edit" type="button" onclick="openEdit({{ $ad->toJson() }})">
                                            Sửa
                                        </button>

                                        {{-- NÚT XOÁ (ĐÃ SỬA: gọi hàm JS deleteAddress) --}}
                                        <button class="btn-mini btn-delete" type="button" onclick="deleteAddress({{ $ad->id }})">
                                            Xoá
                                        </button>
                                        
                                        {{-- Form ẩn để submit DELETE request khi SweetAlert2 xác nhận --}}
                                        <form id="delete-form-{{ $ad->id }}" method="POST"
                                            action="{{ route(ACCOUNT_ADDRESS_DELETE, $ad->id) }}" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL CHUNG CHO THÊM VÀ SỬA --}}
    <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-redius:10px; padding:10px;">
                <form id="addressForm" method="POST">
                    @csrf
                    <input type="hidden" name="is_default" value="0"> 

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Thêm địa chỉ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="single-input">
                            <label for="receiver_name">Họ tên</label>
                            <input id="receiver_name" name="receiver_name">
                        </div>

                        <div class="single-input">
                            <label for="phone">Số điện thoại</label>
                            <input id="phone" name="phone">
                        </div>

                        <div class="single-input" id="single-city">
                            <label for="city">Tỉnh / Thành</label>
                            <select id="city" name="city">
                                <option value="">-- Chọn --</option>
                                @foreach ($cities as $c)
                                    <option value="{{ $c->name_city }}" data-matp="{{ $c->matp }}">
                                        {{ $c->type }} {{ $c->name_city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="single-input"  id="single-district">
                            <label for="district">Quận / Huyện</label>
                            <select id="district" name="district">
                                <option value="">-- Chọn --</option>
                                @foreach ($districts as $d)
                                    <option value="{{ $d->name_district }}" data-matp="{{ $d->matp }}"
                                        style="display:none">
                                        {{ $d->type }} {{ $d->name_district }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="single-input">
                            <label for="address">Địa chỉ chi tiết</label>
                            <input id="address" name="address">
                        </div>

                        <div class="single-input">
                            <label>
                                <input type="checkbox" id="is_default_checkbox" name="is_default" value="1">
                                Đặt làm mặc định
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="rts-btn btn-primary">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- PHẦN JAVASCRIPT (ĐÃ SỬA LỖI ReferenceError, Tối Ưu Hóa Thêm/Sửa, Dùng SweetAlert2) --}}
    <script>
        // Sử dụng sự kiện DOMContentLoaded để đảm bảo mọi thứ đã sẵn sàng
        document.addEventListener('DOMContentLoaded', function() {
            
            // Cấu hình AJAX CSRF Token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // --- 1. KHAI BÁO VÀ KHỞI TẠO DOM ELEMENTS ---
            const addressModal = document.getElementById('addressModal');
            const addressForm = document.getElementById('addressForm');
            const modalTitle = document.getElementById('modalTitle');
            const citySelect = document.getElementById('city');
            const districtSelect = document.getElementById('district');

            const receiverNameInput = document.getElementById('receiver_name');
            const phoneInput = document.getElementById('phone');
            const addressInput = document.getElementById('address');
            const isDefaultCheckbox = document.getElementById('is_default_checkbox');

            // **SỬA LỖI DỨT ĐIỂM ReferenceError:** Khởi tạo Bootstrap Modal ngay sau khi khai báo DOM.
            const bsAddressModal = new bootstrap.Modal(addressModal);


            // --- 2. HÀM UTILITY ---
            window.getMatp = function(city) {
                let opt = [...citySelect.options].find(o => o.value === city);
                return opt ? opt.dataset.matp : null;
            }

            window.filterDistrict = function(city, selectedDistrict = null) {
                let matp = getMatp(city);

                districtSelect.value = '';

                [...districtSelect.options].forEach(o => {
                    if (!o.dataset.matp) return;

                    o.style.display = (o.dataset.matp === matp) ? 'block' : 'none';

                    if (selectedDistrict && o.value === selectedDistrict) {
                        districtSelect.value = selectedDistrict;
                    }
                });
            }

            citySelect.addEventListener('change', () => filterDistrict(citySelect.value));


            // --- 3. HÀM CHỨC NĂNG: THÊM MỚI ---
            window.openAdd = function() {
                addressForm.reset();
                modalTitle.innerText = 'Thêm địa chỉ';
                // Đặt action về route POST/Store
                addressForm.action = '{{ route(ACCOUNT_ADDRESS_STORE) }}'; 
                
                // Loại bỏ input method giả mạo (PUT/PATCH) nếu có
                const methodInput = addressForm.querySelector('input[name="_method"]');
                if (methodInput) methodInput.remove();

                bsAddressModal.show();
            }

            // --- 4. HÀM CHỨC NĂNG: SỬA ĐỊA CHỈ ---
            window.openEdit = function(ad) {
                addressForm.reset();
                modalTitle.innerText = 'Sửa địa chỉ';
                
                addressForm.action = '{{ route(ACCOUNT_ADDRESS_UPDATE, '') }}/' + ad.id; 

                let methodInput = addressForm.querySelector('input[name="_method"]');
                if (!methodInput) {
                    methodInput = document.createElement('input');
                    methodInput.setAttribute('type', 'hidden');
                    methodInput.setAttribute('name', '_method');
                    addressForm.appendChild(methodInput);
                }
                methodInput.value = 'POST'; // Thay đổi method

                // Điền dữ liệu
                receiverNameInput.value = ad.receiver_name;
                phoneInput.value = ad.phone;
                addressInput.value = ad.address;
                
                
                isDefaultCheckbox.checked = ad.is_default == 1;

                // Xử lý Tỉnh/Thành và Quận/Huyện
                citySelect.value = ad.city;
                $('#single-city .current').text(ad.city);
                $('#single-district .current').text(ad.district);
                filterDistrict(ad.city, ad.district);
                
                bsAddressModal.show();
            }

            // --- 5. HÀM CHỨC NĂNG: XÓA (SWEETALERT2 TÙY CHỈNH) ---
            window.deleteAddress = function(id) {
                // Kiểm tra SweetAlert2
                if (typeof Swal === 'undefined') {
                    console.error("SweetAlert2 not found. Falling back to confirm.");
                    if (confirm('Bạn chắc chắn muốn xoá địa chỉ này?')) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                    return;
                }

                Swal.fire({
                    title: 'Xác nhận xóa?',
                    text: "Địa chỉ này sẽ bị xóa vĩnh viễn!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e53935', // Màu đỏ cho Xóa
                    cancelButtonColor: '#629d23', // Màu xanh lá cây cho Hủy
                    confirmButtonText: 'Có, Xóa!',
                    cancelButtonText: 'Hủy bỏ'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit form DELETE ẩn tương ứng
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }
        }); 
        // Kết thúc DOMContentLoaded
    </script>
@endsection