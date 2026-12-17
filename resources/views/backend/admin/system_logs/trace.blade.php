@php
    $short = \Illuminate\Support\Str::limit($log->trace, 100);
    $full  = $log->trace;
@endphp

<div>
    {!! $short !!}
    @if(strlen($log->trace) > 100)
        <a href="javascript:void(0);" onclick="showTraceMessage({{ $log->id}})" class="text-primary">
            {{ __('View More') }}
        </a>
    @endif
</div>
