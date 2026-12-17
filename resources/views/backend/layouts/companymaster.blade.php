@extends('backend.layouts.base')
@section('base.content')

       <!-- @include('backend.company.partials.header') -->
        @include('backend.company.partials.companymenuheader')
   

    <main class="">
    
        <div class="main-content-wrapper">
            @yield('content')
        </div>
    </main>

    @include('backend.layouts.footer')
@endsection
