<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('jobs.edit'))
        <li>
            <a href="{{ route('jobs.edit',$category->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
    @if(hasPermission('jobs.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('jobs.destroy', $category->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


