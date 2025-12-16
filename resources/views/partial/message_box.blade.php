@if(Session::has('message_content'))
	<div class="message text-center">
	    <div class="{{Session::get('message_type')}}">
			<div class="close-box"><i class="fas fa-times fa-xs"></i></div>
	      	{{ Session::get('message_content') }}
	    </div>
	</div>
@endif()
