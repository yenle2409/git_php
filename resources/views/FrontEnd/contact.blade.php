@extends('Layout_user')
@section('title')
Liên hệ
@endsection
@section('content')

<div class="rts-map-contact-area rts-section-gap2">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="bg_light-1 contact-form-wrapper-bg">
                    <div class="row">

                        {{-- CỘT 1: FORM LIÊN HỆ (chiếm 7/12 cột) --}}
                        <div class="col-lg-7 pr--30 pr_md--10 pr_sm--5">
                            <div class="contact-form-wrapper-1">
                                <h3 class="title mb--50">Gửi Yêu Cầu Liên Hệ</h3>
                                
                                {{-- FORM ĐÃ ĐƯỢC THÊM VALIDATION CƠ BẢN VÀ CSRF --}}
                                <form action="{{ route(CONTACT_FORM) }}" method="POST" class="contact-form-1">
                                    @csrf 
                                    
                                    <div class="contact-form-wrapper--half-area">
                                        {{-- Tên --}}
                                        <div class="single">
                                            <input type="text" name="name" placeholder="Tên*" required>
                                        </div>
                                        {{-- Email --}}
                                        <div class="single">
                                            {{-- Dùng type="email" và thêm required --}}
                                            <input type="email" name="email" placeholder="Email*" required>
                                        </div>
                                    </div>
                                    
                                    {{-- Tiêu đề --}}
                                    <div class="single">
                                        {{-- Đổi type="title" sang type="text" và thêm required --}}
                                        <input type="text" name="subject" placeholder="Tiêu đề*" required>
                                    </div>

                                    {{-- Nội dung --}}
                                    {{-- Thêm required --}}
                                    <textarea name="content" placeholder="Nội dung tin nhắn*" required></textarea>
                                    
                                    <button class="rts-btn btn-primary mt--20" type="submit">Gửi Tin Nhắn</button>
                                </form>
                            </div>
                        </div>

                        {{-- CỘT 2: KHU VỰC BẢN ĐỒ (chiếm 5/12 cột) --}}
                        <div class="col-lg-5 mt_md--30 mt_sm--30">
                            <div class="thumbnail-area">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1862.3029518285064!2d105.82724636180612!3d21.008428939464224!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac800f450807%3A0x419a49bcd94b693a!2sBanking%20Academy!5e0!3m2!1sen!2s!4v1765828718233!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection