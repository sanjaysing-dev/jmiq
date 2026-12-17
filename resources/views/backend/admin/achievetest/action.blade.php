{{-- resources/views/backend/admin/test/action.blade.php --}}
<ul class="list-unstyled d-inline-flex align-items-center gap-2 mb-0">
    {{-- View Sections --}}
    <li>
        <a href="{{ route('showQuestions', $category->id) }}"
           class="btn btn-sm btn-outline-info">
            Question List
        </a>
    </li>

    @if(hasPermission('test.edit'))
        <li>
            <a href="{{ route('category-test.edit', $category->id) }}" title="{{ __('edit') }}">
                <i class="las la-edit"></i>
            </a>
        </li>
    @endif

    @if(hasPermission('test.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('category-test.destroy', $category->id) }}')"
               title="{{ __('delete') }}">
                <i class="las la-trash-alt"></i>
            </a>
        </li>
    @endif
</ul>
