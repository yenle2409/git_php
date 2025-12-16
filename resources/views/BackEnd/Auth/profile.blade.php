@extends('layouts.layout')
@section('title',__('messages.common.profile'))
@section('content')
<div class="row">
    <div class="col-md-12">
        @include('partial.message_box_alert')
    </div>
    <div class="col-md-3">
        <!-- Profile Image -->
        <div class="card card-primary card-outline card-profile">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img src=" https://app-v2.pgcfulfill.com/static/media/logo-pgf.7617b683.png" class="profile-user-img img-profile img-fluid img-circle" width="120px" height="120px" alt="User Image">
                </div>
                <h3 class="profile-username text-center">{{ $admin->first_name .' '.$admin->last_name }}</h3>
                <p class="text-muted text-center">Admin</p>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
    <!-- /.col -->
    <div class="col-md-9">
        <div class="col-md-12">
            <!-- Horizontal Form -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.common.profile') }}</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                {!! Form::open(['method' => 'POST', 'url' => route(ADMIN_PUT_PROFILE), 'class' => 'frm', 'enctype' => 'multipart/form-data',]) !!}
                <div class="card-body frm">
                    {!! Form::hidden('id', $admin->id, ['class' => 'form-control']) !!}
                    <div class="form-group row">
                        <!-- Email -->
                        {!! Form::label('email', 'Email', ['class' => 'col-md-2 text-md-right col-form-label', 'for' => 'inputEmail']) !!}
                        <div class="col-md-10">
                            {!!Form::text('email', old('email', $admin->email), ['class' => 'form-control', 'id' => 'inputEmail', 'placeholder' => '']) !!}
                            @if ($errors->has('email'))
                            <span class="invalid-feedback d-block">
                                {{ $errors->first('email') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <!-- Username -->
                        {!! Form::label('name', 'Họ và tên', ['class' => 'col-md-2 text-md-right col-form-label', 'for' => 'inputUserName']) !!}
                        <div class="col-md-5">
                            {!!Form::text('first_name', old('first_name', $admin->first_name), ['class' => 'form-control', 'id' => 'inputFirstName', 'placeholder' => "Họ đệm"]) !!}
                            @if ($errors->has('first_name'))
                            <span class="invalid-feedback d-block">
                                {{ $errors->first('first_name') }}
                            </span>
                            @endif
                        </div>
                        <div class="col-md-5">
                            {!!Form::text('last_name', old('last_name', $admin->last_name), ['class' => 'form-control', 'id' => 'inputLastName', 'placeholder' => "Tên"]) !!}
                            @if ($errors->has('last_name'))
                            <span class="invalid-feedback d-block">
                                {{ $errors->first('last_name') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <!-- Username -->
                        {!! Form::label('phone_number', 'Số điện thoại', ['class' => 'col-md-2 text-md-right col-form-label', 'for' => 'inputPhoneNumber']) !!}
                        <div class="col-md-10">
                            {!!Form::text('phone_number', old('phone_number', $admin->phone_number), ['class' => 'form-control', 'id' => 'inputPhoneNumber', 'placeholder' => "Số điện thoại"]) !!}
                            @if ($errors->has('phone_number'))
                            <span class="invalid-feedback d-block">
                                {{ $errors->first('phone_number') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <!-- Username -->
                        {!! Form::label('dob', 'Ngày sinh', ['class' => 'col-md-2 text-md-right col-form-label', 'for' => 'inputPhoneNumber']) !!}
                        <div class="col-md-10">
                            {!!Form::date('dob', old('dob', $admin->dob), ['class' => 'form-control', 'id' => 'inputDob', 'placeholder' => "Ngày sinh"]) !!}
                            @if ($errors->has('dob'))
                            <span class="invalid-feedback d-block">
                                {{ $errors->first('dob') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <!-- Username -->
                        {!! Form::label('address', 'Địa chỉ', ['class' => 'col-md-2 text-md-right col-form-label', 'for' => 'inputAddress']) !!}
                        <div class="col-md-10">
                            {!!Form::text('address', old('address', $admin->address), ['class' => 'form-control', 'id' => 'inputAddress', 'placeholder' => "Địa chỉ"]) !!}
                            @if ($errors->has('address'))
                            <span class="invalid-feedback d-block">
                                {{ $errors->first('address') }}
                            </span>
                            @endif
                        </div>
                    </div>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <div class="text-center">
                        <button type="submit" class="btn btn-info">{{ __('messages.common.update') }}</button>
                        <a href="#" class="btn btn-default">{{ __('messages.common.cancel') }}</a>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
        <!-- /.nav-tabs-custom -->
    </div>
    <!-- /.col -->
</div>
@endsection