 $(document).ready(function () {
         $('select').niceSelect();
        $('#courseFilter').on('change', function () {
            console.log('filter applied');
            const selectedCourseId = $(this).val();

            let visibleCount = 0;

            $('.lecture-card').each(function () {
                const lectureCourseId = $(this).data('course-id').toString();

                const shouldShow = !selectedCourseId || lectureCourseId === selectedCourseId;
                $(this).toggle(shouldShow);

                if (shouldShow) visibleCount++;
            });

            $('#noLecturesMsg').toggle(visibleCount === 0);
        });
    });
    

   
    /**
 * Wishlist Add / Remove
 * Handles wishlist toggle using AJAX
 */
document.addEventListener("DOMContentLoaded", () => {
    $(document).on("click", ".wishlist-icon", function () {
        const $this = $(this);
        const courseId = $this.attr("data-id");
        const requestUrl = window.wishlistConfig.url;

        $.ajax({
            url: requestUrl,
            type: "POST",
            data: {
                id: courseId,
                type: "course",
                _token: window.wishlistConfig.csrf
            },
            success: function (response) {
                if (response.status === 1) {
                    $this.addClass("active");
                } else if (response.status === 0) {
                    $this.removeClass("active");
                }
            },
            error: function (xhr) {
                console.error("❌ AJAX error:", xhr.responseText);
            }
        });
    });
});


/**
 * Job Listing Page JS
 * - Initialize Select2 on Industry filter
 * - Set selected option from server
 * - Auto hide flash messages
 */

$(document).ready(function () {
    // ============================
    // 🏢 Initialize Select2 for Industry
    // ============================
    const industrySelectContainer = $('#industry-select');
    const $industrySelect = $('<select name="industry" class="job-filter-select-custom"></select>').appendTo(industrySelectContainer);

    $industrySelect.select2({
        placeholder: 'Select Industry',
        allowClear: true,
        width: '100%',
        minimumResultsForSearch: Infinity,
        ajax: {
            url: window.jobListConfig.industryApiUrl,
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function (industry) {
                        return { id: industry.id, text: industry.name };
                    })
                };
            },
            cache: true
        }
    });

    // ============================
    // 🔁 Pre-select saved industry
    // ============================
    const selectedIndustryId = window.jobListConfig.selectedIndustry;
    if (selectedIndustryId) {
        $.ajax({
            url: window.jobListConfig.industryApiUrl,
            dataType: 'json',
            success: function (data) {
                const selected = data.find(ind => ind.id == selectedIndustryId);
                if (selected) {
                    const newOption = new Option(selected.name, selected.id, true, true);
                    $industrySelect.append(newOption).trigger('change.select2');
                }
            }
        });
    }

    // ============================
    // ⏳ Auto fade flash message
    // ============================
    setTimeout(function () {
        const flash = document.getElementById('flash-message');
        if (flash) {
            flash.style.transition = 'opacity 1s ease-out';
            flash.style.opacity = '0';
            setTimeout(() => flash.style.display = 'none', 1000);
        }
    }, 3000);
});
