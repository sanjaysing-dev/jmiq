<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('skill.edit'))
        <li>
            <a href="{{ route('skill-discussion.edit',$row->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
    @if(hasPermission('skill.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('skill-discussion.delete', $row->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


