<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-fullfill">
    <!-- Brand Logo -->
    <a href="{{route(ADMIN_LOGIN)}}" class="img-logo-sidebar">

        <img src="/img/logo_cetank.png" class="brand-image img-circlex elevation-3x d-block mx-auto w-100">

        <!-- <span class="brand-text font-weight-light">&nbsp;</span> -->
    </a>
    <br />
    <!-- Sidebar -->
    <div class="sidebar">

        <div class="level--HLflM">
            <p>Your level</p><span>Gold </span>
        </div>


        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Screen Upload Images for Shelfs -->
                @can(PERMISSION_CATEGORY_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_CATEGORY_INDEX)}}" class="nav-link nav-link-order {{ strpos(\Request::url(), 'category') !==false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-folder-plus"></i>
                        <p>
                            Danh mục
                        </p>
                    </a>
                </li>
                @endcan

                @can(PERMISSION_SOURCE_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_PAGE_INDEX)}}" class="nav-link {{ strpos(\Request::url(), 'page-crawal') !==false ? 'active' : '' }}">
                        <i class="nav-icon fab fa-osi"></i>
                        <p>
                            Nguồn dữ liệu
                        </p>
                    </a>
                </li>
                @endcan

                @can(PERMISSION_SYMBOL_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_SYMBOL_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'symbol') !==false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>
                            Symbol
                        </p>
                    </a>
                </li>
                @endcan

                @can(PERMISSION_CATEGORY_SYMBOL_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_CATEGORY_SYMBOL_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'categories-sym') !==false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-adjust"></i>
                        <p>
                            Hạng mục symbol
                        </p>
                    </a>
                </li>
                @endcan

                @can(PERMISSION_POST_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_POST_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'posts') !==false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th-list"></i>
                        <p>
                            Bài viết
                        </p>
                    </a>
                </li>
                @endcan

                @can(PERMISSION_POST_CRAWAL_SHOW)
                <li class="nav-item  <?= ((strpos(\Request::url(), 'crawal-post') !== false)) ? "menu-is-opening menu-open" : "" ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fab fa-adn"></i>
                        <p>
                            Bài viết crawal
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route(ROUTE_CRAWAL_POST_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'crawal-post/not-approval') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Chưa duyệt</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route(ROUTE_CRAWAL_POST_APPROVAL_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'crawal-post/approval') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Đã đăng</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can(PERMISSION_USER_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_USER_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'user') !==false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Khách hàng
                        </p>
                    </a>
                </li>
                @endcan

                @can(PERMISSION_STAFF_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_STAFF_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'staff') !==false ? 'active' : '' }}">
                        <i class="nav-icon far fa-user"></i>
                        <p>
                            Người dùng
                        </p>
                    </a>
                </li>
                @endcan
                @can(PERMISSION_ROLE_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_ROLE_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'role') !==false ? 'active' : '' }}">
                        <i class=" nav-icon fab fa-critical-role"></i>
                        <p>
                            Quản lý vai trò
                        </p>
                    </a>
                </li>
                @endcan

                <!-- //live stream  -->
                @can(PERMISSION_LIVESTREAM_SHOW)
                <li class="nav-item  <?= ((strpos(\Request::url(), 'platform') !== false) || (strpos(\Request::url(), 'livestream') !== false)) ? "menu-is-opening menu-open" : "" ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            Livestream
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can(PERMISSION_PLATFORM_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_PLATFORM_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'platform') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Nền tảng</p>
                            </a>
                        </li>
                        @endcan
                        @can(PERMISSION_LIVESTREAM_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_LIVESTREAM_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'livestream') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Livestream</p>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan
                <!-- tín hiệu giao dịch  -->
                @can(PERMISSION_TRADDING_SIGNAL_DETAIL_SHOW)
                <li class="nav-item <?= ((strpos(\Request::url(), 'trading') !== false) || (strpos(\Request::url(), 'tradding-detail') !== false) || (strpos(\Request::url(), 'forex') !== false) || (strpos(\Request::url(), 'virtual-money') !== false)) ? "menu-is-opening menu-open" : "" ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-signal"></i>
                        <p>
                            Tín hiệu GD
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can(PERMISSION_TRADDING_SIGNAL_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_TRADDING_SIGNAL_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'trading') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Danh mục</p>
                            </a>
                        </li>
                        @endcan
                        @can(PERMISSION_TRADDING_SIGNAL_DETAIL_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_TRADDING_SIGNAL_DETAIL_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'tradding-detail') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tín hiệu GD</p>
                            </a>
                        </li>
                        @endcan
                        @can(PERMISSION_FOREX_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_FOREX_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'forex') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Ngoại hối</p>
                            </a>
                        </li>
                        @endcan
                        @can(PERMISSION_VIRTUAL_MONEY_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_VIRTUAL_MONEY_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'virtual-money') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tiền điện tử</p>
                            </a>
                        </li>
                        @endcan
                        @can(PERMISSION_DIVIDEND_SHOW)
                        <li class="nav-item">
                            <a href="{{route(ROUTE_DIVIDEND_INDEX )}}" class="nav-link pd-l-35  {{ strpos(\Request::url(), 'dividend') !==false ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cổ tức</p>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan

                <!-- Thông tin  -->
                @can(PERMISSION_INFORMATION_NEW_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_INFORMATION_NEW_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'information') !==false ? 'active' : '' }}">
                        <i class=" nav-icon fa fa-building" aria-hidden="true"></i>
                        <p>
                            Thông tin Web
                        </p>
                    </a>
                </li>
                @endcan

                <!-- Quản lý quảng cáo  -->
                @can(PERMISSION_IMAGE_BANER_SHOW)
                <li class="nav-item has-treeview">
                    <a href="{{route(ROUTE_IMAGE_BANER_INDEX )}}" class="nav-link {{ strpos(\Request::url(), 'image') !==false ? 'active' : '' }}">
                        <i class=" nav-icon fa fa-window-maximize" aria-hidden="true"></i>
                        <p>
                            Quản lý ảnh
                        </p>
                    </a>
                </li>
                @endcan
                @can(PERMISSION_CONFIG_SHOW)

                <li class="nav-item has-treeview">
                    <a href="/admin/config" class="nav-link {{ strpos(\Request::url(), 'config') !==false ? 'active' : '' }}">
                        <i class=" nav-icon fa fa-window-maximize" aria-hidden="true"></i>
                        <p>
                            Quản lý Config
                        </p>
                    </a>
                </li>
                @endcan


                {{-- <li class="nav-item has-treeview">--}}
                {{-- <a href="{{route('merchant.index')}}" class="nav-link {{ strpos(\Request::url(), 'merchant') !==false ? 'active' : '' }}">--}}
                {{-- <i class="nav-icon fas fa-th-list"></i>--}}
                {{-- <p>--}}
                {{-- Merchants--}}
                {{-- </p>--}}
                {{-- </a>--}}
                {{-- </li>--}}

                {{-- <li class="nav-item has-treeview">--}}
                {{-- <a href="{{route('merchant.index')}}" class="nav-link {{ strpos(\Request::url(), 'order') !==false ? 'active' : '' }}">--}}
                {{-- <i class="nav-icon fas fa-th-list"></i>--}}
                {{-- <p>--}}
                {{-- Orders--}}
                {{-- </p>--}}
                {{-- </a>--}}
                {{-- </li>--}}

                {{-- <li class="nav-item has-treeview">--}}
                {{-- <a href="{{route('merchant.index')}}" class="nav-link {{ strpos(\Request::url(), 'ranking') !==false ? 'active' : '' }}">--}}
                {{-- <i class="nav-icon fas fa-th-list"></i>--}}
                {{-- <p>--}}
                {{-- Ranking--}}
                {{-- </p>--}}
                {{-- </a>--}}
                {{-- </li>--}}
                <!-- End screen Upload Images for Shelfs -->
            </ul>
        </nav>

        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
<!-- End Main Sidebar Container