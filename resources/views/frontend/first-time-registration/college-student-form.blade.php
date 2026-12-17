@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
    <!--====== Start Edit Profile Section ======-->
    <section class="edit-profile-section p-t-50 p-t-sm-30 p-b-md-50 p-b-80">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-md-12">
                    <div class="edit-profile-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h3>
                                      {{__('College Students Form') }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="{{ route('college-student-form-store') }}" class="user-form p-0"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                            <div class="row">

                                <div class="col-sm-6">
                                    <label for="first_name">{{__('School Name') }}</label>
                                    <input type="text" class="form-control" name="school_name" id="first_name"
                                           placeholder="{{__('School Name') }}"
                                           value="{{ $data->school_name ?? null}}">
                                    @if ($errors->has('school_name'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('school_name') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <label for="first_name">{{__('Country') }}</label>
                                     <input type="text" class="form-control" name="country" id="country"
                                           placeholder="{{__('Country') }}"
                                           value="{{ $data->country ?? null}}">
                                    @if ($errors->has('country'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('country') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <label for="first_name">{{__('State') }}</label>
                                    <input type="text" class="form-control" name="state" id="first_name"
                                           placeholder="{{__('State') }}"
                                           value="{{ $data->state ?? null}}">
                                    @if ($errors->has('state'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('state') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <label for="first_name">{{__('City') }}</label>
                                     <input type="text" class="form-control" name="city" id="first_name"
                                           placeholder="{{__('City') }}"
                                           value="{{ $data->city ?? null}}">
                                    @if ($errors->has('city'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('city') }}</p>
                                        </div>
                                    @endif
                                </div>
                                    <div class="col-sm-6">
                                    <label for="first_name">{{__('Class') }}</label>
                                    <input type="text" class="form-control" name="class" id="first_name"
                                           placeholder="{{__('Class') }}"
                                           value="{{ $data->class ?? null}}">
                                    @if ($errors->has('class'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('class') }}</p>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-sm-6">
                                    <label for="first_name">{{__('Stream') }}</label>
                                   <input type="text" class="form-control" name="stream" id="first_name"
                                           placeholder="{{__('Stream') }}"
                                           value="{{ $data->stream ?? null}}">
                                    @if ($errors->has('stream'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('stream') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-12 m-t-10 text-align-center text-align-md-end">
                                    <button class="template-btn w-auto d-inline-block"
                                            type="submit">{{__('update') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Edit Profile Section ======-->
@endsection
