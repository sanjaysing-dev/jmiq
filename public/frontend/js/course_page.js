/**
 * Course Page Filters, Load More, and Wishlist
 * Handles filter UI + AJAX pagination + wishlist toggle
 */
document.addEventListener("DOMContentLoaded", () => {
    let styleType = window.courseConfig.styleType;
    let page = 0;

    // 🧭 Style switch
    $(document).on("click", ".style_type", function () {
        styleType = $(this).data("style");
        $(".style_type").removeClass("active");
        $(this).addClass("active");
        changeUrl("style", styleType);
        page = 1;
        courseFilter();
    });

    // 🧭 Sorting
    $(document).on("change", ".course-sort", function () {
        changeUrl("sorting", $(this).val());
        page = 1;
        courseFilter();
    });

    // 🧭 Keyword Search
    $(document).on("keyup", ".keyword", function () {
        changeUrl("q", $(this).val());
        page = 1;
        courseFilter();
    });

    $(document).on("click", ".search-btn", function () {
        page = 1;
        courseFilter();
    });

    // 🧭 Show more subject / category
    $(document).on("click", ".show-more, .subject-more", function () {
        const that = this;
        const nextPage = parseInt($(this).data("page")) + 1;
        const url = $(this).data("url");
        const selector = $(this).closest("ul");
        $(that).find("a").addClass("d-none");
        $(selector).find(".loading_button").removeClass("d-none");

        $.ajax({
            url: url,
            type: "GET",
            data: { page: nextPage },
            success: function (data) {
                if (data.success) {
                    $(that).remove();
                    selector.append(data.html);
                } else {
                    $(that).find("a").removeClass("d-none");
                    selector.find(".loading_button").addClass("d-none");
                    toastr.error(data.error);
                }
            },
        });
    });

    // 🧭 Category filter
    $(document).on("change", ".category_checkbox", function () {
        const ids = [];
        $(".category_checkbox:checked").each(function () {
            ids.push($(this).val());
        });
        changeUrl("category_ids", ids);
        page = 1;
        courseFilter();
    });

    // 🧭 Subject filter
    $(document).on("change", ".subject_checkbox", function () {
        const ids = [];
        $(".subject_checkbox:checked").each(function () {
            ids.push($(this).val());
        });
        changeUrl("subject_ids", ids);
        page = 1;
        courseFilter();
    });

    // 🧭 Price filter
    $(document).on("change", ".price_checkbox", function () {
        const ids = [];
        $(".price_checkbox:checked").each(function () {
            ids.push($(this).val());
        });
        changeUrl("price", ids);
        page = 1;
        courseFilter();
    });

    // 🧭 Level filter
    $(document).on("change", ".level_checkbox", function () {
        const ids = [];
        $(".level_checkbox:checked").each(function () {
            ids.push($(this).val());
        });
        changeUrl("level_ids", ids);
        page = 1;
        courseFilter();
    });

    // 🧭 Rating filter
    $(document).on("change", ".rating_checkbox", function () {
        const ids = [];
        $(".rating_checkbox:checked").each(function () {
            ids.push($(this).val());
        });
        changeUrl("rating", ids);
        page = 1;
        courseFilter();
    });

    // 🧭 Load More Button
    $(document).on("click", ".load_more", function () {
        courseFilter("load_more");
    });

    /**
     * 🧭 Main filter function
     */
    function courseFilter(loadMore) {
        const params = new URLSearchParams(window.location.search);
        let currentPage = page;

        if (loadMore === "load_more") {
            currentPage = parseInt($(".load_more").data("page")) + 1;
        }

        const btnSelector = $(".course-pagination");
        btnSelector.find(".loading_button").removeClass("d-none");
        $(".load_more").addClass("d-none");

        $.ajax({
            url: window.courseConfig.filterUrl,
            type: "GET",
            data: {
                style: params.get("style"),
                sorting: params.get("sorting"),
                q: params.get("q"),
                category_ids: params.get("category_ids"),
                price: params.get("price"),
                level_ids: params.get("level_ids"),
                subject_ids: params.get("subject_ids"),
                rating: params.get("rating"),
                page: currentPage,
            },
            success: function (data) {
                const selector = $(".course_section_wrap");
                if (loadMore === "load_more") {
                    selector.append(data.courses);
                } else {
                    selector.html(data.courses);
                }

                $(".header").html(data.header);
                $(".load_more").data("page", currentPage);

                initAOS();
                activeNiceSelect();

                if (data.next_page) {
                    btnSelector.find(".loading_button").addClass("d-none");
                    $(".load_more").removeClass("d-none");
                } else {
                    btnSelector.find(".loading_button").addClass("d-none");
                    $(".load_more").addClass("d-none");
                }

                if (styleType === "grid") {
                    $(".course-items-v3").removeClass("list-view").addClass("grid-view");
                } else {
                    $(".course-items-v3").removeClass("grid-view").addClass("list-view");
                }
            },
        });
    }

    /**
     * 🧭 Change URL Helper
     */
    function changeUrl(type, val) {
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);
        params.set(type, val);
        const newUrl = `${url.origin}${url.pathname}?${params.toString()}`;
        window.history.pushState({ path: newUrl }, "", newUrl);
    }

    /**
     * 🧭 Wishlist toggle
     */
    $(document).on("click", ".wishlist-icon", function () {
        const $this = $(this);
        const courseId = $this.attr("data-id");
        const requestUrl = window.courseConfig.wishlistUrl;

        $.ajax({
            url: requestUrl,
            type: "POST",
            data: {
                id: courseId,
                type: "course",
                _token: window.courseConfig.csrf,
            },
            success: function (response) {
                console.log("Server response:", response);
                if (response.status === 1) {
                    $this.addClass("active");
                } else if (response.status === 0) {
                    $this.removeClass("active");
                }
            },
            error: function (xhr) {
                console.error("AJAX error:", xhr.responseText);
            },
        });
    });
});
