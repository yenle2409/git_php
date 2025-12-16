@extends('Layout_user')

@section('title')
QR Payment
@endsection

@section('content')
<div class="rts-section-gap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">

                <h3 class="mb--20">Thanh toán bằng QR</h3>
                <p class="mb--30">
                    Vui lòng quét mã QR bên dưới để hoàn tất thanh toán
                </p>

                <!-- QR IMAGE -->
                <div class="qr-box mb--30">
                    {{-- QR demo – sau này thay bằng QR thật --}}
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=ORDER_{{ $order->order_code }}"
                         alt="QR Payment"
                         style="border:1px solid #eee;padding:10px;">
                </div>

                <!-- ORDER INFO -->
                <div class="order-info mb--30">
                    <p><strong>Mã đơn hàng:</strong> {{ $order->order_code }}</p>
                    <p><strong>Tổng tiền:</strong> {{ number_format($order->total_price) }} đ</p>
                </div>

                <!-- CONFIRM -->
                <form method="POST"
                      action="{{ route(CHECKOUT_QR_CONFIRM, $order->order_code) }}">
                    @csrf
                    <button class="rts-btn btn-primary">
                        Tôi đã thanh toán
                    </button>
                </form>

                <p class="mt--20 text-muted">
                    Sau khi thanh toán thành công, vui lòng bấm xác nhận
                </p>

            </div>
        </div>
    </div>
</div>
@endsection
