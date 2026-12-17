@php
    $short = \Illuminate\Support\Str::limit($log->error_message, 100);
    $full  = $log->error_message;
@endphp

<div>
    {!! $short !!}
    @if(strlen($log->error_message) > 100)
        <a href="javascript:void(0);" onclick="showErrorMessage({{ $log->id }})" class="text-primary">
            {{ __('View More') }}
        </a>
    @endif
</div>
