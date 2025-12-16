<!-- Content Header (Page header) -->
@php
	$currentUrl = \Request::url();
	$breadcrumb = '';
	
	if(strpos($currentUrl, 'order')){
		$breadcrumb = __('messages.common.order_title');
	}elseif (strpos($currentUrl, 'stores')) {
		$breadcrumb = __('messages.common.store_mamagement');
	} elseif (strpos($currentUrl, 'shelfs')) {
		$breadcrumb = __('messages.common.shelf_management');
	} elseif (strpos($currentUrl, 'change_password')) {
		$breadcrumb = __('messages.common.change_password');
	}

@endphp
<div class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<!-- <h1 class="m-0 text-dark">{{ $breadcrumb }}</h1> -->
			</div><!-- /.col -->
		</div><!-- /.row -->
	</div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->