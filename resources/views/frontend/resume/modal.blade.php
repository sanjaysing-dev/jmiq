<style>
.modal-body {
    position: relative; /* Set position to relative to position the loader inside */
}
.loader {
    position: absolute; /* Position it absolutely within the modal body */
    top: 50%; /* Center vertically */
    left: 50%; /* Center horizontally */
    transform: translate(-50%, -50%); /* Adjust position to the center */
    border: 16px solid #f3f3f3; /* Light grey */
    border-top: 16px solid #3498db; /* Blue */
    border-radius: 50%;
    width: 70px; /* Size of the loader */
    height: 70px; /* Size of the loader */
    animation: spin 2s linear infinite; /* Animation */
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
<div class="modal" id="_resume_preview" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="width: 1100px; position: relative; right: 60%;">
      <div class="modal-header d-flex justify-content-between align-items-center">
        <h5 class="modal-title">Resume</h5>
        
       
        <div class="d-flex gap-2 align-items-center">
          @if($subscrption)
           <a href="" id="_usethis" target="_blank" class="btn btn-primary">Use This Template</a>
          
          @else
          <a href="{{ route('course.details','career-360') }}"  target="_blank" class="btn btn-primary">Use This Template</a>
         
          @endif
          <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>
      </div>
      <div class="modal-body" style="height: 700px !important">
        <div class="overlay">
          <div class="loader" style="display: none;"></div>
        </div>
        <iframe id="iframeContent" src="" width="100%" height="600px" frameborder="0" allowfullscreen></iframe>
        
      </div>
    </div>
  </div>
</div>
@push('js')

<script>
    $('._shareableLink').on('click', function () {
        const url = $(this).data('url');
        window.open(url, '_blank');
    });
</script>

@endpush