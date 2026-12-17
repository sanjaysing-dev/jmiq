@extends('frontend.layouts.master')
@section('title', __('about'))
@section('content')
<style>
    .jumbotron.text-center {
    height: 17em;
}

input.form-control.col-md-6 {
    width: 50%;
    margin-right: 1em;
    display: inline;
    height: 49px;
}

div#notes {
    margin-top: 2%;
    width: 98%;
    margin-left: 1%;
}

@media (min-width: 991px) {
	.col-md-9.col-sm-12 {
    	margin-left: 12%;
	}
}
</style>
<!--====== Start About Us Section ======-->
<section class="about-us-section p-t-50 p-t-sm-30 p-b-sm-20 p-b-50">
    <div class="container container-1278">
        <div class="row">
            <div class="col-12">
                <div class="about-us-content">
                   <div class="container">
                  <!-- Instructions -->
                  <!--<div class="row">-->
                  <!--  <div class="alert alert-success col-md-12" role="alert" id="notes">-->
                  <!--    <h4>NOTES</h4>-->
                  <!--    <ul>-->
                  <!--      <li>You will recieve a verification code on your mail after you registered. Enter that code below.</li>-->
                  <!--      <li>If somehow, you did not recieve the verification email then <a href="#">resend the verification email</a></li>-->
                  <!--    </ul>-->
                  <!--  </div>-->
                  <!--</div>-->
                  <!-- Verification Entry Jumbotron -->
                  <div class="row">
                    <div class="col-md-12">
                      <div class="jumbotron text-center">
                       <h2>Your account is created sucessfully and send link in your register email address</h2>
                       <a href="{{ route('resend-email-link') }}"> <input class="btn btn-primary btn-lg col-md-2 col-sm-2" type="submit" value="Resend  link" style="height: auto; width: auto;"><a>
                      </div>
                    </div>
                  </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End About Us Section ======-->
@endsection
