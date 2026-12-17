<ul class="d-flex gap-30 justify-content-end align-items-center">        
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('company.invitation.delete', $invitation->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
</ul>


