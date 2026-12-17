@extends('backend.layouts.master')
@section('title', __('Job Application'))

@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">

                {{-- Header --}}
                <div class="header-top d-flex justify-content-between align-items-center">
                    <h3 class="section-title">{{ __('Job Application') }}</h3>
                </div>

                {{-- Filters --}}
                <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30 mb-3">
                    <form id="job-filter-form" class="row g-3">
                        <div class="col-md-3">
                            <label for="filter_job_id" class="form-label">{{ __('Job List') }}</label>
                            <select id="filter_job_id" class="form-select">
                                <option value="">{{ __('All Jobs') }}</option>
                                @foreach($jobs as $id => $title)
                                    <option value="{{ $id }}" {{ $selectedJobId == $id ? 'selected' : '' }}>
                                        {{ $title }}
                                    </option>
                                @endforeach
                            </select>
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

            // Filter button
            $('#filterBtn').on('click', function () {
                let jobId = $('#filter_job_id').val();
                table.ajax.url(`{{ route('all-user-job-list') }}?job_id=${jobId}`).load();
            });

            // Reset button
            $('#resetFilterBtn').on('click', function () {
                $('#filter_job_id').val('');
                table.ajax.url(`{{ route('all-user-job-list') }}`).load();
            });

            // Auto-filter if redirected from Applications Count
            let preSelectedJob = "{{ $selectedJobId }}";
            if (preSelectedJob) {
                table.ajax.url(`{{ route('all-user-job-list') }}?job_id=${preSelectedJob}`).load();
            }
        });
    </script>
@endpush
