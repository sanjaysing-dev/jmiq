<ul class="d-flex gap-30 justify-content-end align-items-center">
     @if(hasPermission('question.index'))
        <li>
            <a href="{{ route('question.index', $category->id) }}"
               data-toggle="tooltip"
               title="{{ __('Create Question') }}">
                <i class="las la-plus-circle text-success"></i>
            </a>
        </li>
    @endif
    @if(hasPermission('test.edit'))
        <li>
            <a href="{{ route('test.edit',$category->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
    @if(hasPermission('test.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('test.destroy', $category->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


