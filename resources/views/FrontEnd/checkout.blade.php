@extends('Layout_user')

@section('title','Thanh Toán')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
{{-- CSS TÙY CHỈNH CHUNG --}}
<style>
/* ========================= */
/* FORM INPUT STYLES */
/* ========================= */
.single-input {
    margin-bottom: 20px;
}
.single-input label {
    display: block;
    font-weight: 500;
    margin-bottom: 5px;
}
.single-input input[type="text"],
.single-input select {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
}

/* Fix lỗi xô lệch cho City/District */
.half-input-wrapper {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    width: 100%;
}
.half-input-wrapper .single-input {
    flex: 1; 
    min-width: 0; 
    margin-bottom: 0;
}
.half-input-wrapper .single-input select {
    width: 100%;
}

/* ========================= */
/* ADDRESS CARD STYLE */
/* ========================= */
.address-card-wrapper {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 15px;
    margin-bottom: 20px;
}
.address-card {
    border: 2px solid #ddd;
    padding: 15px;
    border-radius: 8px;
    width: 300px;
    cursor: pointer;
    transition: border-color 0.2s, background-color 0.2s;
    position: relative;
    background-color: #f9f9f9;
}
.address-card.selected {
    border-color: #79a206; 
    background-color: #eaf3d9;
    box-shadow: 0 0 5px rgba(121, 162, 6, 0.5);
}
.address-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.address-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}
.address-card-name {
    font-weight: bold;
    color: #333;
}
.address-card-default {
    background-color: #79a206;
    color: white;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 12px;
}
.address-card-info {
    font-size: 14px;
    color: #555;
    line-height: 1.4;
    margin-bottom: 10px;
}
.address-card-actions {
    display: flex;
    gap: 10px;
}
.address-card-actions button {
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    flex: 1;
}
.address-card-edit {
    background-color: #79a206;
    color: white;
    border: none;
}
.address-card-delete {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* ========================= */
/* PAYMENT METHOD CARD STYLE (Giữ nguyên) */
/* ========================= */
.payment-method-wrapper {
    display: flex;
    flex-direction: column; 
    gap: 10px; 
    margin-top: 15px;
}
.payment-card {
    border: 1px solid #ddd;
    padding: 15px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
    background-color: #ffffff;
    display: flex;
    justify-content: space-between; 
    align-items: center;
}
.payment-card.selected {
    border-color: #79a206; 
    background-color: #f0f8e5;
}
.payment-card.disabled-card {
    cursor: not-allowed;
    opacity: 0.6;
}
.payment-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.payment-card-content {
    display: flex;
    flex-direction: column;
    text-align: left;
    flex-grow: 1; 
    margin-left: 10px; 
}
.payment-card-label {
    font-weight: 500;
    color: #333;
    font-size: 16px;
}
.payment-card-icon-container {
    height: 30px;
    min-width: 50px; 
    text-align: right;
}
.icon-momo { color: #ae2a7e; font-weight: bold; font-size: 18px; }
.icon-visa { width: 70px; height: auto; } 
.icon-bank-generic { font-size: 20px; color: #555; }
.nice-select{
    width: 100%;
}
#label-address-type::before{
    display: none;
}
#label-address-type::after{
    display: none;
}
#useNewAddressCheckbox{
    height: 30px;
}
</style>

{{-- Form bao quanh toàn bộ phần Billing Details để gửi dữ liệu --}}
<form id="checkoutForm" action="{{ route(CHECKOUT_PLACE) }}" method="POST">
    @csrf
    <div class="checkout-area rts-section-gap">
        <div class="container">
            <div class="row">

                {{-- ================= LEFT : FORM ================= --}}
                <div class="col-lg-8 pr--40 pr_md--5 pr_sm--5 order-2 order-xl-1 order-lg-2 order-md-2 order-sm-2 mt_md--30 mt_sm--30">

                    {{-- ===== COUPON (Đã dịch) ===== --}}
                    <!-- <div class="coupon-input-area-1">
                        <div class="coupon-area">
                            <div class="coupon-ask cupon-wrapper-1">
                                <button class="coupon-click">Bạn có mã giảm giá? Bấm vào đây để nhập mã của bạn</button>
                            </div>
                            <div class="coupon-input-area cupon1">
                                <div class="inner">
                                    <p class="mt--0 mb--20">Nếu bạn có mã giảm giá, vui lòng áp dụng bên dưới.</p>
                                    <div class="form-area">
                                        <input type="text" id="coupon_code" placeholder="Nhập mã giảm giá...">
                                        <button type="button" class="btn-primary rts-btn" id="applyCoupon">
                                            Áp dụng
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    {{-- ===== BILLING DETAILS (Đã dịch) ===== --}}
                    <div class="rts-billing-details-area">
                        <h3 class="title">Chi Tiết Thanh Toán</h3>

                        {{-- ADDRESS TYPE CHECKBOX (CHỈ HIỂN THỊ 1 CHECKBOX) --}}
                        <div class="single-input mb--20">
                            <input type="checkbox" id="useNewAddressCheckbox" 
                                style="width: 20px; height: 20px; vertical-align: middle;"
                                {{ !$hasSavedAddress ? 'checked' : '' }}>
                            
                            <label for="useNewAddressCheckbox" id="label-address-type" style="margin-left: 10px; font-weight: 500; display: inline-block; vertical-align: middle;">
                                Giao hàng đến Địa chỉ mới
                            </label>
                            
                            <input type="hidden" name="address_type" id="hiddenAddressType" 
                                value="{{ $hasSavedAddress ? 'old' : 'new' }}">
                        </div>

                        {{-- SAVED ADDRESS (Đã dịch) --}}
                        <div id="oldAddress" style="display: none;">
                            <label>Chọn địa chỉ đã lưu</label>
                            <div class="address-card-wrapper">
                                @foreach($addresses as $address)
                                    <div class="address-card selectable-address {{ $loop->first && $hasSavedAddress ? 'selected' : '' }}" 
                                         data-address-id="{{ $address->id }}">
                                        
                                        <input type="radio" 
                                               name="address_id" 
                                               value="{{ $address->id }}" 
                                               {{ $loop->first && $hasSavedAddress ? 'checked' : '' }} 
                                               >

                                        <div class="address-card-header">
                                            <span class="address-card-name">{{ $address->receiver_name }}</span>
                                            @if($address->is_default)
                                                <span class="address-card-default">Mặc định</span>
                                            @endif
                                        </div>
                                        
                                        <div class="address-card-info">
                                            <p style="margin: 0;">{{ $address->phone }}</p>
                                            <p style="margin: 0;">{{ $address->address }}, {{ $address->district ?? 'Quận/Huyện' }}, TP. {{ $address->city ?? 'Tỉnh/Thành phố' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                        {{-- NEW ADDRESS (Đã dịch) --}}
                        <div id="newAddress" style="display: none;">
                            <div class="single-input">
                                <label>Họ và Tên*</label>
                                <input type="text" name="receiver_name" class="new-address-field" >
                            </div>

                            <div class="single-input">
                                <label>Số điện thoại*</label>
                                <input type="text" name="phone" class="new-address-field" >
                            </div>

                            <div class="single-input">
                                <label>Địa chỉ chi tiết (Số nhà, Tên đường)*</label>
                                <input type="text" name="address" class="new-address-field" >
                            </div>

                            {{-- CITY / DISTRICT --}}
                            <div class="half-input-wrapper">
                                <div class="single-input">
                                    <label>Tỉnh/Thành phố*</label>
                                    <select name="city" id="city" class="new-address-field" >
                                        <option value="">Chọn Tỉnh/Thành phố</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city->matp }}">
                                                {{ $city->name_city }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="single-input">
                                    <label>Quận/Huyện*</label>
                                    <select name="district" id="district" class="new-address-field" >
                                        <option value="">Chọn Quận/Huyện</option>
                                        @foreach($districts as $d)
                                            <option value="{{ $d->name_district }}">
                                                {{ $d->name_district }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== PAYMENT METHOD (Đã dịch) ===== --}}
                    <div class="rts-billing-details-area mt--20">
                        <h3 class="title">Phương Thức Thanh Toán</h3>
                        <div class="payment-method-wrapper">
                            {{-- Phương thức 6: Thanh toán khi nhận hàng (COD) --}}
                            <div class="payment-card payment-method-card {{ $hasSavedAddress ? 'selected' : '' }}" data-value="cod">
                                <input type="radio" id="cod" name="payment_method_radio" value="cod" {{ $hasSavedAddress ? 'checked' : '' }}>
                                <div class="payment-card-content">
                                    <div class="payment-card-label">Thanh toán khi nhận hàng (COD)</div>
                                </div>
                                <div class="payment-card-icon-container">
                                    <i class="icon-bank-generic">💰</i> 
                                </div>
                            </div>
                            {{-- Phương thức 1: Chuyển khoản QR --}}
                            <div class="payment-card payment-method-card {{ !$hasSavedAddress ? 'selected' : '' }}" data-value="qr">
                                <input type="radio" id="qr" name="payment_method_radio" value="qr" {{ !$hasSavedAddress ? 'checked' : '' }}>
                                <div class="payment-card-content">
                                    <div class="payment-card-label">Chuyển khoản (qua QR code hoặc số tài khoản)</div>
                                </div>
                                <div class="payment-card-icon-container">
                                    <i class="icon-bank-generic">🏦</i> 
                                </div>
                            </div>



                            {{-- Các phương thức disabled khác --}}
                            <div class="payment-card disabled-card" data-value="momo">
                                <input type="radio" id="momo" name="payment_method_radio" value="momo" disabled>
                                <div class="payment-card-content">
                                    <div class="payment-card-label">Thanh toán bằng MoMo (Chưa hỗ trợ)</div>
                                </div>
                                <div class="payment-card-icon-container">
                                    <span class="icon-momo">MoMo</span>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    {{-- PLACE ORDER BUTTON (Đã dịch) --}}
                    <button type="submit" class="rts-btn btn-primary mt--30" id="placeOrderBtn">ĐẶT HÀNG</button>

                </div>

                {{-- ================= RIGHT : ORDER (Đã dịch) ================= --}}
                <div class="col-lg-4 order-1 order-xl-2 order-lg-1 order-md-1 order-sm-1">
                    <h3 class="title-checkout">Đơn hàng của bạn</h3>

                    <div class="right-card-sidebar-checkout">
                        <div class="top-wrapper">
                            <div class="product">Sản phẩm</div>
                            <div class="price">Giá</div>
                        </div>

                        @foreach($items as $item)
                            <div class="single-shop-list">
                                <div class="left-area">
                                    <a class="thumbnail">
                                        <img src="{{ asset('uploads/product/'.optional($item->product)->product_image) }}"
                                            onerror="this.src='/images/no-image.png'">
                                    </a>
                                    <span class="title">
                                        {{ $item->product_name }} × {{ $item->qty }}
                                    </span>
                                </div>
                                <span class="price">
                                    {{ number_format($item->price * $item->qty) }} đ
                                </span>
                            </div>
                        @endforeach

                        <div class="single-shop-list">
                            <div class="left-area"><span>Tạm tính</span></div>
                            <span class="price">{{ number_format($subtotal) }} đ</span>
                        </div>

                        <div class="single-shop-list">
                            <div class="left-area"><span>Phí vận chuyển</span></div>
                            <span class="price">Miễn phí</span>
                        </div>
                        
                        <div class="single-shop-list" id="coupon-discount-row" style="display:none;">
                            <div class="left-area"><span>Giảm giá (Coupon)</span></div>
                            <span class="price" id="discountValue">0 đ</span>
                        </div>

                        <div class="single-shop-list">
                            <div class="left-area">
                                <span style="font-weight:600">Tổng cộng:</span>
                            </div>
                            <span class="price" id="totalPrice">
                                {{ number_format($total) }} đ
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>

{{-- ================= JS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================
       ADDRESS TYPE CHECKBOX (Logic ổn định)
    ========================= */
    const useNewAddressCheckbox = document.getElementById('useNewAddressCheckbox');
    const hiddenAddressType = document.getElementById('hiddenAddressType');
    const newAddress = document.getElementById('newAddress');
    const oldAddress = document.getElementById('oldAddress');
    
    const newAddressRequiredFields = document.querySelectorAll('#newAddress .new-address-field');
    const oldAddressRadio = document.querySelectorAll('#oldAddress input[name="address_id"]');


    function toggleAddressByCheckbox() {
        const isChecked = useNewAddressCheckbox.checked;

        if (isChecked) {
            // Dùng địa chỉ mới (Checkbox CHECKED)
            oldAddress.style.display = 'none';
            newAddress.style.display = 'block';
            hiddenAddressType.value = 'new';
            
            // Yêu cầu điền cho form mới
            newAddressRequiredFields.forEach(field => field.setAttribute('required', 'required'));
            
            // Bỏ yêu cầu chọn địa chỉ cũ
            oldAddressRadio.forEach(radio => radio.removeAttribute('required'));

        } else {
            // Dùng địa chỉ cũ (Checkbox UNCHECKED)
            oldAddress.style.display = 'block';
            newAddress.style.display = 'none';
            hiddenAddressType.value = 'old';
            
            // Bỏ yêu cầu cho form mới
            newAddressRequiredFields.forEach(field => field.removeAttribute('required'));
            
            // Yêu cầu chọn địa chỉ cũ
            if (oldAddressRadio.length > 0) {
                // Set required cho tất cả radio, nhưng chỉ cần 1 cái được checked là ok
                oldAddressRadio.forEach(radio => radio.setAttribute('required', 'required'));
            }
        }
    }

    if (useNewAddressCheckbox) {
        toggleAddressByCheckbox(); 
        useNewAddressCheckbox.addEventListener('change', toggleAddressByCheckbox);
    }


    /* =========================
       SAVED ADDRESS CARD SELECT
    ========================= */
    const addressCards = document.querySelectorAll('.selectable-address');

    addressCards.forEach(card => {
        card.addEventListener('click', function () {
            addressCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');

            const radio = this.querySelector('input[name="address_id"]');
            if (radio) {
                radio.checked = true;
            }
        });
    });


    /* =========================
       APPLY COUPON
    ========================= */
    
    $('#applyCoupon').on('click', function() {
        const couponCode = $('#coupon_code').val();
        
        if (!couponCode) {
            Swal.fire('Lỗi', 'Vui lòng nhập mã giảm giá.', 'error');
            return;
        }

        $.ajax({
            url: "{{ route(CHECKOUT_APPLY_COUPON) }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                code: couponCode
            },
            success: function(response) {
                if (response.status === 'success') {
                    $('#discountValue').text('- ' + response.discount_format);
                    $('#totalPrice').text(response.total_format);
                    $('#coupon-discount-row').show();
                    Swal.fire('Thành công', 'Áp dụng mã giảm giá thành công!', 'success');
                } else {
                    $('#coupon-discount-row').hide();
                    Swal.fire('Lỗi', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Lỗi', 'Đã xảy ra lỗi khi áp dụng mã giảm giá.', 'error');
            }
        });
    });

    /* =========================
       PAYMENT METHOD SELECT
    ========================= */
    const paymentCards = document.querySelectorAll('.payment-card');
    const paymentRadios = document.querySelectorAll('input[name="payment_method_radio"]');
    let selectedPayment = document.querySelector('input[name="payment_method_radio"]:checked') 
                            ? document.querySelector('input[name="payment_method_radio"]:checked').value 
                            : 'cod';

    paymentCards.forEach(card => {
        card.addEventListener('click', function () {
            if (this.classList.contains('disabled-card')) {
                Swal.fire('Thông báo', 'Phương thức thanh toán này hiện chưa khả dụng. Vui lòng chọn COD hoặc Chuyển khoản QR.', 'info');
                return;
            }
            paymentCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');

            const radio = this.querySelector('input[name="payment_method_radio"]');
            if (radio) {
                radio.checked = true;
                selectedPayment = radio.value; 
            }
        });
    });

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            selectedPayment = this.value;
            paymentCards.forEach(c => c.classList.remove('selected'));
            this.closest('.payment-card').classList.add('selected');
        });
    });

    /* =========================
       PLACE ORDER
    ========================= */
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const checkoutForm = document.getElementById('checkoutForm');

    if (placeOrderBtn && checkoutForm) {
        placeOrderBtn.addEventListener('click', function (e) {
            e.preventDefault();

            const currentAddressType = hiddenAddressType.value; 
            let formIsValid = checkoutForm.reportValidity(); 

            if (!formIsValid) {
                 Swal.fire('Lỗi', 'Vui lòng điền đầy đủ thông tin bắt buộc.', 'error');
                 return;
            }

            // Validation bổ sung: nếu là địa chỉ cũ, cần kiểm tra đã chọn radio chưa
            if (currentAddressType === 'old') {
                const selectedAddressId = document.querySelector('input[name="address_id"]:checked');
                if (!selectedAddressId) {
                     Swal.fire('Lỗi', 'Vui lòng chọn một địa chỉ giao hàng đã lưu.', 'error');
                     return;
                }
            }
            
            const formData = new FormData(checkoutForm);
            formData.append('payment_method', selectedPayment);
            
            fetch(checkoutForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    Swal.fire('Lỗi', data.error, 'error');
                } else if (data.qr_url) {
                    window.location.href = data.qr_url;
                } else if (data.success_url) {
                    window.location.href = data.success_url;
                    
                }
            })
            .catch(error => {
                console.error('Lỗi:', error);
                Swal.fire('Lỗi', 'Đã xảy ra lỗi trong quá trình đặt hàng.', 'error');
            });
        });
    }
});
</script>

@endsection