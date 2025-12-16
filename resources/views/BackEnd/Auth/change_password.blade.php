@extends('layouts.layout')
@section('title',__('messages.common.change_password'))

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Horizontal Form -->
        <div class="card ">
            <div class="card-header">
                <h3 class="card-title">{{ __('messages.common.change_password') }}</h3>
            </div>

            {!! Form::open(['method' => 'PUT', 'url' => route(POST_CHANGE_PASSWORD), 'class' => 'frm', 'enctype' => 'multipart/form-data']) !!}
            {{ csrf_field() }}
            <div class="card-body">
                @include('partial.message_box_alert')
                <div class="form-group row">
                    <!-- old password -->
                    <div class="col-md-12">
                        {!! Form::label('password', __('messages.common.password_now'), ['class' => ' col-form-label', 'for' => 'inputConfigName']) !!}
                        {!!Form::password('password', ['class' => 'form-control col-md-6', 'id' => 'input-password', 'placeholder' => __('messages.common.please_input_password_now'), 'disabled' => false, 'value' => old('password')]) !!}
                        @if ($errors->has('password'))
                        <span class="help-block text-danger is-invalid">
                            {{ $errors->first('password') }}
                        </span>
                        @endif
                    </div>
                </div>
                <!-- new password -->
                <div class="form-group row">
                    <div class="col-md-12">
                        {!! Form::label('new_password', __('messages.common.new_password'), ['class' => ' col-form-label', 'for' => 'inputNewPassword']) !!}
                        {!!Form::password('new_password', ['class'=> 'form-control col-md-6', 'id' => 'input-confirm-password', 'placeholder' => __('messages.common.please_input_password_new'), 'disabled' => false, 'value' => old('new_password')]) !!}
                        @if ($errors->has('new_password'))
                        <span class="help-block text-danger is-invalid">
                            {{ $errors->first('new_password') }}
                        </span>
                        @endif
                    </div>
                </div>
                <!-- confirm password -->
                <div class="form-group row">
                    <div class="col-md-12">
                        {!! Form::label('confirm_password', __('messages.common.confirm_password'), ['class' => 'col-form-label', 'for' => 'inputConfirmPassword']) !!}
                        {!!Form::password('confirm_password', ['class' => 'form-control col-md-6', 'id' => 'input-confirm-password', 'placeholder' => __('messages.common.please_input_password_cf'), 'disabled' => false, 'value' => old('confirm_password')]) !!}
                        @if ($errors->has('confirm_password'))
                        <span class="help-block text-danger is-invalid">
                            {{ $errors->first('confirm_password') }}
                        </span>
                        @endif
                    </div>
                </div>

            </div>
            <!-- /.card-body -->
            <div class="card-footer form-btn-group">
                {!! Form::button(@$user->id ? __('messages.common.update') : __('messages.common.update'), ['type' => 'submit', 'class' => 'btn btn-primary']) !!}
                {!! Form::button(__('messages.common.cancel'), ['type' => 'reset', 'class' => 'btn btn-default']) !!}

            </div>
            <!-- /.card-footer -->
            {!! Form::close() !!}

        </div>
    </div>
</div>
@endsection