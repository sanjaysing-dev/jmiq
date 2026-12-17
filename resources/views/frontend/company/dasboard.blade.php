@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))
@section('content')
    <!--====== Start Profile Dashboard Section ======-->
    <section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30">
        <div class="container container-1278">
            <div class="row">
                @include('frontend.company.company-sidebar')
                <div class="col-md-8">
                    <div class="dashboard-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h3>{{__('dashboard') }}</h3>
                                </div>
                            </div>
                            <!-- company details -->
                             <div class="col-lg-12">

                                <div class="header-top d-flex justify-content-between align-items-center">
                                    <h3 class="section-title">Hello, {{ ($user->first_name) }} {{ ($user->last_name) }}</h3>                   
                                </div>
                                
                                <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="company-dashboard">
                                            
                                            <!--  -->
                                            <div class="user-details mt-4" style="">
                                                <h5>Company Details</h5><br>
                                                <p><strong>Company name: </strong>{{ ($company->company_name) }}</p>
                                                <p><strong>Industry: </strong> {{ ($company->industry) }}</p>
                                                <p><strong>Number of employee: </strong> {{ ($company->number_of_employees) }}</p>
                                                <p><strong>Your Degination: </strong> {{ ($company->designation) }}</p>

                                                
                                            </div><br><br>
                                            <div class="edit-profile">                                              
                                                <a href="{{route('company-edit-profile')}}" class="btn btn-primary lt-space">Edit Profile</a>
                                            </div>
                                            <!--  -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--  -->
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </section>
    <!--====== End Profile Dashboard Section ======-->
@endsection
