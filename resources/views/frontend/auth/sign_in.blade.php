<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>JustMyIQ - Sign In or Register</title>
    <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
   <link rel="stylesheet" href="{{ static_asset('frontend/css/login-style.css') }}">
</head>
<body>
    <div class="top-header">
  <div class="container d-flex justify-content-end align-items-center">
    <a href="mailto:contact@justmyiq.com" class="contact-link">
      <i class="fas fa-envelope"></i> contact@justmyiq.com
    </a>
    <span class="separator">|</span>
    <a href="https://wa.me/917497079050" class="contact-link" target="_blank">
      <i class="fab fa-whatsapp"></i>
    </a>
    <a href="tel:+917497079050" class="contact-link">
      <i class="fas fa-phone-alt"></i> +91 7497079050
    </a>
    <span class="close-top-header">
      <a href="{{ url('/') }}" style="color: white;"><i class="fas fa-times"></i></a>
    </span>
  </div>
</div>

    <section class="sign-in-section">
        <div class="left-banner">
            <a href="{{ url('/') }}"><img src="{{ asset('public/logo.png') }}" alt="JustMyIQ Logo" class="logo-top"></a>
            <h1>Start<br>Learning<br><spam style="color: #0e0eb3;">With<br>JustMyIQ</spam></h1>
        </div>
        <div class="user-form-container">
            <div class="form-wrapper">
                <div class="form-title">
                    <h2>Create Account</h2>
                </div>
                <p class="mb-2 text-center">
                    Already have an account? <a href="#" onclick="switchTab('login-tab')" class="text-decoration-none">Sign in</a>
                </p>

                <ul class="nav nav-tabs" id="authTabs">
                    <li class="nav-item">
                        <a class="nav-link" id="login-tab" data-bs-toggle="tab" href="#login">Sign in</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" id="register-tab" data-bs-toggle="tab" href="#register">Register</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade" id="login">
                        <form method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf
                            <input type="hidden" name="active_tab" value="login-tab">
                            <div class="row">
                                <div class="col-12">
                                    
                                    <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}">
                                    <div class="nk-block-des text-danger mb-4">
                                        <p class="email_error error">{{ $errors->first('email') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 password-input">
                                    
                                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" data-lpignore="true" value="">
                                    <span class="fa fa-fw fa-eye toggle-password" onclick="togglePassword('password')"></span>
                                    <div class="nk-block-des text-danger mb-4">
                                        <p class="password_error error">{{ $errors->first('password') }}</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="stayLoggedIn" checked="" name="remember">
                                        <label class="form-check-label" for="stayLoggedIn">Stay Logged In</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <a href="/auth/google" class="btn btn-google">
                                        <i class="fab fa-google"></i> Sign in with Google
                                    </a>
                                </div>
                                @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
                                    <div id="recaptcha1" class="mb-3"></div>
                                    <input type="hidden" name="recaptcha1" id="recaptcha1_token" value="">
                                    <div class="nk-block-des text-danger">
                                        <p class="recaptcha_error error">{{ $errors->first('recaptcha1') }}</p>
                                    </div>
                                @endif
                                <div class="col-12">
                                    <button class="btn btn-primary w-100" type="submit" id="loginSubmit">Sign In</button>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="forgot-pass-btn">
                                        Forgot Password? <a href="{{ route('password.forgot') }}" class="text-decoration-none">Reset Password</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade show active" id="register">
                        <form method="POST" action="{{ route('signup.store') }}" class="form sing_up_form" id="registerForm" autocomplete="off">
                            @csrf
                            <input type="hidden" name="active_tab" value="register-tab">
                            <div class="row">
                                <div class="col-6">
                                    
                                    <input type="text" class="form-control {{ $errors->register->first('first_name') ? 'req-field' : ''}} " name="first_name" id="first_name" placeholder="Enter your first name" value="{{ old('first_name') }}" >
                                    
                                </div>
                                <input type="text" name="nickname" style="display:none">
                                <div class="col-6">
                                    
                                    <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Enter your last name" value="{{ old('last_name') }}">
                                   
                                </div>
                                <div class="col-6">
                                                                        
                                    <select name="user_role" id="user_role" class="user-role">
                                        <option value="3">I am a Student </option>
                                        <option value="3">I am a Jobseeker </option>
                                    </select>
                                
                                </div>
                                <div class="col-6">
                                    
                                    <input type="email" class="form-control {{$errors->register->first('email') ? 'req-field' : '' }}" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}" >
                                    
                                        <p class="nk-block-des text-danger password_error error" style="font-size: 12px;">{{ $errors->register->first('email') }}</p>
                                    
                                </div>
                               
                                <div class="col-12">
                                    
                                    <div class="custom-phone-input">
                                        <select name="country_code" id="countryCode">
                                            <!-- Populated dynamically via JavaScript -->
                                        </select>
                                        <input type="tel" class="form-control {{$errors->register->first('phone') ? 'req-field' : ''}}" name="phone" id="phone" placeholder="Enter phone number" value="{{ old('phone') }}" >
                                        <p class="nk-block-des text-danger password_error error" style="font-size: 12px;">{{ $errors->register->first('phone') }}</p>
                                    
                                    </div>
                                </div>
                                <div class="col-6 password-input">
                                    
                                    <input type="password" class="form-control  {{ $errors->register->first('password') ? 'req-field' : ''}} " name="password" id="password" placeholder="Enter your password" data-lpignore="true" >
                                    
                                </div>
                                <div class="col-6 password-input">
                                    
                                    <input type="password" class="form-control {{$errors->register->first('password_confirmation') ? 'req-field' : ''}}" name="password_confirmation" id="password_confirmation" placeholder="Confirm your password" data-lpignore="true">
                                    <span class="fa fa-fw1 fa-eye toggle-password" onclick="togglePassword('password_confirmation')"></span>
                                   
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="terms_condition" name="terms_condition" value="1" {{ old('terms_condition') ? 'checked' : '' }} >
                                        <label class="form-check-label" for="terms_condition">By clicking Create Account, you agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>.</label>
                                    </div>
                                    <div class="nk-block-des text-danger">
                                        <p class="terms_condition_error error">{{ $errors->register->first('terms_condition') }}</p>
                                    </div>
                                </div>
                                @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
                                    <div id="recaptcha2"></div>
                                    <input type="hidden" name="recaptcha2" id="recaptcha2_token" value="">
                                    <div class="nk-block-des text-danger">
                                        <p class="recaptcha_error error">{{ $errors->register->first('recaptcha2') }}</p>
                                    </div>
                                @endif
                                <div class="col-12">
                                    <button class="btn btn-primary w-100" type="submit" id="registerSubmit">Create Account</button>
                                </div>
                                

                                <div class="col-12 text-center">
                                    <div class="forgot-pass-btn">
                                        Already have an account? <a href="/login" class="text-decoration-none">Sign In</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                         @if(session('resend_verification'))
     <div class="col-12">
    <div class="alert alert-warning">
        Your email <strong>{{ session('unverified_email') }}</strong> is already registered but not verified.
        <form action="{{ route('resend.form') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ session('unverified_email') }}">
            <button type="submit" class="btn btn-primary">Resend Verification Email</button>
        </form>
    </div>
</div>
@endif
@if(session('success.email'))
    <div class="alert alert-success">
        {{ session('success.email') }}
    </div>
@endif

                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('https://restcountries.com/v3.1/all?fields=name,idd')
                .then(response => response.json())
                .then(data => {
                    data.sort((a, b) => a.name.common.localeCompare(b.name.common)).forEach(country => {
                        const dialCode = country.idd?.root + (country.idd?.suffixes?.[0] || '');
                        if (dialCode) {
                            const option = document.createElement('option');
                            option.value = dialCode;
                            option.textContent = `${country.name.common} (${dialCode})`;
                            document.getElementById('countryCode').appendChild(option);
                            if (dialCode === '+91') {
                                option.selected = true;
                            }
                        }
                    });
                })
                .catch(error => console.error('Error fetching country codes:', error));
        });

        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const toggleIcon = passwordField.nextElementSibling;
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function switchTab(tabId) {
            const tab = new bootstrap.Tab(document.getElementById(tabId));
            tab.show();
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            window.location.hash = tabId;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const activeTabInput = document.querySelector('input[name="active_tab"]');
            const hash = window.location.hash.replace('#', '');
            const activeTab = activeTabInput ? activeTabInput.value : hash;
            if (activeTab === 'login-tab' || activeTab === 'register-tab') {
                switchTab(activeTab);
            } else {
                switchTab('login-tab');
            }
        });

        document.getElementById('loginSubmit').addEventListener('click', function () {
            switchTab('login-tab');
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
    <script>
        var recaptchaWidget1, recaptchaWidget2;

        function onloadCallback() {
            if (document.getElementById('recaptcha1')) {
                recaptchaWidget1 = grecaptcha.render('recaptcha1', {
                    'sitekey': '{{ setting('recaptcha_Site_key') }}',
                    'callback': function(token) {
                        document.getElementById('recaptcha1_token').value = token;
                    }
                });
            }
            if (document.getElementById('recaptcha2')) {
                recaptchaWidget2 = grecaptcha.render('recaptcha2', {
                    'sitekey': '{{ setting('recaptcha_Site_key') }}',
                    'callback': function(token) {
                        document.getElementById('recaptcha2_token').value = token;
                    }
                });
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const activeTab = '{{ session('active_tab') }}' || 'login-tab';
            switchTab(activeTab);
        });


    </script>
</body>
</html>