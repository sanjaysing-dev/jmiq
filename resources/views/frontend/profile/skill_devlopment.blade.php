@extends('frontend.layouts.master')
@section('title', __('my_purchase_course'))

@section('content')
<section class="purchase-courses-section py-5">
    <div class="container-fluid">
        <div class="row">
            @include('frontend.profile.sidebar')

            <div class="col-md-8">
                <div class="purchase-courses-wrapper">                    
                    <h2>{{__('Skill Development') }}</h2>
                     <div class="row g-4 course_section_wrap">
                            <iframe src="https://player.vimeo.com/video/1084537" width="100%" height="480" frameborder="0" allowfullscreen></iframe>                            
                     </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

