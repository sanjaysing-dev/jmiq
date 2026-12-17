@extends('backend.layouts.master')
@section('title', __('videointro'))
@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-top d-flex justify-content-between align-items-center">
                    <h3 class="section-title">{{ __('Resume - Introduction Video') }}</h3>
                    @if(hasPermission('resume.index'))
                        <div class="options-content-right mb-12">
                            
                        </div>
                    @endif
                </div>
                <div class="bg-white radius-border p-20 p-sm-30 pt-sm-30">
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
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#resumeTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('resume.index') }}', // Adjust this to your route
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'type', name: 'type' },
                    { data: 'image', name: 'image' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'updated_at', name: 'updated_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });
            // Handle toggle status click
            
        });


        
    </script>
@endpush