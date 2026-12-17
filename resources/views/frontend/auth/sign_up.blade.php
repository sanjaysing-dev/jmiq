<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>JustMyIQ - Sign In or Register</title>
    <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, html {
            height: 100%;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.4;
            overflow-x: hidden;
        }

        .sign-in-section {
            display: flex;
            min-height: 100vh;
            width: 100%;
            flex-direction: column;
        }

        .left-banner {
            flex: 0 0 auto;
            background: linear-gradient(135deg, #006DF5 0%, #006DF5 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 25vh;
        }

        .left-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 109, 245, 0.2) 0%, transparent 70%);
            z-index: 0;
        }

        .left-banner > * {
            position: relative;
            z-index: 1;
        }

        .left-banner .logo-top {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 60px;
        }

        .left-banner h1 {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto;
            max-width: 90%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .left-banner h1 span {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            font-weight: 600;
        }

        .user-form-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background-color: #fff;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
        }

        .form-title h2 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #006DF5;
            margin-bottom: 10px;
            text-align: center;
            text-transform: uppercase;
        }

        .nav-tabs {
            border-bottom: 2px solid #e9ecef;
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }

        .nav-tabs .nav-item {
            flex: 1;
            text-align: center;
        }

        .nav-tabs .nav-link {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 600;
            padding: 8px 10px;
            border: none;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
            width: 100%;
            touch-action: manipulation;
        }

        .nav-tabs .nav-link.active {
            color: #006DF5;
            border-bottom-color: #006DF5;
            background: none;
            font-weight: 700;
        }

        .tab-pane {
            padding-top: 0;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #006DF5;
            margin-bottom: 0.5rem;
        }

        .form-control {
            font-size: 0.85rem;
            border: 2px solid #ced4da;
            border-radius: 8px;
            padding: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            width: 100%;
            height: 38px;
        }

        .form-control:focus {
            border-color: #006DF5;
            box-shadow: 0 0 0 0.2rem rgba(0, 109, 245, 0.25);
        }

        .password-input {
            position: relative;
            margin-bottom: 1rem;
        }

        .password-input .form-control {
            padding-right: 40px;
        }

        .password-input .fa-eye, .password-input .fa-eye-slash {
            font-size: 0.85rem;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            transition: color 0.3s ease;
        }

        .password-input .fa-eye:hover, .password-input .fa-eye-slash:hover {
            color: #006DF5;
        }

        .btn-primary {
            font-size: 0.85rem;
            background-color: #006DF5;
            border: none;
            padding: 10px;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
            text-transform: uppercase;
        }

        .btn-primary:hover {
            background-color: #0056d1;
            transform: translateY(-2px);
        }

        .btn-google {
            font-size: 0.85rem;
            background-color: #ffffff;
            border: 2px solid #006DF5;
            color: #006DF5;
            padding: 10px 15px;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(0, 109, 245, 0.1);
        }

        .btn-google:hover {
            background-color: #006DF5;
            color: #ffffff;
            border-color: #006DF5;
        }

        .btn-google i {
            color: #006DF5;
        }

        .btn-google:hover i {
            color: #ffffff;
        }

        .custom-phone-input {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .custom-phone-input select {
            font-size: 0.85rem;
            flex: 0 0 80px;
            padding: 10px;
            border: 2px solid #ced4da;
            border-radius: 8px;
            background-color: #fff;
            cursor: pointer;
            height: 40px;
            width: 117px;
        }

        .custom-phone-input select:focus {
            border-color: #006DF5;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 109, 245, 0.25);
        }

        .custom-phone-input input[type="tel"] {
            font-size: 0.85rem;
            flex: 1;
            padding: 10px;
            border: 2px solid #ced4da;
            border-radius: 8px;
            height: 40px;
        }

        .custom-phone-input input[type="tel"]:focus {
            border-color: #006DF5;
            box-shadow: 0 0 0 0.2rem rgba(0, 109, 245, 0.25);
        }

        .form-check-label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #495057;
        }

        .form-check-input:checked {
            background-color: #006DF5;
            border-color: #006DF5;
        }

        /* Responsive Design */
        @media (min-width: 769px) {
            .sign-in-section {
                flex-direction: row;
            }

            .left-banner {
                flex: 1;
                min-height: 100vh;
                padding: 20px;
            }

            .left-banner .logo-top {
                width: 100px;
                top: 20px;
                left: 20px;
            }

            .left-banner h1 {
                font-size: 2rem;
                position: fixed;
                top: 45%;
                transform: translateY(-50%);
                margin-left: 230px;
            }

            .left-banner h1 span {
                font-size: 1.2rem;
            }

            .user-form-container {
                padding: 20px;
            }

            .form-wrapper {
                padding: 20px;
            }

            .nav-tabs .nav-link {
                font-size: 0.85rem;
                padding: 10px 20px;
            }
        }

        @media (max-width: 768px) {
            .left-banner {
                min-height: 25vh;
                padding: 15px;
            }

            .left-banner .logo-top {
                width: 60px;
            }

            .left-banner h1 {
                font-size: 1.5rem;
            }

            .left-banner h1 span {
                font-size: 1rem;
            }

            .form-wrapper {
                max-width: 100%;
                padding: 15px;
            }

            .nav-tabs {
                flex-direction: row;
            }

            .nav-tabs .nav-link {
                font-size: 0.8rem;
                padding: 8px 10px;
            }

            .form-control, .custom-phone-input select, .custom-phone-input input[type="tel"] {
                font-size: 0.8rem;
                height: 35px;
            }
        }

        @media (max-width: 480px) {
            .left-banner {
                min-height: 20vh;
                padding: 10px;
            }

            .left-banner .logo-top {
                width: 50px;
            }

            .left-banner h1 {
                font-size: 1.2rem;
            }

            .left-banner h1 span {
                font-size: 0.9rem;
            }

            .form-wrapper {
                padding: 10px;
            }

            .nav-tabs {
                flex-direction: row;
                gap: 5px;
            }

            .nav-tabs .nav-link {
                font-size: 0.75rem;
                padding: 6px 8px;
            }

            .form-control, .custom-phone-input select, .custom-phone-input input[type="tel"] {
                font-size: 0.75rem;
                height: 32px;
            }

            .form-title h2 {
                font-size: 1rem;
            }

            .btn-primary, .btn-google {
                font-size: 0.75rem;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <section class="sign-in-section">
        <div class="left-banner">
            <img src="{{ asset('public/logo.png') }}" alt="JustMyIQ Logo" class="logo-top">
            <h1>Start<br>/Learning<br>with<br>JustMyIQ</h1>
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
                                <div class="col-12 mb-3">
                                    <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}">
                                    <div class="nk-block-des text-danger mb-4">
                                        <p class="email_error error">{{ $errors->first('email') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3 password-input">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" data-lpignore="true" value="">
                                    <span class="fa fa-fw fa-eye toggle-password" onclick="togglePassword('password')"></span>
                                    <div class="nk-block-des text-danger mb-4">
                                        <p class="password_error error">{{ $errors->first('password') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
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
                                <div class="col-12 mb-3">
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
                        <form method="POST" action="{{ route('signup.store') }}" class="form sing_up_form" id="registerForm">
                            @csrf
                            <input type="hidden" name="active_tab" value="register-tab">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="first_name" id="first_name" placeholder="Enter your first name" value="{{ old('first_name') }}" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="first_name_error error">{{ $errors->register->first('first_name') }}</p>
                                    </div>
                                </div>
                                <input type="text" name="nickname" style="display:none">
                                <div class="col-12 mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Enter your last name" value="{{ old('last_name') }}">
                                    <div class="nk-block-des text-danger">
                                        <p class="last_name_error error">{{ $errors->register->first('last_name') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="organization_id" class="form-label">Organisation Name</label>
                                    <input type="text" class="form-control" name="organization_id" id="organization_id" placeholder="Enter organisation name" value="{{ old('organization_id') }}">
                                    <div class="nk-block-des text-danger">
                                        <p class="organization_id_error error">{{ $errors->register->first('organization_id') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="email_error error" style="font-size: 12px;">{{ $errors->register->first('email') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <div class="custom-phone-input">
                                        <select name="country_code" id="countryCode">
                                            <!-- Populated dynamically via JavaScript -->
                                        </select>
                                        <input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter phone number" value="{{ old('phone') }}" required>
                                    </div>
                                    <div class="nk-block-des text-danger">
                                        <p class="phone_error error">{{ $errors->register->first('phone') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3 password-input">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" data-lpignore="true" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="password_error error">{{ $errors->register->first('password') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3 password-input">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Confirm your password" data-lpignore="true">
                                    <span class="fa fa-fw fa-eye toggle-password" onclick="togglePassword('password_confirmation')"></span>
                                    <div class="nk-block-des text-danger">
                                        <p class="password_confirmation_error error">{{ $errors->register->first('password_confirmation') }}</p>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="terms_condition" name="terms_condition" value="1" {{ old('terms_condition') ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="terms_condition">By clicking Create Account, you agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>.</label>
                                    </div>
                                    <div class="nk-block-des text-danger">
                                        <p class="terms_condition_error error">{{ $errors->register->first('terms_condition') }}</p>
                                    </div>
                                </div>
                                @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
                                    <div id="recaptcha2" class="mb-3"></div>
                                    <input type="hidden" name="recaptcha2" id="recaptcha2_token" value="">
                                    <div class="nk-block-des text-danger">
                                        <p class="recaptcha_error error">{{ $errors->register->first('recaptcha2') }}</p>
                                    </div>
                                @endif
                                <div class="col-12 mb-3">
                                    <button class="btn btn-primary w-100" type="submit" id="registerSubmit">Create Account</button>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="forgot-pass-btn">
                                        Already have an account? <a href="/login" class="text-decoration-none">Sign In</a>
                                    </div>
                                </div>
                            </div>
                        </form>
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