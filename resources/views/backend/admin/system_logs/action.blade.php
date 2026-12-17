<ul class="d-flex gap-30 justify-content-end align-items-center">
    @if(hasPermission('log.edit'))        
    @endif
    @if(hasPermission('log.destroy'))
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('admin.system-log.destroy', $log->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
    @endif
</ul>


