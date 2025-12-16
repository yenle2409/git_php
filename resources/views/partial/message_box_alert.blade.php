@if(Session::has('message_content'))
<div class="alert alert-flash alert-block {{ Session::get('message_type') }}">
	<button type="button" class="close" data-dismiss="alert">×</button>
	<strong>{{ Session::get('message_content') }}</strong>
</div>
@endif()