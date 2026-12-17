/**
 * Blog Page JS
 * - Load more blogs
 * - Load more featured blogs
 * - Filter blog categories
 */
document.addEventListener("DOMContentLoaded", () => {

    // ==============================
    // 📜 Load More Blogs
    // ==============================
    $(document).on("click", ".load_more", function () {
        blogLoadMore();
    });

    function blogLoadMore() {
        const $btn = $(".load_more");
        let page = parseInt($btn.data("page")) + 1;
        const btnContainer = $(".blog-pagination");

        btnContainer.find(".loading_button").removeClass("d-none");
        $btn.addClass("d-none");

        $.ajax({
            url: window.blogConfig.blogUrl,
            type: "GET",
            data: { page },
            success: function (data) {
                $(".blog_section_wrap").append(data.blogs);
                $btn.data("page", page);
                initAOS();
                activeNiceSelect();
                if (data.next_page) {
                    btnContainer.find(".loading_button").addClass("d-none");
                    $btn.removeClass("d-none");
                } else {
                    btnContainer.find(".loading_button").addClass("d-none");
                    $btn.addClass("d-none");
                }
            },
        });
    }

    // ==============================
    // ⭐ Load More Featured Blogs
    // ==============================
    $(document).on("click", ".load_more_feature", function () {
        featureBlogLoadMore();
    });

    function featureBlogLoadMore() {
        const $btn = $(".load_more_feature");
        let page = parseInt($btn.data("page")) + 1;
        const btnContainer = $(".blog-pagination");

        btnContainer.find(".loading_button").removeClass("d-none");
        $btn.addClass("d-none");

        $.ajax({
            url: window.blogConfig.featureUrl,
            type: "GET",
            data: { page },
            success: function (data) {
                $(".featured_blog_section").append(data.blogs);
                $btn.data("page", page);
                initAOS();
                activeNiceSelect();
                if (data.next_page) {
                    btnContainer.find(".loading_button").addClass("d-none");
                    $btn.removeClass("d-none");
                } else {
                    btnContainer.find(".loading_button").addClass("d-none");
                    $btn.addClass("d-none");
                }
            },
        });
    }

    // ==============================
    // 🧮 Category Filter
    // ==============================
    $(document).on("change", ".filtering_btn", function (e) {
        e.preventDefault();
        const form = document.getElementById("sorting_form");
        const formData = new FormData(form);

        $.ajax({
            url: window.blogConfig.filterUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    $(".checkbox_filtering").html(response.html);
                }
            },
            error: function (err) {
                console.error("Filter Error:", err);
            },
        });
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

