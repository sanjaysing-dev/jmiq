<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('upcoming-exams.edit'))
        <li>
            <a href="{{ route('upcoming-exams.edit', $course->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
        @if(hasPermission('upcoming-exams.destroy'))
            <li>
                <a href="javascript:void(0)"
                   onclick="delete_row('{{ route('upcoming-exams.destroy', $course->id) }}')"
                   data-toggle="tooltip"
                   data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
            </li>
        @endif

</ul>
