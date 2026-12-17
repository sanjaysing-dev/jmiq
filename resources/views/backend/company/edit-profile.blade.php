@extends('backend.layouts.companymaster')
@section('title', __('Company'))
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Edit profile') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">

                    <form method="post" action="{{ route('company.update-profile') }}" class="user-form p-0"
                            enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                        <div class="row">

                            <div class="col-sm-6">
                                <label for="first_name">{{__('first_name') }}</label>
                                <input type="text" class="form-control" name="first_name" id="first_name"
                                        placeholder="{{__('first_name') }}"
                                        value="{{ old('first_name', Auth()->user()->first_name) }}">
                                @if ($errors->has('first_name'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('first_name') }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="col-sm-6">
                                <label for="last_name">{{__('last_name') }}</label>
                                <input type="text" class="form-control" name="last_name" id="last_name"
                                        placeholder="{{__('last_name') }}"
                                        value="{{ old('last_name', Auth()->user()->last_name) }}">
                                @if ($errors->has('last_name'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('last_name') }}</p>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="col-sm-6">
                                <label for="phone">{{__('phone') }}</label>
                                <input type="tel" class="form-control" name="phone" id="phone"
                                        placeholder="{{__('phone') }}"
                                        value="{{ old('phone', Auth()->user()->phone) }}">
                                @if ($errors->has('phone'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('phone') }}</p>
                                    </div>
                                @endif
                            </div>
                            <div class="col-sm-6">
                                <label for="email">{{__('email') }}</label>
                                <input type="email" class="form-control" name="email" id="email"
                                        placeholder="{{__('email') }}"
                                        value="{{ old('email', Auth()->user()->email) }}" disabled>
                                @if ($errors->has('email'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('email') }}</p>
                                    </div>
                                @endif
                            </div>
                            <div class="col-sm-6">
                                <label for="address">{{__('address') }}</label>
                                <input type="text" class="form-control" name="address" id="address"
                                        placeholder="{{__('address') }}"
                                        value="{{ old('address', Auth()->user()->address) }}">
                                @if ($errors->has('address'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('address') }}</p>
                                    </div>
                                @endif
                            </div>                                
                            <div class="col-sm-6">
                                <label for="address">{{__('address2') }}</label>
                                <input type="text" class="form-control" name="address2" id="address2"
                                        placeholder="{{__('address2') }}"
                                        value="{{ old('address2', Auth()->user()->address2) }}">
                                @if ($errors->has('address2'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('address2') }}</p>
                                    </div>
                                @endif
                            </div>                                


                            <div class="col-12"><br><br>
                                <button class="btn btn-primary" type="submit">{{__('update_profile') }}</button>
                            </div>
                        </div>
                    </form>
                    @include('backend.company.company-profile')
                </div>
        </div>
    </div>
</div>
@endsection


