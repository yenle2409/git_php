<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<!-- CSRF Token -->
    	<meta name="csrf-token" content="{{ csrf_token() }}">
		<link rel="icon" type="image/png" href="/img/favicon.png"/>
		<title>@yield('title')</title>

		<!-- Styles -->
    	<link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
		<link href="{{ asset('css/style.css') }}" rel="stylesheet">
		<link href="{{ asset('css/login.css') }}" rel="stylesheet">
		<link href="{{ asset('css/modal.css') }}" rel="stylesheet">
		<link href="{{ asset('css/style_v2.css') }}" rel="stylesheet">
        <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap_datatable.min.css') }}" />
		<link rel="stylesheet" type="text/css" href="{{ asset('css/jquery-ui.css') }}">
		@yield('style')
		@stack('styles')
	</head>
	<body class="hold-transition sidebar-mini">
		<div class="wrapper" id="app">
			<!-- This is header -->
			@include('partial.header')
			<!-- End header -->
			<!-- This is sidebar -->
			@include('partial.sidebar')
			<!-- End sidebar -->

			<!-- Content Wrapper. Contains page content -->
			<div class="content-wrapper">
				<!-- This is breadcrumb -->
				{{-- @include('partial.breadcrumb') --}}
				<!-- End breadcrumb -->
				<!-- Main content -->
				<div class="content">
					<!-- container-fluid -->
                    {{-- modal common --}}
					<div class="container-fluid" style="padding-top: 15px">
						@yield('content')
						<!-- /.row -->
					</div>
					<!-- End container-fluid -->
				</div>
				<!-- End Main content -->
			</div>
			<!-- End Content Wrapper. -->

			<!-- This is footer -->
			@include('partial.footer')
			<!-- End footer -->
		</div>
		<!-- ./wrapper -->

		<!-- REQUIRED SCRIPTS -->
		<!-- jQuery -->
		<script src="{{asset('/js/lib/jquery.min.js')}}"></script>

		<!-- Bootstrap 4 -->
		<script src="{{asset('js/lib/bootstrap.bundle.min.js')}}"></script>

		<!-- AdminLTE App -->
		<script src="{{asset('js/lib/adminlte.min.js')}}"></script>
		<!-- AdminLTE for demo purposes -->

		<!-- Scripts -->
    	<script src="{{ asset('js/common.js') }}"></script>
		<script type="text/javascript" src=" {{ asset('js/jquery_datatable.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('js/bootstrap_datatable.min.js') }}"></script>
		<script src="{{ asset('js/datatables.js') }}"></script>
		<script src="{{ asset('web_js/common.js') }}"></script>
        <script src="{{ asset('js/lib/select2.full.min.js') }}"></script>
		<script src="{{ asset('js/jquery-ui.js') }}"></script>

		@stack('scripts')
		@yield('scripts')
</body>
</html>
