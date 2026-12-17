@extends('frontend.layouts.master')
@section('title', __('company profile'))
@section('content')
    <!--====== Start Edit Profile Section ======-->
    <section class="edit-profile-section p-t-50 p-t-sm-30 p-b-md-50 p-b-80">
        <div class="container container-1278">
            <div class="row">
                @include('frontend.company.company-sidebar')
                <div class="col-md-8">
                    <div class="edit-profile-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h3>
                                        <i class="fal m-r-10 fa-long-arrow-left d-none d-sm-inline-block"></i>{{__('edit_profile') }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="{{ route('company-update-profile') }}" class="user-form p-0"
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


                                <div class="col-12 m-t-10 text-align-center text-align-md-end">
                                    <button class="template-btn w-auto d-inline-block"
                                            type="submit">{{__('update_profile') }}</button>
                                </div>
                            </div>
                        </form>
                        @include('frontend.company.company-profile')
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Edit Profile Section ======-->
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const fileInput = document.getElementById('file');
        const imagePreview = document.getElementById('imagePreview');

        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = '';
                imagePreview.style.display = 'none';
            }
        });
    });
</script>
