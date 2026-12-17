@extends('backend.layouts.master')
@section('title', 'Add New name')

@section('content')
<div class="container">
    <h3>Add New Topic</h3>
    <form method="POST" action="{{ route('topic.store') }}">
        @csrf
    
        <!-- Class Single Select -->
        <div class="col-lg-12">
            <div class="mb-4">
                <label for="classroom_id" class="form-label">{{ __('Class') }}</label>
                <select name="classroom_id" id="classroom_id" class="form-control select2">
                    <option value="">{{ __('Select Class') }}</option>
                    @foreach($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" 
                            {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                            {{ $classroom->name }}
                        </option>
                    @endforeach
                </select>
                <div class="nk-block-des text-danger">
                    <p class="classroom_id_error error"></p>
                </div>
            </div>
        </div>

        <!-- Subjects Single Select (dynamic) -->
        <div class="col-lg-12">
            <div class="mb-4">
                <label for="class_subject_id" class="form-label">{{ __('Subjects') }}</label>
                <select name="class_subject_id" id="class_subject_id" class="form-control select2">
                    <option value="">{{ __('Select Subject') }}</option>
                    <!-- Subjects will load dynamically -->
                </select>
                <div class="nk-block-des text-danger">
                    <p class="class_subject_id_error error"></p>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="Enter Name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-success">Create</button>
    </form>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select option",
            allowClear: true,
            width: '100%'
        });

        // On class change, load related subjects
        $('#classroom_id').on('change', function () {
            let classId = $(this).val();
            if (classId) {
                $.ajax({
                    url: "{{ route('get.subjects.by.class') }}",
                    type: "GET",
                    data: { class_id: classId },
                    success: function (data) {
                        $('#class_subject_id').empty().append('<option value="">Select Subject</option>');
                        $.each(data, function (key, subject) {
                            $('#class_subject_id').append('<option value="'+ subject.id +'">'+ subject.name +'</option>');
                        });
                        $('#class_subject_id').trigger('change'); // refresh select2
                    }
                });
            } else {
                $('#class_subject_id').empty().append('<option value="">Select Subject</option>');
            }
        });
    });
</script>
@endpush

@push('css_asset')
<link href="{{ static_asset('frontend/css/jsdelivr.select2.min.css') }}" rel="stylesheet">

@endpush

@push('js_asset')
<script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>
@endpush
