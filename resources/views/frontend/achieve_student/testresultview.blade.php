@extends('frontend.layouts.master')

@section('title', 'Test Results - '.$decodedMonth)

@section('content')
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>

    <div class="col-10">
        <div class="container py-5">
            <div class="mx-auto" style="max-width: 960px;">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header text-white text-center py-4" style="background: linear-gradient(90deg,#0066ff,#3399ff);">
                        <h3 class="fw-bold mb-0">📅 Test Results — {{ $decodedMonth }}</h3>
                        <small class="opacity-75">Answers grouped by category</small>
                    </div>

                    <div class="card-body p-5">
                        @foreach($results as $categoryId => $items)
                            @php
                                $categoryName = $items->first()->categoryTest->title ?? 'Unknown Category';
                                $avg = number_format($items->avg('rating'), 2);
                            @endphp

                            <div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
                                <h5 class="fw-bold text-primary mb-3">
                                    <img src="data:image/svg+xml;utf8,
                                        <svg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none'>
                                        <rect width='24' height='24' rx='6' fill='%232196F3'/>
                                        <path d='M17 9L10.5 15.5L7 12' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/>
                                        </svg>" style="margin-right:6px; vertical-align:middle;" />
                                        {{ $categoryName }}
                                    <span class="badge bg-primary ms-2">Avg Rating: {{ $avg }}</span>
                                </h5>

                                <table class="table table-bordered align-middle bg-white shadow-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:70%">Question</th>
                                            <th class="text-center">Your Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $res)
                                            <tr>
                                                <td>{{ $res->question->question_text ?? 'Question not found' }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary fs-6 rounded-pill px-3">
                                                        {{ $res->rating }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach

                        <div class="text-center mt-4">
                            <a href="{{ route('test.results.history') }}" class="btn btn-outline-primary rounded-pill px-4">
                                ← Back to History
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
.bg-light-subtle { background-color: #f9fbff !important; }
.card, .card * {
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 15.5px !important;
}
.table th, .table td {
    vertical-align: middle !important;
}
</style>
@endpush
