<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('pre-recorded-lectures.edit'))
        <li>
            <a href="{{ route('pre-recorded-lectures.edit',$category->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
    @if(hasPermission('pre-recorded-lectures.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('pre-recorded-lectures.destroy', $category->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


