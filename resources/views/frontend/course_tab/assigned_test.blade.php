<div class="row">

            {{-- Center: Assigned Tests --}}
            <div class="col-md-5">
                @if($tests->count())
                    <div class="list-group">
                        @foreach($tests as $test)
                        @php 
                        $checkIsreadOrNot = checkIsreadOrNot(Auth::user()->id,"assignes-test",$test->id);
                        $class = "bg-custom";
                        if($checkIsreadOrNot){
                            $class = "";
                        }
                    @endphp
                            <div class="list-group-item d-flex justify-content-between align-items-start {{$class}}">
                                <div class="me-6">
                                    <h5>{{ $test->title }}</h5>
                                    <p class="mb-1">Course: {{ $test->cdata->title ?? 'N/A' }}</p>
                                    <p class="mb-1">Duration:  {{ $test->sections_sum_duration ?? 'N/A' }} minutes</p>
                                    <small>Available From: {{ $test->starts_at ? $test->starts_at->format('d M Y H:i') : 'Anytime' }}</small><br>
                                    <small>Ends At: {{ $test->ends_at ? $test->ends_at->format('d M Y H:i') : 'No Limit' }}</small>
                                </div>

                                @php
                                    $attempted = \App\Models\Testattempts::where('user_id', auth()->id())
                                                ->where('course_id', $test->cdata->id)
                                                ->where('test_id', $test->id)
                                                ->first();
                                    $now = \Carbon\Carbon::now();
                                @endphp

                                <div class="text-end">
                                    @if($attempted && $attempted->submitted)
                                        <a href="{{ route('test.result', $test->id) }}" class="btn btn-outline-primary btn-sm mb-1">View Results</a>
                                          </br> </br>
                                        <button class="btn btn-secondary btn-sm mb-1" disabled>Already Attempted</button>
                                    @elseif(($test->starts_at && $now->lt($test->starts_at)) || ($test->ends_at && $now->gt($test->ends_at)))
                                        <button class="btn btn-warning btn-sm" disabled>Not Available</button>
                                    @else
                                        <a href="{{ route('test.startsection', [$test->id, $test->sections->first()->id ?? 1]) }}" class="btn btn-primary">Start Test</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="pagination-wrapper mt-3">
                            {{ $tests->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        No tests assigned to your role at this time.
                    </div>
                @endif
            </div>         
            </div>
        </div>