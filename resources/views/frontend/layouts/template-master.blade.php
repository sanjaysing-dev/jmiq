@extends('frontend.layouts.base')
@section('base.content')
@include('frontend.layouts.header.resumeheader')
<br>
<style>
.blurred {
    filter: blur(8px);
    pointer-events: none; /* Block clicks */
    user-select: none;    /* Prevent copying */
    position: relative;
    min-height: 400px; /* Keeps layout */
}

.blurred::after {
    content: "Please complete the form to view this resume.";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.95);
    padding: 20px 30px;
    border-radius: 8px;
    font-weight: bold;
    font-size: 18px;
    text-align: center;
    z-index: 9999;
    width: 80%;
    max-width: 420px;
}
</style>
 <div class="resume-wrapper {{ (!auth()->check() && !session('resume_unlocked')) ? 'blurred' : '' }}">
    @yield('content')
</div>
@if(!auth()->check() && !$isUnlocked)
    @include('frontend.resume.templates.resume-share-modal')
    @push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = new bootstrap.Modal(document.getElementById('companyFormModal'));
            modal.show();
        });
    </script>
    @endpush
 @endif
@include('frontend.homePage.cta')
<br>
@include('frontend.layouts.footer')
@endsection