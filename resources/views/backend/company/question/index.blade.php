@extends('backend.layouts.master')
@section('title', __('categories'))
@section('content')
    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
               <div class="header-top d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h3 class="section-title mb-0">{{ __('Question List') }}</h3>

   
   <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('company.quiz.index') }}" class="btn btn-outline-secondary">
                            ← Back to Quiz
                        </a>
                        <a href="{{ route('company.quiz-section', ['quiz_id' => $quiz_id]) }}" class="btn btn-outline-secondary">
                            ← Back to Section
                        </a>

                            <a href="{{ route('company.question.create', $section_id) }}" class="btn btn-primary">
                                <i class="las la-plus me-1"></i> Create New Question
                            </a>
                    </div>
                </div>

</div>
</br>

                    <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="default-list-table table-responsive yajra-dataTable">
                                    {{ $dataTable->table() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('backend.common.delete-script')
@endsection
@push('js')
    {{ $dataTable->scripts() }}
@endpush
