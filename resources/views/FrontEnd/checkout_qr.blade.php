@extends('Layout_user')

@section('title','QR Payment')

@section('content')
<div class="container rts-section-gap text-center">
    <h3>Quét mã QR để thanh toán</h3>

    <img src="/frontend/images/qr-demo.png"
         style="max-width:300px;margin:30px auto">

    <p>Sau khi thanh toán thành công, bấm xác nhận bên dưới</p>

    <form method="POST" action="{{ route(CHECKOUT_QR_CONFIRM) }}">
        @csrf
        <button class="rts-btn btn-primary">
            Tôi đã thanh toán
        </button>
    </form>
</div>
@endsection
