/**
 * Blog Detail Page JS
 * - Load comments and replies
 * - Load more comments
 * - Handle AJAX loading states
 */
document.addEventListener("DOMContentLoaded", () => {
    // ==============================
    // 📥 Fetch comments when user is authenticated
    // ==============================
    if (window.blogDetailConfig.isAuthenticated && window.blogDetailConfig.commentsCount > 0) {
        getComments();
    }

    // ==============================
    // 💬 Load replies for a comment
    // ==============================
    $(document).on("click", ".load_replies", function () {
        const commentId = $(this).data("comment_id");
        const selector = $(this).closest(".reply_for_" + commentId);

        selector.find(".load_replies").addClass("d-none");
        selector.find(".loading_button").removeClass("d-none");

        $.ajax({
            url: window.blogDetailConfig.repliesUrl,
            data: { comment_id: commentId },
            success: function (response) {
                selector.find(".loading_button").addClass("d-none");
                if (response.success) {
                    selector.html(response.html);
                } else {
                    selector.find(".load_replies").removeClass("d-none");
                    toastr.error(response.error);
                }
            },
            error: function () {
                selector.find(".loading_button").addClass("d-none");
                selector.find(".load_replies").removeClass("d-none");
                toastr.error("Failed to load replies");
            }
        });
    });

    // ==============================
    // 📝 Load More Comments
    // ==============================
    $(document).on("click", ".load_more", function () {
        const $btn = $(this);
        const page = parseInt($btn.data("page")) + 1;
        const url = $btn.data("url");
        const selector = $btn.closest(".comment_list");

        $btn.addClass("d-none");
        selector.find(".comment_load_more").removeClass("d-none");

        $.ajax({
            url: url,
            type: "GET",
            data: { page },
            success: function (data) {
                if (data.success) {
                    $btn.remove();
                    selector.find(".comment_load_more").remove();
                    selector.append(data.html);
                } else {
                    selector.find(".comment_load_more").addClass("d-none");
                    $btn.removeClass("d-none");
                    toastr.error(data.error);
                }
            },
            error: function () {
                selector.find(".comment_load_more").addClass("d-none");
                $btn.removeClass("d-none");
                toastr.error("Failed to load more comments");
            }
        });
    });

    // ==============================
    // 📥 Fetch All Comments Function
    // ==============================
    function getComments() {
        $.ajax({
            url: window.blogDetailConfig.commentsUrl,
            success: function (response) {
                if (response.success) {
                    $(".comment_list").append(response.html);
                } else {
                    toastr.error(response.error);
                }
            },
            error: function () {
                toastr.error("Failed to load comments");
            }
        });
    }
});
