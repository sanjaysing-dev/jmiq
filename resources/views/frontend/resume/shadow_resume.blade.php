@extends('frontend.layouts.resume_layout')
@section('content')
<style>
    .blurred {
        filter: blur(5px);
        pointer-events: none;
        user-select: none;
    }
    /* Simple Modal CSS */
    .login-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .login-modal .modal-content {
        background: white;
        padding: 30px;
        border-radius: 10px;
        width: 400px;
        text-align: center;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
</style>
@php
$content = $resume_template_detail->content;
foreach ($data as $key => $value) {
    $content = str_replace('{'.$key.'}', $value, $content);
}
@endphp
<div id="mainContent">
    {!! $content !!}
</div>
@guest
    <div class="login-modal" id="loginModal">
        <div class="modal-content">
            <h3>Please Login to View</h3>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="row">
                    <div class="col-12 text-start">
                        <label for="email">{{__('email') }}<span class="text-danger">*</span></label>
                        <input type="email" class="form-control p-4" name="email" id="email" placeholder="{{ __('email') }}" value="">
                        <input type="hidden" name="resume_shareable" value="1">
                        <div class="nk-block-des text-danger mb-4">
                            <p class="email_error error">{{ $errors->first('email') }}</p>
                        </div>
                    </div>
                    <div class="col-12 password-input text-start">
                        <label for="password">{{ __('password') }}</label>
                        <div class="position-relative">
                            <input type="password" class="form-control p-4 pr-5" name="password" id="password" placeholder="{{ __('enter_password') }}" data-lpignore="true">
                            <span class="fa fa-eye toggle-password position-absolute eye-icon"></span>
                        </div>
                    </div>
                    <div class="col-12 text-start">
                        <div class="remember-password m-b-15">
                            <input type="checkbox" id="stayLoggedIn" checked="" name="remember">
                            <label for="stayLoggedIn">{{__('stay_logged_in')}}</label>
                        </div>
                    </div>
                    @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
                        <div id="recaptcha1"></div>
                        <input type="hidden" name="recaptcha1" value="">
                        <div class="nk-block-des text-danger">
                            <p class="recaptcha_error error">{{ $errors->first('recaptcha1') }}</p>
                        </div>
                    @endif
                    <div class="col-12  mt-3">
                        <button class="template-btn m-b-25 w-100" type="submit">{{__('login') }}</button>
                        @include('components.frontend_loading_btn',['class' => 'template-btn m-b-25'])
                    </div>
                    <div class="col-12">
                        <div class="forgot-pass-btn m-b-20 text-center">
                            {{__('forgot_password') }} <a href="{{ route('password.forgot') }}">{{__('password') }}?</a>
                        </div>
                        <div class="forgot-pass-btn m-b-0 text-center">
                            {{__('new_user') }}? <a href="{{ route('student.sign_up') }}">{{__('create_an_account') }}</a>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    @if(setting('is_google_login_activated') == 1 || setting('is_facebook_login_activated') == 1 || setting('is_twitter_login_activated') == 1)
                        <div class="col-12">
                            <div id="firebaseui-auth-container">
                            </div>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
     <script>
        document.getElementById("mainContent").classList.add("blurred");
    </script>
    
@endguest
@endsection
@push('css')
    <link rel="stylesheet" href="{{ static_asset('frontend/css/star-rating-svg.css') }}">
@endpush

@push('js')
    <script src="{{ static_asset('frontend/js/jquery.star-rating-svg.js') }}"></script>
    
            
@endpush
@push('js')
    <script>
      
      $.ajax({
    url: '/login',
    method: 'POST', 
    success: function(data) {
        // Handle success
        if (data.success) {
            // Handle successful response
            console.log('Request succeeded:', data);
        } else {
            // Handle case where response indicates failure
            alert(data.message);
        }
    },
    error: function(xhr, status, error) {
        // Handle error
        if (xhr.status === 401) { // Unauthorized status code
            alert('Unauthorized access. Please log in as an admin.');
            // Optionally, redirect to the login page
            window.location.href = '/login';
        } else {
            console.log('Error:', error);
        }
    }
});


    </script>
    @endpush

@push('js')
    @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
        <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async
                defer></script> 
        <script>
    var recaptchaWidget1, recaptchaWidget2;

    function onloadCallback() {
        recaptchaWidget1 = grecaptcha.render('recaptcha1', {
            'sitekey': '{{ setting('recaptcha_Site_key') }}',
            'callback': function(token) {
                document.querySelector('input[name="recaptcha1"]').value = token;
            }
        });

        recaptchaWidget2 = grecaptcha.render('recaptcha2', {
            'sitekey': '{{ setting('recaptcha_Site_key') }}',
            'callback': function(token) {
                document.querySelector('input[name="recaptcha2"]').value = token;
            }
        });
    }
</script>
    @endif
@push('js')
    <script>
        $(document).on('click', '.toggle-password', function () {
    const input = $(this).siblings('input');
    const type = input.attr('type') === 'password' ? 'text' : 'password';
    input.attr('type', type);
    $(this).toggleClass('fa-eye fa-eye-slash');
});
    </script>
@endpush