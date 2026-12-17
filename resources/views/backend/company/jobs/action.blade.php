<ul class="d-flex gap-30 justify-content-end align-items-center">
    
        <li>
            <a href="{{ route('company.jobs.edit',$job->id) }}"><i class="las la-edit"></i></a>
        </li>
   
        <li>
            <a href="javascript:void(0)"
               onclick="delete_row('{{ route('company.jobs.destroy', $job->id) }}')"
               data-toggle="tooltip"
               data-original-title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a>
        </li>
   
</ul>


