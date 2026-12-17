<div class="col-lg-6 col-sm-6" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
    <div class="course-item course-progress">
        <a href="{{ route('selected-course',$course->id) }}" class="course-item-thumb">
            <img src="{{getFileLink('402x248', $course->image) }}" alt="{{__(@$course->category->title) }}">
        </a>
        <div class="course-item-body">
            <h4 class="title">
                <a href="{{ route('selected-course',$course->id) }}">{{__(@$course->title) }}</a>
            </h4>
        </div>        
    </div>
</div>
