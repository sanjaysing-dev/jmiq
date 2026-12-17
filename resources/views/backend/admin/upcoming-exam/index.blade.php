@extends('backend.layouts.master')
@section('title', __('Exam List'))
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-top d-flex justify-content-between align-items-center">
                    <h3 class="section-title">{{__('Exam List') }}</h3>
                    @if(request()->routeIs('upcoming-exams.index'))
                        <div class="oftions-content-right mb-12">
                            <a href="#"
                               class="d-flex align-items-center btn sg-btn-primary gap-2" id="filterBTN">
                                <i class="las la-filter"></i>
                            </a>
                            @if(hasPermission('upcoming-exams.create'))
                                <a href="{{ route('upcoming-exams.create') }}"
                                   class="d-flex align-items-center btn sg-btn-primary gap-2">
                                    <i class="las la-plus"></i>
                                    <span>{{__('Add New Exam') }}</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
              

                <div
                    class="default-tab-list table-responsive default-tab-list-v2 activeItem-bd-md bg-white redious-border p-20 p-sm-30">
                   
                    <div class="default-list-table yajra-dataTable">
                        {{ $dataTable->table() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('backend.common.delete-script')
@push('js')
    {{ $dataTable->scripts() }}
    <script>
        $(document).ready(function () {
            searchCategory($('#select_category'));
            searchOrganization($('#ins_by_org'));

            $('#filterBTN').click(function () {
                $('#filterSection').toggleClass('show');
            });
        });
    </script>
@endpush
