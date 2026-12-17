@php 
$content = $resume_template_detail ? $resume_template_detail->content : '';

foreach ($data as $key => $value) {
    $content = str_replace('{'.$key.'}', $value, $content);
}

@endphp
{!! $content !!}