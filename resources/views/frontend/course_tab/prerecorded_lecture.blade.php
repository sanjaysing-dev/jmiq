<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lectures</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- course filter -->
    @if($lectures->isNotEmpty())
    <div class="row mb-4">
        <div class="col-lg-4 ms-auto">
            <select id="courseFilter" class="form-select123 course-filter-prevideo">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif

    <div id="noLecturesMsg" class="alert alert-info" style="display:none;">
        No lectures available for selected course.
    </div>

    @if($lectures->isEmpty())
        <div class="alert alert-info">No lectures available on your profile.</div>
    @else
        <div class="row" id="lectureGrid">
        @foreach($lectures as $lecture)
        @php 
        $checkIsreadOrNot = checkIsreadOrNot(Auth::user()->id,"pre-record-lectures",$lecture->id);
          $class = "bg-custom";
          if($checkIsreadOrNot){
            $class = "";
          }
         @endphp                      
                                
            <div class="col-md-4 mb-4 lecture-card" data-course-id="{{ $lecture->course_id }}">
                <div class="card h-100 shadow-sm">
                    <div class="card-body {{$class}}">
                        @php
                            preg_match('/vimeo\.com\/(\d+)/', $lecture->video_path, $matches);
                            $vimeoId = $matches[1] ?? null;
                        @endphp

                        @if($vimeoId)
                            <div class="position-relative" style="height: 200px; overflow: hidden;">
                                <iframe
                                    src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=0"
                                    frameborder="0"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen
                                    style="width: 100%; height: 100%; pointer-events: 'auto';">
                                </iframe>
                            </div>
                        @endif

                        <br>
                        <a href="{{ route('lecture.watch', $lecture->id) }}" class="btn btn-primary">Watch Now</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
     <div class="d-flex justify-content-center mt-4">
            {{ $lectures->links() }}
        </div>
    @endif
</div>
@push('js')
<script>
    $(document).ready(function () {
         $('select').niceSelect();
        $('#courseFilter').on('change', function () {
            console.log('filter applied');
            const selectedCourseId = $(this).val();

            let visibleCount = 0;

            $('.lecture-card').each(function () {
                const lectureCourseId = $(this).data('course-id').toString();

                const shouldShow = !selectedCourseId || lectureCourseId === selectedCourseId;
                $(this).toggle(shouldShow);

                if (shouldShow) visibleCount++;
            });

            $('#noLecturesMsg').toggle(visibleCount === 0);
        });
    });
</script>
@endpush