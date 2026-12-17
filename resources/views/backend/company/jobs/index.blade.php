@extends('backend.layouts.companymaster')
@section('title', __('Jobs'))

@section('content')
 <link rel="stylesheet" href="{{ static_asset('admin/css/additional.css') }}?v={{ setting('current_version') }}">
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">

                {{-- Header --}}
                <div class="header-top d-flex justify-content-between align-items-center">
                    <h3 class="section-title">{{ __('Jobs') }}</h3>
                        <div class="oftions-content-right mb-12">
                            <a href="{{ route('company.jobs.create') }}"
                               class="d-flex align-items-center btn sg-btn-primary gap-2">
                                <i class="las la-plus"></i>
                                <span>{{ __('Create New Job') }}</span>
                            </a>
                        </div>
                </div>

                {{-- Filters --}}
                <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30 mb-3">
                    <form id="job-filter-form" class="row g-3">
                        <div class="col-md-3">
                            <label for="filter_status" class="form-label">{{ __('Status') }}</label>
                            <select id="filter_status" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                <option value="1">{{ __('Active') }}</option>
                                <option value="0">{{ __('Inactive') }}</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="filter_job_type" class="form-label">{{ __('Job Type') }}</label>
                            <select id="filter_job_type" class="form-select">
                                <option value="">{{ __('All Types') }}</option>
                                <option value="Full-time">{{ __('Full-time') }}</option>
                                <option value="Part-time">{{ __('Part-time') }}</option>
                                <option value="Intern">{{ __('Intern') }}</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="filter_date" class="form-label">{{ __('Application Deadline') }}</label>
                            <input type="date" id="filter_date" class="form-control">
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="filterBtn" class="btn btn-success me-2">{{ __('Filter') }}</button>
                            <button type="button" id="resetFilterBtn" class="btn btn-secondary">{{ __('Reset') }}</button>
                        </div>
                    </form>
                </div>

                {{-- DataTable --}}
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

    <script>
        $(document).ready(function () {
            let table = $('.dataTable').DataTable();

            $('#filterBtn').on('click', function () {
                let status = $('#filter_status').val();
                let jobType = $('#filter_job_type').val();
                let date = $('#filter_date').val();

                table.ajax.url(`{{ route('company.jobs.index') }}?status=${status}&job_type=${jobType}&date=${date}`).load();
            });

            $('#resetFilterBtn').on('click', function () {
                $('#filter_status').val('');
                $('#filter_job_type').val('');
                $('#filter_date').val('');

                table.ajax.url(`{{ route('company.jobs.index') }}`).load();
            });
        });
    </script>
@endpush
