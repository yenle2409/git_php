@extends('Layout_user')

@section('title')
Order Success
@endsection

@section('content')
<div class="rts-section-gap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">

                <!-- ICON -->
                <div class="mb--30">
                    <i class="fa fa-check-circle"
                       style="font-size:80px;color:#28a745;"></i>
                </div>

                <h2 class="mb--20">Đặt hàng thành công 🎉</h2>

                <p class="mb--30">
                    Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đã được ghi nhận.
                </p>

                <!-- ORDER INFO -->
                <div class="order-summary text-left mb--40"
                     style="max-width:500px;margin:0 auto;border:1px solid #eee;padding:20px;border-radius:8px;">

                    <p><strong>Mã đơn hàng:</strong> {{ $order->order_code }}</p>
                    <p><strong>Email:</strong> {{ $order->email }}</p>
                    <p><strong>Số điện thoại:</strong> {{ $order->phone }}</p>
                    <p><strong>Địa chỉ:</strong> {{ $order->address }}</p>
                    <p><strong>Tổng tiền:</strong>
                        <span style="color:#629D23;font-weight:600;">
                            {{ number_format($order->total_price) }} đ
                        </span>
                    </p>

                    <p>
                        <strong>Thanh toán:</strong>
                        @if($order->payment_method === 'cod')
                            Thanh toán khi nhận hàng (COD)
                        @else
                            QR Pay
                        @endif
                    </p>
                </div>

                <!-- ACTION -->
                <div class="d-flex justify-content-center gap-3">
                    <a href="/" class="rts-btn btn-secondary mr--20">
                        Về trang chủ
                    </a>
                    <a href="/shop" class="rts-btn btn-primary">
                        Tiếp tục mua sắm
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
