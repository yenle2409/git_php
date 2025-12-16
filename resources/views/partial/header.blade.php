<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{route(ADMIN_HOME) }}" class="nav-link"><i class="fa fa-home"></i></a>
        </li>
    </ul>


    <ul class="navbar-nav ml-auto d-flex align-items-center">
        <li class="nav-item mr-2">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item mr-2">
            <div class="d-flex justifu-content-center align-items-center" data-toggle="dropdown" data-target="#list-action">
                <img class="mr-2" style="width:32px;height:32px;" src="https://app-v2.pgcfulfill.com/static/media/avatar.286b34c5.png" alt="avatar">

                <div class="name--20lmq ">
                    <p style="margin-bottom:0px;">Admin</p>
                </div>
            </div>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right dropdown-fix" id="list-action">
                <a href="{{  route(ADMIN_HOME) }}" class="dropdown-item">
                    <!-- profile -->
                    <i class="fa fa-user"></i>&nbsp; {{ __('messages.common.profile') }}
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route(GET_CHANGE_PASSWORD)}}" class="dropdown-item">
                    <!-- Change password -->
                    <i class="fa fa-edit"></i>&nbsp; {{ __('messages.common.change_password') }}
                </a>
                <div class="dropdown-divider"></div>
                <a href="javscript:;" class="dropdown-item" onclick="event.preventDefault();
                         document.getElementById('logout-form').submit();">
                    <!-- Logout -->
                    <i class="fa fa-sign-out-alt"></i>&nbsp; {{ __('messages.common.logout') }}
                </a>
                <div class="dropdown-divider"></div>
                <form id="logout-form" action="{{ route(ADMIN_LOGOUT) }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" name="guard" value="{{Request::url()}}">
                </form>
            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
