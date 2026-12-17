
document.addEventListener('DOMContentLoaded', function () {
    const iframeModal = document.getElementById('_resume_preview');
    const loader = document.querySelector('.loader');
    let subsription = "{{ $subscrption }}";

    iframeModal.addEventListener('show.bs.modal', function (event) {
        loader.style.display = 'block';
        const button = event.relatedTarget;
        const type  = button.getAttribute('data-type');

        const share_url = "{{ url('resume/preview/' . Auth::user()->id) }}" + '/' + type;
        const url = button.getAttribute('data-url');
         const download_url = "{{ url('resume-download') }}" + '/' + type;

        if(subsription){
        const share = document.getElementById('_share');
        const download = document.getElementById('_download');
        const usethis = document.getElementById('_usethis');
       

        const usethis_url  = "{{ url('edit-resume') }}" + '/' + type;

        // ✅ set attributes
        usethis.setAttribute('href', usethis_url);
        //share.setAttribute('data-url', share_url);
        //  download.setAttribute('href', download_url);
        }

       const iframe = document.getElementById('iframeContent');
        iframe.style.display = 'none';
        iframe.src = 'about:blank'; // reset first

        // Small async delay avoids blank bug
        setTimeout(() => {
            iframe.src = url;
        }, 100);

        // On load, show iframe
        iframe.onload = function () {
            loader.style.display = 'none';
            iframe.style.display = 'block';
        };

        // ✅ Retry if still blank after 2s
        setTimeout(() => {
            if (iframe.contentDocument && iframe.contentDocument.body.innerHTML.trim() === '') {
                console.warn('Iframe blank, retrying load...');
                iframe.src = url;
            }
        }, 2000);
    });

    iframeModal.addEventListener('hidden.bs.modal', function () {
        const iframe = document.getElementById('iframeContent');
        iframe.src = ''; // clear to free memory
    });
});

$("#_editResume").on('click', function() {
    var url = $(this).attr('data-url');
    const iframe = $('#iframeContent');
    iframe.hide();
    $(".loader").show();
    iframe.attr("src", url);
    iframe.on('load', function() {
        $(".loader").hide();
        iframe.show();
    });
});
window.addEventListener('message', function (event) {
    if (event.data.action === 'closeModal') {
        $('#_resume_preview').modal('hide');
    }
});


  
$(document).ready(function() {

    var selected_country   = $('#country').val();

    var data_url = $("#country").attr('data-url');

    var stateId = $("#state").val();


    const oldStateId = '{{ old("state_id") }}';
    const defaultStateId = '{{ (isset(Auth::user()->state_id) && !empty(Auth::user()->state_id)) ? Auth::user()->state_id  : ($state["id"]) ?? "" }}';

    const selectedStateId = oldStateId || defaultStateId;


    if(selected_country!=='' || selected_country!==null){

        getState("",selected_country,data_url,selectedStateId);
    }

    var url =  $("#state").attr('data-url');


    const oldCityId = '{{ old("city_id") }}';
    const defaultCityId = '{{ (isset(Auth::user()->city_id) && !empty(Auth::user()->city_id)) ? Auth::user()->city_id  : ($city["id"]) ?? "" }}';

    const selectedCityId = oldCityId || defaultCityId;


    if(stateId!=='' || stateId!==null){

    }

    // Initialize nice-select on state dropdown
    $('#state').niceSelect();

    // Ensure nice-select is updated when state is changed manually (e.g., selecting state)
    $('#state').change(function() {
        $('#state').niceSelect('update');
    });

    // Ensure nice-select is updated when city dropdown is populated
    $('#city').niceSelect();
});



    function getState(input,selected_country="",data_url="",stateId=""){

        var countryId = $(input).val();
        if (selected_country !== '' && selected_country !== null) {
            countryId = selected_country;
        }
        var url = $(input).data('url');
        if (data_url !== '' && data_url !== null) {
            url = data_url;
        }


        if (countryId) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { country_id: countryId },
                success: function(data) {
                    // Empty the state dropdown before adding new options
                    $('#state').empty().append('<option value="">' + 'Select State' + '</option>');

                    // Add new state options
                    $.each(data, function(index, state) {
                        if (index === 0) return;

                         let selected = stateId == state.id ? 'selected' : '';

                        $('#state').append('<option value="' + state.id + '" '+selected+'>' + state.text + '</option>');
                    });

                    // Reinitialize nice-select to update the state dropdown
                    $('#state').niceSelect('update');

                    // Trigger state change to load cities if needed
                    $('#state').trigger('change');
                }
            });
        } else {
            // Empty state and city dropdowns if no country selected
            $('#state').empty().append('<option value="">' + 'Select State' + '</option>');
            $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
        }

    }



    /**
     * @Author : Kalpana Gupta
     * @return : html
     * @pram   : string
     * */

      function getCity(input,state_id="",state_url="",selected_city=""){

        const oldCityId = '{{ old("city_id") }}';

        const  defaultCityId  = '{{ (isset(Auth::user()->city_id) && !empty(Auth::user()->city_id)) ? Auth::user()->city_id  : ($city["id"]) ?? "" }}';

         selected_city = oldCityId || defaultCityId;


        var stateId = $(input).val();

        if (state_id !== '' && state_id !== null) {
            stateId = state_id;
        }
        var url = $(input).data('url');
        if (state_url !== '' && state_url !== null) {
            url = state_url;
        }

         if (stateId) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { state_id: stateId },
                success: function(data) {
                    // Empty the city dropdown before adding new options
                    $('#city').empty().append('<option value="">' + 'Select City' + '</option>');

                    // Add new city options
                    $.each(data, function(index, city) {
                        if (index === 0) return;

                        let selected = selected_city == city.id ? 'selected' : '';



                        $('#city').append('<option value="' + city.id + '" '+selected+'>' + city.text + '</option>');
                    });

                    // Reinitialize nice-select to update the city dropdown
                    $('#city').niceSelect('update');
                }
            });
        } else {
            // Empty city dropdown if no state selected
            $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
        }

    }

    // end


    $(document).ready(function () {
        $('#key_skills').select2({
            placeholder: "{{ __('Select or type skills') }}",
            tags: true,
            tokenSeparators: [',', ' '],
            width: '100%',
            dropdownParent: $('#jobseekerFormModal') // 👈 This is the key fix!
        });
    });



    document.addEventListener("DOMContentLoaded", function () {
        const errorField = document.querySelector('.text-danger');
        if (errorField) {
            errorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });





$(document).ready(function () {

    $('#resumeForm').on('submit', function (e) {
        e.preventDefault(); // prevent default form submission

        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('add-student-profile-withform') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                var url = $("#_resume_preview").attr('data-url');
                $("#iframeContent").attr("src", url);

                Swal.fire({
                    title: "Resume updated successfully!",
                    icon: "success"
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload(); // optional: remove this if you don’t want a reload
                    }
                });
            },
            error: function (xhr) {
                let response = xhr.responseJSON || {};
                let message = '';

                // Clear old error highlights
                $('#resumeForm input, #resumeForm select, #resumeForm textarea').removeClass('is-invalid');

                if (xhr.status === 422 && response.errors) {
                    // Laravel validation errors
                    $.each(response.errors, function (field, msgs) {
                        let label = field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                        message += '<b>' + label + ':</b> ' + msgs.join(', ') + '<br>';

                        // Highlight invalid fields
                        $('[name="' + field + '"]').addClass('is-invalid');
                    });
                } else if (response.message) {
                    message = response.message;
                } else {
                    message = "An unexpected error occurred. Please check your input and try again.";
                }

                Swal.fire({
                    title: "Error",
                    html: message,
                    icon: "error"
                });
            }
        });
    });

});


document.addEventListener('DOMContentLoaded', function () {
    const downloadBtn = document.getElementById('_download');

    if (!downloadBtn) return;

    downloadBtn.addEventListener('click', function (e) {
        e.preventDefault();

        const iframe = document.getElementById('iframeContent');
        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
       const resumeElement = iframeDoc.body;

        if (!resumeElement) {
            alert("Resume content not found.");
            return;
        }

        // ✅ Fix images globally (keep aspect ratio)
        resumeElement.querySelectorAll("img").forEach(img => {
            img.style.height = "auto";
            img.style.maxWidth = "100%";
            img.style.objectFit = "cover";
            img.style.objectPosition = "center";
        });

        // ✅ Inline computed styles so fonts/design are preserved
        const allElems = resumeElement.querySelectorAll("*");
        allElems.forEach(el => {
            const computed = iframeDoc.defaultView.getComputedStyle(el);
            const inlineStyles = `
                font-family:${computed.fontFamily};
                font-size:${computed.fontSize};
                font-weight:${computed.fontWeight};
                color:${computed.color};
                line-height:${computed.lineHeight};
            `;
            el.setAttribute("style", (el.getAttribute("style") || "") + inlineStyles);
        });

        // ✅ Save original button content (icon)
        const originalHTML = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
        downloadBtn.disabled = true;

        // ✅ PDF options
        const opt = {
            margin: [5, 0, 5, 0], // small top/bottom gap
            filename: 'resume-preview.pdf',
            image: { type: 'jpeg', quality: 1 },
            html2canvas: { scale: 2, useCORS: true, letterRendering: true, scrollY: 0 },
            jsPDF: { unit: 'pt', format: 'a4', orientation: 'portrait' },
            pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
        };

        // ✅ Export only modal content
        html2pdf().set(opt).from(resumeElement).save().then(() => {
            downloadBtn.innerHTML = originalHTML;
            downloadBtn.disabled = false;
        });
    });
});




 