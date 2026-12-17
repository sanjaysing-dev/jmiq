@extends('backend.layouts.master')
@section('title', __('categories'))
@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-top d-flex justify-content-between align-items-center">
                    <h3 class="section-title">{{ __('Resume') }}</h3>
                    @if(hasPermission('resume.index'))
                        <div class="options-content-right mb-12">
                            <a href="{{ route('resume.create') }}"
                               class="d-flex align-items-center btn sg-btn-primary gap-2">
                                <i class="las la-plus"></i>
                                <span>{{ __('Create New Resume') }}</span> <!-- Added text for clarity -->
                            </a>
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


        function updateStatus(input){

                const toggle = $(input);
                const resumeId = toggle.data('id'); // Get the resume ID
                console.log("resumeId",resumeId);
                
                var  status  = "";

                if ($(input).is(':checked')) {
                    status = 'active';
                } else {
                    status = 'inactive';
                }

                // AJAX request to toggle status
                $.ajax({
                    url: "{{route('toggle.status')}}",
                    type: 'POST',
                    data: {
                        id: resumeId,
                        status:status,
                        _token: '{{ csrf_token() }}' // Include CSRF token
                    },
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                title: "Status changed",
                                text: "You clicked the button!",
                                icon: "success"
                                });
                            // Reload the DataTable to reflect the updated status
                            table.ajax.reload(null, false); // false means don't reset the paging
                        } else {
                            alert('Failed to update status.');
                        }
                    },
                    error: function(xhr) {
                        alert('An error occurred: ' + xhr.responseText);
                    }
                });

        }
    </script>
@endpush