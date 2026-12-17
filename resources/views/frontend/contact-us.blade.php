@extends('frontend.layouts.master')
@section('title', __('Contact-Us'))
@section('content')
 <section class="inner-banner-wrap mb-0">
                <div class="inner-baner-container" style="background-image: url(../public/images/educator-img12.jpg);">
                    <div class="container">
                        <div class="inner-banner-content">
                            <h1 class="inner-title">Contact us</h1>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Inner Banner html end-->
<!-- Contact Section Start -->
            <div class="contact-page-section pt-120 pb-120 md-pt-80 md-pb-80">
                <div class="container">
                    <div class="row contact-address-section">
                        <div class="col-lg-6 lg-pl-0 md-mb-30">
                            <div class="contact-info contact-address">
                                <div class="icon-part sky-color">
                                    <img src="../public/images/17.png" width="25px">
                                </div>
                                <div class="content-part">
                                    <h5 class="info-subtitle">Call Us</h5>
                                    <ul class="contact-list">
                                        <li><a href="tel:+91 7082897610">+91 7497079050</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 md-mb-30">
                            <div class="contact-info contact-mail">
                                <div class="icon-part">
                                    <img src="../public/images/18.png" width="30px">
                                </div>
                                <div class="content-part">
                                    <h5 class="info-subtitle">Email</h5>
                                    <ul class="contact-list">
                                        <li><a href="mailto:contact@justmyiq.com">contact@justmyiq.com</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!--div class=" col-lg-4 lg-pr-0">
                            <div class="contact-info contact-phone">
                                <div class="icon-part yellow-color">
                                   <img src="../public/images/16.png" width="22px">
                                </div>
                                <div class="content-part">
                                    <h5 class="info-subtitle">Visit us</h5>
                                    <div class="address-des">
                                        Level 2, SCO 2, Block A, Sector 8, Sonipat Haryana
                                    </div>
                                </div>
                            </div>
                        </div-->
                    </div>
                    <div class="row">
                        <div class="col-lg-6 md-mb-30">
                            <div class="contact-map">
                                <div class="icon-part">
                                    <img width="660" height="520"  src="../public/images/3886e233-2c2b-45b6-b63f-a444db4a04c5.png">
                                </div>
                              <!--iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d223442.89933185442!2d76.91903924574731!3d28.948964496205697!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390db00b8670400b%3A0x9efbd3cd589b645e!2sSonipat%2C%20Haryana!5e0!3m2!1sen!2sin!4v1718606226741!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe-->
                            </div>
                        </div>
                        <div class="col-lg-6 pl-30 md-pl-15">
                            <div class="sc-quick-contact new-style">
                                <div class="inner-part mb-40 mb-2">
                                    <h2 class="title mb-15">Let's Connect!</h2>
                                    <p>Thank you for your interest in reaching out to us! We&#39;re here to assist you with any questions, feedback, or inquiries you may have. Please feel free to get in touch using any of the methods below:</p>
                                </div>
                                <div id="form-messages"></div>
                                <form class="form" id="contact-form" method="post" action="{{ route('front.contact-us') }}">
                                     @csrf
                                    <div class="row">
                                        <div class="col-lg-6 mb-35 col-md-12">
                                            <input class="from-control" type="text" id="name" name="name" placeholder="Name" required="">
                                        </div> 
                                        <div class="col-lg-6 mb-35 col-md-12">
                                            <input class="from-control" type="text" id="email" name="email" placeholder="Email" required="">
                                        </div>   
                                        <div class="col-lg-6 mb-35 col-md-12">
                                            <input class="from-control" type="text" id="phone" name="phone" placeholder="Phone" required="">
                                        </div>   
                                        <div class="col-lg-6 mb-35 col-md-12">
                                            <input class="from-control" type="text" id="subject" name="subject" placeholder="Subject" required="">
                                        </div>
                                     
                                        <div class="col-lg-12 mb-30">
                                            <textarea class="from-control" id="message" name="message" placeholder=" Message" required=""></textarea>
                                        </div>
                                    </div>
                                    @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
 
                                                <div id="recaptcha" class="mb-3"></div>
                                                <input type="hidden" name="recaptcha" id="recaptcha_token" value="">
                                                <div class="nk-block-des text-danger">
                                                    <p class="recaptcha_error error">{{ $errors->first('recaptcha') }}</p>
                                                </div>
                                    @endif   
 
                                    <div class="form-group mb-0">
                                        <input class="btn-send" type="submit" value="Submit Now">
                                    </div>       
                                </form>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
@endsection
 
@push('js')
<script>
    window.recaptchaConfig = {
        siteKey: '{{ setting('recaptcha_Site_key') }}'
    };
</script>
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
<script src="{{ static_asset('frontend/js/recaptcha_init.js') }}"></script>
@endpush
