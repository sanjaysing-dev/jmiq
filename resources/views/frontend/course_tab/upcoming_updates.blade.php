@if(count($sections) > 0)

      <div class="pending-order mt-5">
        <div class="row">

                @foreach($sections as $s=>$sectionList)
                    @php 
                        $checkIsreadOrNot = checkIsreadOrNot(Auth::user()->id,"upcoming-updates",$sectionList->id);
                        $class = "bg-custom";
                        if($checkIsreadOrNot){
                            $class = "";
                        }
                    @endphp      
                    <div class="col-lg-6 col-md-6 col-sm-12 mb-4" data-aos="fade-up" >
                        <div class="course-item course-progress {{$class}}">
                            <a href="{{ route('upcoming-updates.show', $sectionList->id) }}" class="course-item-thumb">
                               
                            </a>
                            <div class="course-item-body">
                                <h4 class="title" style="display: inline-flex; gap: 95px;">
                                    <a href="{{ route('upcoming-updates.show', $sectionList->id) }}">{{ __(@$sectionList->title) }}</a>
                             
                                </h4>
                            </div>
                        </div>
                    </div>
                @endforeach

             
        </div>
   
       </div>
       @else
        <div class="alert alert-info mt-4">
            {{ __('You have not any ucoming update on your profile') }}
        </div>
    @endif


    {{-- end   --}}