<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('pre-recorded-tranning.edit'))
        <li>
            <a href="{{ route('pre-recorded-tranning.edit',$category->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
    @if(hasPermission('pre-recorded-tranning.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('pre-recorded-tranning.destroy', $category->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


