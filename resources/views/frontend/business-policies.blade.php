@extends('frontend.layouts.master')
@section('title', __('Business-Policies'))
@section('content')
<style>
    .checklist li {
    padding-left: 25px;
    font-size: 16px;
    color: #333333;
}
.checklist li::before {
    font-family: "Font Awesome 5 Pro";
    font-weight: 900;
    content: "\f00c";
    background: none;
    top: 0;
    color: #2379c3;
}
.about-us-content ul {
    list-style: decimal;
    padding-left: 13px;
}

.about-us-content ul li a {
    color: #000;
    font-size: 15px;
}

.about-us-content ul li {
    margin-block: 10;
    margin-block: 6px;
}
</style>
  <section class="inner-banner-wrap mb-0">
                <div class="inner-baner-container" style="background-image: url(../public/images/educator-img12.jpg);">
                    <div class="container">
                        <div class="inner-banner-content">
                            <h1 class="inner-title">Business Policies</h1>
                        </div>
                    </div>
                </div>
            </section>
<!--====== Start About Us Section ======-->
<section class="about-us-section p-t-50 p-t-sm-30 p-b-sm-20 p-b-50">
    <div class="container container-1278">
        <div class="row">
            <div class="col-12">
                <div class="about-us-content">
                    <h5 class="border-bottom-soft-white p-b-10 fw-semibold m-b-15">Business Policies</h5>
                    <ul>
                        <li><a href="/privacy-policy">Privacy Policy</a></li>
                                <li><a href="/cancellation-and-refund-policy">Cancellation & Refund Policy</a></li>
                                <li><a href="/terms-and-conditions">Terms & Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End About Us Section ======-->
@endsection
