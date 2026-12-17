
<div class="col-md-8">
                <div class="purchase-courses-wrapper">
                    @if($upcoming_Lectures->count())
                        <div class="row g-4 course_section_wrap">
                            @foreach($upcoming_Lectures as $key => $lecture)
                                @php 
                                $checkIsreadOrNot = checkIsreadOrNot(Auth::user()->id,"upcoming-lecture",$lecture->id);
                                $class = "bg-custom";
                                if($checkIsreadOrNot){
                                    $class = "";
                                }
                                @endphp

                                <div class="col-lg-6 col-sm-6" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
                                    <div class="course-item-body">
                                            <h4 class="title">
                                                <a href="">{{__(@$lecture->title) }}</a>
                                            </h4>
                                        </div>   
                                    <div class="course-item course-progress {{$class}}">
                                        <a href="{{$lecture->meeting_link}}" target="_blank" data-module-id="{{$lecture->id}}" data-user-id="{{Auth::user()->id}}" class="course-item-thumb meeting-link" onclick="decreaseBadgeCount(this)">
                                            {{-- <img src="" alt="{{__(@$lecture->title) }}"> --}}
                                            {{$lecture->meeting_link}}
                                            
                                        </a>
                                        <p>meeting_id: {{$lecture->meeting_id}}</p>
                                           <p>scheduled_at: {{$lecture->scheduled_at}}</p>
                                            @if($lecture->status == 'expired')
                                          <span class="badge bg-danger">Expired</span>
                                          @endif
                                                                             
                                    </div>
                                </div>

                            @endforeach

                        </div>
                    @else
                        <div class="alert alert-info mt-4">
                            {{ __('You have not any upcoming lectures on your profile') }}
                        </div>
                    @endif

                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-12 d-flex justify-content-center">
                            {{ $upcoming_Lectures->links() }}
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>


@push('js')
<script>

    function decreaseBadgeCount(input) {
            console.log("here somcs");
        var data_module_id = $(input).attr('data-module-id');
        var user_id = $(input).attr('data-user-id');
        var posturl =  "{{route('coure-tab.update.badge')}}";

        const badge = document.getElementById('badge-count');
        if (badge) {

             $.ajax({
                url: posturl,
                type: 'POST',
                  headers: {
                  'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content'), // Set CSRF token in the headers
                },
                data: { 
                    user_id: user_id,
                    module_name: 'upcoming-lecture',    
                    module_id : data_module_id
               },
                success: function(data) {
                let count = parseInt(badge.textContent);
                if (!isNaN(count)) {
                    if (count > 1) {
                        badge.textContent = count - 1;
                    } else {
                        badge.remove();
                    }
                }
                }
            });
          
        }
    }
</script>

@endpush