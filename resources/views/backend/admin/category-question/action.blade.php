<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('question.edit'))
        <li>
            <a href="{{ route('question.edit', $category->id) }}"><i class="las la-edit"></i></a>
        </li>
    @endif
    @if(hasPermission('question.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('question.destroy', $category->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


