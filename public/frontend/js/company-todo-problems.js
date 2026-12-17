
    var quill = new Quill('#editor', {
      theme: 'snow'
    });

    function saveContent() {
      let html = quill.root.innerHTML;
      alert("Saved Instructions:\n\n" + html);
    }
 

    const sectionInput = document.getElementById("sectionName");
    const createBtn = document.getElementById("createSectionBtn");
    sectionInput.addEventListener("input", function() {
        createBtn.disabled = !this.value.trim();
    });

$(document).ready(function () {

   $(document).on("click", ".toggle-delete", function () {
        let block = $(this).closest(".question-block");
        block.find(".remove-icon").toggleClass("d-none");
    });

   $(document).on("click", ".remove-icon", function () {
        let el = $(this); 
        let questionId = el.data("question-id");
        let testId = el.data("test-id");

        let removeUrl = window.APP.baseUrl + "/company/dotest/" + testId + "/questions/detach";

        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to remove this question from the test?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, remove it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: removeUrl,
                    type: "POST",
                    data: {
                        _token: window.APP.csrfToken,
                        question_id: questionId
                    },
                    success: function (resp) {
                        if (resp.status === "ok") {
                            el.closest(".question-block").remove();

                            Swal.fire({
                                title: "Success!",
                                text: "Question removed successfully!",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then(() => {
                                window.location.href = window.APP.baseUrl + "/company/dotest/" + testId + "/problems";
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: resp.message || "Unable to remove question.",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    },
                    error: function (xhr) {
                        console.error("Remove error:", xhr);
                        Swal.fire({
                            title: "Error",
                            text: xhr.responseJSON?.message || "Server error while removing question.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                });
            }
        });
    });



    
    $(document).on('submit', '#updateTestForm', function (e) {
    e.preventDefault();

    const quillContent = quill.root.innerHTML;
    $('#instructions').val(quillContent);

    const formData = $(this).serialize();
    const testId = $(this).find('input[name="test_id"]').val();
    const updateUrl = window.APP.baseUrl + "/company/dotest/" + testId + "/update";

        $.ajax({
            url: updateUrl,
            type: "POST",
            data: formData,
            success: function (response) {
                Swal.fire({
                    title: "Success!",
                    text: response.message || "Test updated successfully!",
                    icon: "success",
                    confirmButtonText: "OK"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = window.APP.baseUrl + "/company/dotest/" + testId + "/problems?tab=settings";
                    }
                });
            },
            error: function (xhr) {
            Swal.fire({
                title: "Error",
                text: xhr.responseJSON?.message || "Something went wrong! Please fill all required fields.",
                icon: "error",
                confirmButtonText: "OK"
            });
         }
        });
    });


    $(document).on('click', '.clone-test', function (e) {
        e.preventDefault();

        const testId = $(this).data('id');
        const cloneUrl = window.APP.baseUrl + "/company/dotest/" + testId + "/clone";

        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to clone this test? All sections and questions will be duplicated.",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, clone it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: cloneUrl,
                    type: "POST",
                    data: {
                        _token: window.APP.csrfToken
                    },
                    success: function (res) {
                        if (res.success) {
                            Swal.fire({
                                title: "Success!",
                                text: res.message || "Clone created successfully!",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then(() => {
                                // optional redirect
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: res.message || "Unable to clone this test.",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    },
                    error: function (xhr) {
                        console.error("Clone error:", xhr);
                        Swal.fire({
                            title: "Error",
                            text: xhr.responseJSON?.message || "Something went wrong while cloning.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                });
            }
        });
    });



    $(document).on('click', '.btn-archive', function (e) {
        e.preventDefault();

        let testId = $(this).data('id');
        let archiveUrl = window.APP.baseUrl + "/company/tests/" + testId + "/archive" ;


        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to archive this test?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, archive it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: archiveUrl,
                    type: "POST",
                    data: {
                        _token: window.APP.csrfToken,
                        id: testId
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Archived!",
                            text: response.message || "Test archived successfully.",
                            icon: "success",
                            confirmButtonColor: "#3085d6"
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function () {
                        Swal.fire({
                            title: "Error",
                            text: "Something went wrong!",
                            icon: "error",
                            confirmButtonColor: "#3085d6"
                        });
                    }
                });
            }
        });
    });


    $(document).on('click', '.cancel-test', function (e) {
        e.preventDefault();

        let testId = $(this).data('id');
        let cancelUrl = window.APP.baseUrl + "/company/tests/" + testId + "/cancel"; 

        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to cancel this test?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, cancel it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: cancelUrl, 
                    type: "POST",
                    data: {
                        _token: window.APP.csrfToken,
                        id: testId
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Cancelled!",
                            text: response.message,
                            icon: "success",
                            confirmButtonColor: "#3085d6"
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function () {
                        Swal.fire({
                            title: "Error",
                            text: "Something went wrong!",
                            icon: "error",
                            confirmButtonColor: "#3085d6"
                        });
                    }
                });
            }
        });
    });


});
 
$(function() {
  $('#daterange').daterangepicker({
    opens: 'right',
    locale: { format: 'DD-MM-YYYY' },
    autoUpdateInput: false 
  });

  $('#daterange').on('apply.daterangepicker', function(ev, picker) {
    $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
  });

  $('#daterange').on('cancel.daterangepicker', function(ev, picker) {
    $(this).val('');
  });
});




    $(document).ready(function () {
        $('#status-select').select2({
            templateResult: function (data) {
            if (!data.id) return data.text; 
            let count = $(data.element).attr('data-count') || 0; 
            return $('<span style="display:flex; justify-content:space-between; width:100%;">' +
                        '<span>' + data.text + '</span>' +
                        '<span>' + count + '</span>' +
                    '</span>');
            },
            templateSelection: function (data) {
            return data.text || data.id;
            },
            minimumResultsForSearch: -1 
        });
    }); 
 

  
  $(document).ready(function () {
      const urlParams = new URLSearchParams(window.location.search);
      const activeTab = urlParams.get('tab');

      if (activeTab === 'candidates') {
          $('#candidates-tab').tab('show');

      } if (activeTab === 'settings') {
          $('#settings-tab').tab('show');

      }
      
      $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
          const tabId = $(e.target).attr('id'); 
          if (tabId !== 'candidates-tab') {
              const newUrl = window.location.pathname;
              window.history.replaceState({}, '', newUrl);
          }
      });
  });



$(document).on('submit', '#scheduleForm', function (e) {
    e.preventDefault();

    const testId = $(this).find('input[name="test_id"]').val();
    const startTime = $('#start_time').val();
    const endTime = $('#end_time').val();
    const scheduleUrl = window.APP.baseUrl + "/company/tests/" + testId + "/schedulesave";

    if (!startTime || !endTime) {
        Swal.fire('Error', 'Please select both start and end times.', 'error');
        return;
    }

    $.ajax({
        url: scheduleUrl,
        type: "POST",
        data: {
            _token: window.APP.csrfToken,
            id: testId,
            start_time: startTime,
            end_time: endTime
        },
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Saved!',
                text: response.message || 'Schedule saved successfully.'
            });
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Something went wrong while saving schedule!'
            });
        }
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const reviewButtons = document.querySelectorAll('.review-btn');
    const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
    const loader = document.getElementById('loader');
    const content = document.getElementById('review-content');
    const answersContainer = document.getElementById('answers-container');
    const submitBtn = document.getElementById('submit-marks-btn');

    const modalEl = document.getElementById('reviewModal');

    modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const instance = bootstrap.Modal.getInstance(modalEl);
            if (instance) instance.hide();
        });
    });

    reviewButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const candidateId = btn.getAttribute('data-id');
            const testId = btn.getAttribute('data-test-id');

            loader.style.display = 'block';
            content.style.display = 'none';
            answersContainer.innerHTML = '';
            modal.show();

            const url = `${window.APP.baseUrl}/company/dotest/candidate/answers/${candidateId}?test_id=${testId}`;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(data => {
                    loader.style.display = 'none';
                    content.style.display = 'block';
                    answersContainer.innerHTML = data.html || '<p class="text-muted">No answers available.</p>';

                    if (submitBtn) {
                        submitBtn.setAttribute('data-ids', candidateId);
                        submitBtn.setAttribute('data-test-ids', testId);
                    }
                })
                .catch(err => {
                    loader.style.display = 'none';
                    content.style.display = 'block';
                    answersContainer.innerHTML = '<p class="text-danger">Failed to load answers.</p>';
                    console.error('Review load error:', err);
                });
        });
    });
});



document.addEventListener('DOMContentLoaded', () => {
    const submitBtn = document.getElementById('submit-marks-btn');

    if (!submitBtn) return;

    submitBtn.addEventListener('click', () => {
        const candidateId = submitBtn.getAttribute('data-ids');
        const testId = submitBtn.getAttribute('data-test-ids');

        const marksInputs = document.querySelectorAll('input[name^="marks["]');
        const marksData = {};
        marksInputs.forEach(input => {
            const qidMatch = input.name.match(/\[(\d+)\]/);
            if (qidMatch) {
                const qid = qidMatch[1];
                marksData[qid] = input.value || 0;
            }
        });

        const formData = new FormData();
        formData.append('marks', JSON.stringify(marksData));
        formData.append('candidate_id', candidateId);
        formData.append('test_id', testId);
        formData.append('_token', window.APP.csrfToken);

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Submitting...';

        const submitUrl = window.APP.baseUrl + "/company/dotest/candidate/submit-marks";

        fetch(submitUrl, {
            method: "POST",
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(res => {
                if (!res.ok) throw new Error("Network response was not ok");
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Marks Submitted!',
                        text: data.message || 'Candidate marks have been saved successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
                    if (modal) modal.hide();

                    setTimeout(() => location.reload(), 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to submit marks.'
                    });
                }
            })
            .catch(err => {
                console.error("Submit Marks Error:", err);
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong! Please try again.'
                });
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa fa-check-circle"></i> Approve & Submit Marks';
            });
    });
});

/**
 * for admin
*/
document.addEventListener('DOMContentLoaded', () => {
    const reviewButtons = document.querySelectorAll('.review-btn');
    const modal = new bootstrap.Modal(document.getElementById('reviewModal-admin'));
    const loader = document.getElementById('loader');
    const content = document.getElementById('review-content-admin');
    const answersContainer = document.getElementById('answers-container');
    const submitBtn = document.getElementById('submit-marks-btn-admin');

    const modalEl = document.getElementById('reviewModal-admin');

    modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const instance = bootstrap.Modal.getInstance(modalEl);
            if (instance) instance.hide();
        });
    });

    reviewButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const candidateId = btn.getAttribute('data-id');
            const testId = btn.getAttribute('data-test-id');

            loader.style.display = 'block';
            content.style.display = 'none';
            answersContainer.innerHTML = '';
            modal.show();

            const url = `${window.APP.baseUrl}/company/dotest/candidate/answers/${candidateId}?test_id=${testId}`;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(data => {
                    loader.style.display = 'none';
                    content.style.display = 'block';
                    answersContainer.innerHTML = data.html || '<p class="text-muted">No answers available.</p>';

                    if (submitBtn) {
                        submitBtn.setAttribute('data-ids', candidateId);
                        submitBtn.setAttribute('data-test-ids', testId);
                    }
                })
                .catch(err => {
                    loader.style.display = 'none';
                    content.style.display = 'block';
                    answersContainer.innerHTML = '<p class="text-danger">Failed to load answers.</p>';
                    console.error('Review load error:', err);
                });
        });
    });
});
function filterCandidates() {
  const selectedStatus = $('#status-select').val();
  const invitedByMe = $('#invited-by-me').is(':checked');
  const searchQuery = $('.search-bar input').val().toLowerCase();
  const dateRange = $('#daterange').val();

  let startDate = null;
  let endDate = null;

  if (dateRange) {
    const [start, end] = dateRange.split(' - ');
    startDate = new Date(start);
    endDate = new Date(end);
  }

  $('.candidate-row').each(function () {
    const status = $(this).data('status');
    const invitedBy = $(this).data('invited-by');
    const name = $(this).data('name');
    const invitedDateStr = $(this).data('invited');
    const invitedDate = invitedDateStr ? new Date(invitedDateStr) : null;

    let visible = true;

    if (selectedStatus && status !== selectedStatus) visible = false;

    if (invitedByMe && invitedBy !== 'me') visible = false;

    if (searchQuery && !name.includes(searchQuery)) visible = false;

    if (startDate && endDate && invitedDate) {
      if (invitedDate < startDate || invitedDate > endDate) visible = false;
    }

    $(this).toggle(visible);
  });
}

$('#status-select, #invited-by-me').on('change', filterCandidates);
$('.search-bar input').on('keyup', filterCandidates);

$('.clear').on('click', function() {
  $('#status-select').val('').trigger('change');   
  $('#invited-by-me').prop('checked', false);      
  $('.search-bar input').val('');                  
  filterCandidates();                              
});



  jQuery(function($) {
    $('.toggle-section').on('click', function() {
      let $icon = $(this);
      let $card = $icon.closest('.card');

      // Select both adding-problems and question-card
      let $content = $card.find('.adding-problems, .question-card');

      if ($content.is(':visible')) {
        $content.slideUp(200);
        $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
      } else {
        $content.slideDown(200);
        $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
      }
    });
  });


document.addEventListener('DOMContentLoaded', function () {
  const container = document.getElementById('sectionsContainer');

  new Sortable(container, {
    animation: 150,
    handle: '.handle', 
    ghostClass: 'sortable-ghost',
    onEnd: function (evt) {
      console.log('Moved section from', evt.oldIndex, 'to', evt.newIndex);

      let order = [];
      document.querySelectorAll('#sectionsContainer .sections-wrapper').forEach((el, i) => {
        order.push({
          id: el.getAttribute('data-id'),
          position: i + 1
        });
      });
      console.log(order); 
    }
  });
});


$(document).ready(function () {

  $('.editSectionBtn').on('click', function (e) {
    console.log("sasasasasas");

    const sectionId = $(this).attr("data-id");

    $.ajax({
      url: "/company/dotest/section/"+sectionId,
      method: 'GET',
      success: function (response) {
    

        if (response.success) {
          
            $("#edit_section_name").val(response.data.name);
            $("#manage_test_section_id").val(response.data.id);
 
        } else {
          alert(response.message || 'Something went wrong!');
        }
      },
      error: function (xhr) {
    
      }
    });
  });

});

$(function () {
  $('#daterange').daterangepicker({
    autoUpdateInput: false,
    locale: { format: 'YYYY-MM-DD' }
  });

  $('#daterange').on('apply.daterangepicker', function (ev, picker) {
    $(this).val(
      picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD')
    );
    filterCandidates();
  });

  $('#daterange').on('cancel.daterangepicker', function (ev, picker) {
    $(this).val('');
    filterCandidates();
  });

  $('#status-select').on('change', filterCandidates);
  $('#invited-by-me').on('change', filterCandidates);
  $('.search-bar input').on('keyup', filterCandidates);

  $('.clear').on('click', function () {
    $('#status-select').val('').trigger('change');
    $('#invited-by-me').prop('checked', false);
    $('#daterange').val('');
    $('.search-bar input').val('');
    filterCandidates();
  });
});

$(document).ready(function () {
    $('#select-all').on('change', function () {
        $('.candidate-checkbox').prop('checked', $(this).prop('checked'));
    });

    $(document).on('change', '.candidate-checkbox', function () {
        if (!$(this).prop('checked')) {
            $('#select-all').prop('checked', false);
        }
    });

    function getSelectedCandidates() {
        let selected = [];
        $('.candidate-checkbox:checked').each(function () {
            selected.push($(this).val());
        });
        return selected;
    }

    function showLoader() {
        $('#ajax-loader').css('display', 'flex');
    }

    function hideLoader() {
        $('#ajax-loader').css('display', 'none');
    }

    $(document).on('click', '#send-reminders', function () {
        const ids = getSelectedCandidates(); 

        if (ids.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Candidates Selected',
                text: 'Please select at least one candidate to send reminders.'
            });
            return;
        }

        showLoader();

        const reminderUrl = window.APP.baseUrl + "/company/send-reminders";

        $.ajax({
            url: reminderUrl,
            method: "POST",
            data: {
                ids: ids,
                _token: window.APP.csrfToken
            },
            success: function (response) {
                hideLoader();
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message || 'Reminders sent successfully.',
                    confirmButtonText: 'OK'
                });
            },
            error: function (xhr) {
                hideLoader();

                let errorMessage = 'Error while sending reminders.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage,
                    confirmButtonText: 'OK'
                });
            }
        });
    });



// ✉️ Re-send Invitations
$(document).on('click', '#resend-invitation', function () {
    const ids = getSelectedCandidates();

    if (ids.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Candidates Selected',
            text: 'Please select at least one candidate to resend invitations.'
        });
        return;
    }

    showLoader();

    const resendUrl = window.APP.baseUrl + "/company/resend-invitation";

    $.ajax({
        url: resendUrl,
        method: "POST",
        data: {
            ids: ids,
            _token: window.APP.csrfToken
        },
        success: function (response) {
            hideLoader();
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message || 'Invitations re-sent successfully!',
                confirmButtonText: 'OK'
            });
        },
        error: function (xhr) {
            hideLoader();
            let errorMessage = 'Error while re-sending invitations.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage
            });
        }
    });
});


// 🗑️ Delete Invitations
$(document).on('click', '#delete-invitations', function () {
    const ids = getSelectedCandidates();

    if (ids.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Candidates Selected',
            text: 'Please select at least one candidate to delete.'
        });
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: 'You are about to delete selected invitations. This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete them!'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoader();

            const deleteUrl = window.APP.baseUrl + "/company/delete-invitations";

            $.ajax({
                url: deleteUrl,
                method: "POST",
                data: {
                    ids: ids,
                    _token: window.APP.csrfToken
                },
                success: function (response) {
                    hideLoader();
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message || 'Invitations deleted successfully.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    hideLoader();
                    let errorMessage = 'Error while deleting invitations.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage
                    });
                }
            });
        }
    });
});


 $('#test-duration').on('click', function () {
        $('#extendDurationModal').modal('show');
    });

    $(document).on('submit', '#extendDurationForm', function (e) {
    e.preventDefault();

    const extraMinutes = $('#extraMinutes').val();
    const testId = $('#test_id').val();

    if (!extraMinutes || extraMinutes <= 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Input',
            text: 'Please enter valid minutes greater than 0.'
        });
        return;
    }

    const extendUrl = window.APP.baseUrl + "/company/extend-duration";

    $.ajax({
        url: extendUrl,
        type: "POST",
        data: {
            _token: window.APP.csrfToken,
            extra_minutes: extraMinutes,
            test_id: testId
        },
        beforeSend: function () {
            $('#extendDurationForm button')
                .prop('disabled', true)
                .html('<i class="fa fa-spinner fa-spin"></i> Updating...');
        },
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message || 'Test duration extended successfully!',
                timer: 2000,
                showConfirmButton: false
            });

            const modal = bootstrap.Modal.getInstance(document.getElementById('extendDurationModal'));
            if (modal) modal.hide();

            setTimeout(() => location.reload(), 2000);
        },
        error: function (xhr) {
            let errorMessage = 'Something went wrong.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage
            });
        },
        complete: function () {
            $('#extendDurationForm button')
                .prop('disabled', false)
                .html('<i class="fa fa-clock"></i> Update Duration');
        }
    });
});

});
