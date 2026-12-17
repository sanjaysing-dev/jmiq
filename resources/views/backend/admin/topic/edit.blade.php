@extends('backend.layouts.master')
@section('title', 'Edit Topic')

@section('content')
<div class="container">
    <h3>Edit Topic</h3>
    <form method="POST" action="{{ route('topic.update', $topic->id) }}">
        @csrf
        @method('PUT')
    
        <!-- Class Single Select -->
        <div class="col-lg-12">
            <div class="mb-4">
                <label for="classroom_id" class="form-label">{{ __('Class') }}</label>
                <select name="classroom_id" id="classroom_id" class="form-control select2">
                    <option value="">{{ __('Select Class') }}</option>
                    @foreach($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" 
                            {{ $topic->classroom_id == $classroom->id ? 'selected' : '' }}>
                            {{ $classroom->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Subjects Single Select (dynamic) -->
        <div class="col-lg-12">
            <div class="mb-4">
                <label for="class_subject_id" class="form-label">{{ __('Subjects') }}</label>
                <select name="class_subject_id" id="class_subject_id" class="form-control select2">
                    <option value="">{{ __('Select Subject') }}</option>
                    <!-- Will be loaded dynamically -->
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $topic->name) }}" placeholder="Enter Name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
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

        let selectedClassId = "{{ $topic->classroom_id }}";
        let selectedSubjectId = "{{ $topic->class_subject_id }}";

        function loadSubjects(classId, selectedSubjectId = null) {
            if (classId) {
                $.ajax({
                    url: "{{ route('get.subjects.by.class') }}",
                    type: "GET",
                    data: { class_id: classId },
                    success: function (data) {
                        $('#class_subject_id').empty().append('<option value="">Select Subject</option>');
                        $.each(data, function (key, subject) {
                            let selected = subject.id == selectedSubjectId ? 'selected' : '';
                            $('#class_subject_id').append('<option value="'+ subject.id +'" '+ selected +'>'+ subject.name +'</option>');
                        });
                        $('#class_subject_id').trigger('change'); // refresh select2
                    }
                });
            } else {
                $('#class_subject_id').empty().append('<option value="">Select Subject</option>');
            }
        }

        // Load subjects when class changes
        $('#classroom_id').on('change', function () {
            loadSubjects($(this).val());
        });

        // On page load, trigger auto-fill
        if (selectedClassId) {
            loadSubjects(selectedClassId, selectedSubjectId);
        }
    });
</script>
@endpush
