
<ul class="list-unstyled d-inline-flex align-items-center gap-2 mb-0">
 
        <li>
            <a href="{{ route('company.technologies.edit', $category->id) }}" title="{{ __('edit') }}">
                <i class="las la-edit"></i>
            </a>
        </li>

        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('company.technologies.destroy', $category->id) }}')"
               title="{{ __('delete') }}">
                <i class="las la-trash-alt"></i>
            </a>
        </li>
</ul>
