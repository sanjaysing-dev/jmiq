<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('admin.resume-share-details'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('delete-share-details', $row->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


