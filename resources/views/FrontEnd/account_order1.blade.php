@extends('Layout_user')

@section('title', 'Đơn hàng của tôi')

@section('content')
    <style>
        /* ===== STATUS COLOR ===== */
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .st-1 {
            background: #f3c78e;
            color: #5a3a00
        }

        /* Đặt hàng */
        .st-2 {
            background: #a7c7e7;
            color: #003f6b
        }

        /* Vận chuyển */
        .st-3 {
            background: #b7e4c7;
            color: #1b4332
        }

        /* Hoàn thành */
        .st-4 {
            background: #f4a6a6;
            color: #7b0000
        }

        /* Huỷ */

        /* ===== BUTTON ===== */
        .btn-mini {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 20px;
        }

        .btn-view {
            background: #629D23;
            color: #fff;
            width: 50%;
        }

        .btn-cancel {
            background: #e63946;
            color: #fff;
            width: 50%;
        }

        /* ===== STAR ===== */
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 6px;
        }

        .star-rating input {
            display: none
        }

        .star-rating label {
            font-size: 26px;
            color: #ddd;
            cursor: pointer;
            transition: .2s;
        }

        .star-rating input:checked~label,
        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #f5b301;
            transform: scale(1.25);
        }

        .star-disabled label {
            cursor: default;
        }

        /* ===== PAGINATION ===== */
        .pagination {
            justify-content: center;
        }

        .pagination .page-item.active .page-link {
            background: #3EB75E;
            border-color: #3EB75E;
        }

        .pagination .page-link {
            color: #444;
        }

        /* ===== MODAL ===== */
        .modal-header {
            background: #f9f6f2;
        }
    </style>

    <div class="account-tab-area-start rts-section-gap">
        <div class="container-2">
            <div class="row">

                {{-- SIDEBAR --}}
                <div class="col-lg-3">
                    <div class="nav accout-dashborard-nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a href="{{ route(ACCOUNT_INDEX) }}"><button class="nav-link " id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="false"><i class="fa-light fa-user"></i>Thông Tin Chung</button></a>
                        <a href="{{ route(ACCOUNT_ORDERS) }}"><button class="nav-link active" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="true"><i class="fa-regular fa-bag-shopping"></i>Đơn Hàng</button></a>
                        <a href="{{ route(ACCOUNT_ADDRESS) }}"><button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false"><i class="fa-sharp fa-regular fa-location-dot"></i>Sổ Địa Chỉ</button></a>
                        <a href="{{ route(ACCOUNT_PASSWORD_FORM) }}"><button class="nav-link" id="v-pills-settingsa-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsa" type="button" role="tab" aria-controls="v-pills-settingsa" aria-selected="false"><i class="fa-light fa-user"></i>Đổi Mật Khẩu</button></a>
                        <a href="javascript:;"  onclick="event.preventDefault(); document.getElementById('logout-form-user').submit();"><button class="nav-link" id="v-pills-settingsb-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settingsb" type="button" role="tab" aria-controls="v-pills-settingsb" aria-selected="false"><i class="fa-light fa-right-from-bracket"></i>Đăng Xuất</button></a>
                    </div>
                </div>

                {{-- CONTENT --}}
                <div class="col-lg-9 pl--50">
                    <h2 class="title mb-4">Đơn hàng của tôi</h2>

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Ngày</th>
                                <th>Trạng thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>#{{ $order->order_code }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge-status st-{{ $order->order_status }}">
                                            {{ orderStatusText($order->order_status) }}
                                        </span>
                                    </td>
                                    <td class="text-end" style="display:flex;">
                                        <button class="btn btn-mini btn-view" data-bs-toggle="modal"
                                            data-bs-target="#modal{{ $order->order_code }}">
                                            Xem
                                        </button>
                                        @if ($order->order_status == 1)
                                            <button class="btn btn-mini btn-cancel" data-code="{{ $order->order_code }}">
                                                Huỷ
                                            </button>
                                        @endif
                                    </td>
                                </tr>

                                {{-- ================= MODAL ================= --}}
                                <div class="modal fade" id="modal{{ $order->order_code }}">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Đơn hàng #{{ $order->order_code }}</h5>
                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                @foreach ($order->details ?? [] as $item)
                                                    <div class="d-flex border-bottom pb-3 mb-3 review-wrap"
                                                        data-pro="{{ $item->pro_id }}">
                                                        <img src="{{ asset('uploads/product/' . $item->product->product_image) }}"
                                                            width="70" style="width:100px; height:100px" class="me-3 rounded">

                                                        <div class="flex-grow-1">
                                                            <strong>{{ $item->product->product_name }}</strong>
                                                            <p class="mb-1">SL: {{ $item->order_de_qty }} |
                                                                {{ number_format($item->order_de_price) }}đ</p>

                                                            @if ($order->order_status == 3)
                                                                @if ($item->review)
                                                                    {{-- REVIEW DONE --}}
                                                                    <div class="star-rating star-disabled">
                                                                        @for ($i = 5; $i >= 1; $i--)
                                                                            <label
                                                                                style="color:{{ $i <= $item->review->review_rating ? '#f5b301' : '#ddd' }}">★</label>
                                                                        @endfor
                                                                    </div>
                                                                    <p class="mt-1">{{ $item->review->review_desc }}</p>
                                                                @else
                                                                    {{-- REVIEW FORM --}}
                                                                    <form class="review-form"
                                                                        data-code="{{ $order->order_code }}">
                                                                        <input type="hidden" name="pro_id"
                                                                            value="{{ $item->pro_id }}">
                                                                        <div class="star-rating">
                                                                            @for ($i = 5; $i >= 1; $i--)
                                                                                <input type="radio" name="rating"
                                                                                    value="{{ $i }}"
                                                                                    id="s{{ $i }}{{ $item->pro_id }}">
                                                                                <label
                                                                                    for="s{{ $i }}{{ $item->pro_id }}">★</label>
                                                                            @endfor
                                                                        </div>
                                                                        <textarea name="review_desc" class="form-control mt-2" placeholder="Nhận xét"></textarea>
                                                                        <button class="btn btn-mini btn-view mt-2">Gửi đánh
                                                                            giá</button>
                                                                    </form>
                                                                @endif
                                                            @endif

                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                {{-- ================= END MODAL ================= --}}

                            @empty
                                <tr>
                                    <td colspan="4">Chưa có đơn hàng</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $orders->links() }}

                </div>
            </div>
        </div>

        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // CANCEL
            $('.btn-cancel').click(function() {
                if (!confirm('Bạn chắc chắn huỷ đơn này?')) return;
                $.post('/account/orders/' + $(this).data('code') + '/cancel', () => {
                    location.reload();
                });
            });

            // REVIEW
            $('.review-form').submit(function(e) {
                e.preventDefault();
                let form = $(this);
                let modal = form.closest('.modal');
                let wrap = form.closest('.review-wrap');

                $.post('/account/orders/' + form.data('code') + '/review', form.serialize(), res => {
                    let stars = '';
                    for (let i = 5; i >= 1; i--) {
                        stars += `<label style="color:${i<=res.rating?'#f5b301':'#ddd'}">★</label>`;
                    }
                    wrap.html(`
        <div class="star-rating star-disabled">${stars}</div>
        <p class="mt-1">${res.comment}</p>
    `);
                    modal.modal('hide');
                });
            });
        </script>
    @endsection
