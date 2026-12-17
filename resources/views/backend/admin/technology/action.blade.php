
<ul class="list-unstyled d-inline-flex align-items-center gap-2 mb-0">
 
    @if(hasPermission('technologies.edit'))
        <li>
            <a href="{{ route('technologies.edit', $category->id) }}" title="{{ __('edit') }}">
                <i class="las la-edit"></i>
            </a>
        </li>
    @endif

    @if(hasPermission('technologies.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('technologies.destroy', $category->id) }}')"
               title="{{ __('delete') }}">
                <i class="las la-trash-alt"></i>
            </a>
        </li>
    @endif
</ul>
