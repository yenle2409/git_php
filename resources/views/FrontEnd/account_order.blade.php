@extends('Layout_user')

@section('title', 'Đơn hàng của tôi')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@section('content')
    <style>
        /* ===== BẢNG DANH SÁCH & CĂN CHỈNH ===== */
        .table {
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table thead th {
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            text-transform: uppercase;
            font-size: 14px;
            font-weight: 600;
            color: #555;
            vertical-align: middle;
        }

        .table tbody tr {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .table tbody tr:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .table tbody td {
            padding: 15px 10px;
            border-top: none;
            vertical-align: middle;
        }

        /* Loại bỏ border-bottom cho các hàng */
        .table tbody tr td:first-child {
             border-left: 1px solid #eee;
             border-top-left-radius: 8px;
             border-bottom-left-radius: 8px;
        }
        .table tbody tr td:last-child {
             border-right: 1px solid #eee;
             border-top-right-radius: 8px;
             border-bottom-right-radius: 8px;
        }

        /* Căn chỉnh cột Thao Tác */
        .action-column {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }


        /* ===== STATUS COLOR (GIỮ NGUYÊN) ===== */
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        /* Chờ xác nhận */
        .st-1 {
        
            color: #f3c78e
        }
        .st-0 {
        
            color: #000000ff
        }


        /* Đã xác nhận / Đang xử lý */
        .st-2 {
            color: #003f6b
        }

        /* Hoàn thành / Đã nhận hàng */
        .st-3 {
            
            color: #349656ff
        }

        /* Huỷ */
        .st-4 {
            font-weight:bold;
            color: #cd2727ff
        }

        /* ===== BUTTON (CSS ĐẸP HƠN) ===== */
        .btn-mini {
            padding: 6px 14px;
            font-size: 13px;
            border-radius: 25px;
            transition: all 0.3s ease;
            text-align: center;
            border: none;
        }

        .btn-view {
            background: #629D23;
            color: #fff;
            flex: 1;
        }
        .btn-view:hover {
             background: #4f851b;
             color: #fff;
        }

        .btn-cancel {
            background: #e63946;
            color: #fff;
            flex: 1;
        }
        .btn-cancel:hover {
             background: #d42738;
             color: #fff;
        }


        /* ===== CÁC PHẦN KHÁC (GIỮ NGUYÊN) ===== */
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

        .pagination {
            justify-content: center;
        }

        .pagination .page-item.active .page-link {
            background: #629D23;
            border-color: #629D23;
        }

        .pagination .page-link {
            color: #444;
        }

        .modal-header {
            background: #f9f6f2;
        }
        .star-rating label::before, .star-rating label::after{
            background: #00000000!important;
        }
        .star-rating label{
            font-size: 35px!important;
            padding: 0!important;
            margin: 15px 0;
        }
        .review_desc{
            min-height: 70px;
            font-size: 16px;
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
                                <th style="text-align: right;">Thao Tác</th>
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
                                    <td>
                                        <div class="action-column">
                                            <button class="btn btn-mini btn-view" data-bs-toggle="modal"
                                                data-bs-target="#modal{{ $order->order_code }}">
                                                Xem
                                            </button>
                                            @if (in_array($order->order_status,[1,0]))
                                                <button class="btn btn-mini btn-cancel" onclick="cancelOrder('{{ $order->order_code }}')">
                                                    Huỷ
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                {{-- ================= MODAL CHI TIẾT (GIỮ NGUYÊN) ================= --}}
                                <div class="modal fade" id="modal{{ $order->order_code }}">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content" style="border-radius:15px;  padding:10px; min-height:400px;">

                                            <div class="modal-header"style="padding: 20px; background:none;">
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
                                                                    <input type="hidden" value = '' class = "rating-hidden-{{ $item->pro_id }}">
                                                                    <div class="star-rating star-disabled">
                                                                        @for ($i = 5; $i >= 1; $i--)
                                                                            <label data-id = "{{ $item->pro_id }}" data-rate="{{ $i }}" class="rating"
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
                                                                        <textarea name="review_desc" class="form-control mt-2 review_desc" placeholder="Nhận xét"></textarea>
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
                                    <td colspan="4" style="text-align: center;">Chưa có đơn hàng nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $orders->links() }}

                </div>
            </div>
        </div>
    </div>

    <script>
        // Sử dụng sự kiện DOMContentLoaded để đảm bảo mọi thứ đã sẵn sàng
        document.addEventListener('DOMContentLoaded', function() {
            $('.rating').click(function(){
                let data = $(this).data('id');
                let rate =$(this).data('rate');
                $('rating-hidden-' + data).val(rate);
            });

            
            // Cấu hình AJAX CSRF Token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // --- 1. HÀM HỦY ĐƠN HÀNG (DÙNG SWEETALERT2) ---
            window.cancelOrder = function(orderCode) {
                // Kiểm tra SweetAlert2
                if (typeof Swal === 'undefined') {
                    if (confirm('Bạn chắc chắn muốn huỷ đơn hàng #' + orderCode + '?')) {
                        $.post('/account/orders/' + orderCode + '/cancel', () => {
                            location.reload();
                        });
                    }
                    return;
                }

                Swal.fire({
                    title: 'Xác nhận hủy đơn hàng?',
                    text: "Bạn sẽ không thể khôi phục đơn hàng #" + orderCode + " sau khi hủy!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e63946', // Màu đỏ cho Hủy
                    cancelButtonColor: '#629D23', // Màu xanh lá cây cho Giữ lại
                    confirmButtonText: 'Có, Hủy đơn!',
                    cancelButtonText: 'Không, Giữ lại'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Gọi AJAX để hủy đơn
                        $.post('/account/orders/' + orderCode + '/cancel', res => {
                            // Giả định server trả về res.status = 'success' hoặc 'error'
                            if(res && res.success) { 
                                Swal.fire('Đã hủy!', 'Đơn hàng đã được hủy thành công.', 'success')
                                .then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Lỗi!', res.message || 'Không thể hủy đơn hàng.', 'error');
                            }
                        }).fail(() => {
                            Swal.fire('Lỗi!', 'Đã xảy ra lỗi hệ thống khi hủy đơn.', 'error');
                        });
                    }
                });
            }

            // --- 2. HÀM GỬI ĐÁNH GIÁ (GIỮ NGUYÊN LOGIC AJAX) ---
            // --- 2. HÀM GỬI ĐÁNH GIÁ (ĐÃ SỬA LOGIC LẤY DATA TỪ FORM) ---
        
            $('.review-form').submit(function(e) {
                e.preventDefault();
                let form = $(this);
                let modal = form.closest('.modal');
                let wrap = form.closest('.review-wrap');
                
                // Hiển thị thông báo chờ (tùy chọn)
                Swal.fire({
                    title: 'Đang gửi đánh giá...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });


                $.post('/account/orders/' + form.data('code') + '/review', form.serialize(), res => {
                    Swal.close(); // Đóng thông báo chờ
                    if (res && res.success) {
                        // Tái tạo HTML của phần đánh giá đã hoàn thành
                        let stars = '';
                        for (let i = 5; i >= 1; i--) {
                            stars += `<label style="color:${i<=res.rating?'#f5b301':'#ddd'}">★</label>`;
                        }
                        
                        // Cập nhật nội dung
                        let flexGrowDiv = wrap.find('.flex-grow-1');
                        let productName = flexGrowDiv.find('strong').first().text();
                        let orderDetails = flexGrowDiv.find('p').first().text();

                        flexGrowDiv.html(`
                            <strong>${productName}</strong>
                            <p class="mb-1">${orderDetails}</p>
                            <div class="star-rating star-disabled">${stars}</div>
                            <p class="mt-1">${res.comment || 'Không có nhận xét'}</p>
                        `);

                        // Hiển thị thông báo thành công
                        Swal.fire('Thành công!', 'Cảm ơn bạn đã gửi đánh giá.', 'success');
                    } else {
                        Swal.fire('Lỗi!', 'Vui lòng nhập nội dung đánh giá.', 'error');
                    }
                }).fail(() => {
                     Swal.fire('Lỗi!', 'Không thể gửi đánh giá. Vui lòng thử lại.', 'error');
                });
            });
        });
    </script>
@endsection