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
	<link rel="icon" type="image/png" href="/images/favicon.ico"/>
	<title>@yield('title')</title>
	
	<!-- Styles -->
	<link href="{{ asset('css/theme.css') }}" rel="stylesheet">
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	

	@stack('styles')
</head>
<body class="hold-transition sidebar-mini">
	<div class="wrapper">
		<!-- Content Wrapper. Contains page content -->
		<!-- Main content -->
		<div class="content">
			<!-- container-fluid -->
			<div class="container-fluid">
				@yield('content')
				<!-- /.row -->
			</div>
			<!-- End container-fluid -->
		</div>
		<!-- End Main content -->
	</div>
</body>
</html>
