@extends('frontend.layouts.master')
@section('title', __('exam'))

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/upcoming-exam.css')}}?v={{ setting('current_version') }}">

    <!--====== Start Exam Area ======-->
    <section class="course-area p-t-50 p-b-80 p-t-sm-30 p-b-sm-50">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 mb-4 d-flex justify-content-end">
                    <div class="btn-group">
                        <a href="{{ request()->fullUrlWithQuery(['style' => 'grid']) }}" class="btn btn-sm {{ request('style') != 'list' ? 'btn-primary' : 'btn-outline-primary' }}">{{ __('Grid') }}</a>
                        <a href="{{ request()->fullUrlWithQuery(['style' => 'list']) }}" class="btn btn-sm {{ request('style') == 'list' ? 'btn-primary' : 'btn-outline-primary' }}">{{ __('List') }}</a>
                    </div>
                </div>
            </div>

            <div class="row course_section_wrap {{ request('style') == 'list' ? 'course-items-v3 list-view' : 'course-items-v3 grid-view course-list' }}">
                @if(count($exams) > 0)
                    @foreach($exams as $key => $exam)
                        @include('frontend.exam.component', ['exam' => $exam, 'key' => $key, 'col' => 'col-lg-4'])
                    @endforeach
                @else
                    @include('frontend.not_found', ['title'=> 'exams'])
                @endif
            </div>

            @if ($exams->hasPages())
                <div class="row mt-5">
                    <div class="col-12 d-flex flex-column align-items-center">

                        <!-- Pagination Navigation -->
                        <nav>
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($exams->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link">« Previous</span></li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $exams->previousPageUrl() }}" rel="prev">« Previous</a>
                                    </li>
                                @endif

                                {{-- Page Number Links --}}
                                @foreach ($exams->links()->elements[0] as $page => $url)
                                    @if ($page == $exams->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($exams->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $exams->nextPageUrl() }}" rel="next">Next »</a>
                                    </li>
                                @else
                                    <li class="page-item disabled"><span class="page-link">Next »</span></li>
                                @endif
                            </ul>
                        </nav>

                        <!-- Pagination Summary -->
                        <div class="text-muted small mt-2">
                            Showing {{ $exams->firstItem() }} to {{ $exams->lastItem() }} of {{ $exams->total() }} results
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!--====== End Exam Area ======-->
@endsection
