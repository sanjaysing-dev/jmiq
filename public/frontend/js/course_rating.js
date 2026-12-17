$(document).ready(function () {
    initiateRating();
    let player = new Plyr('.yt_player');

    $(".rating_comment").starRating({
        totalStars: 5,
        starShape: 'rounded',
        activeColor: 'salmon',
        starSize: 20,
        emptyColor: 'lightgray',
        hoverColor: '#fdcc0d',
        initialRating: 1,
        strokeWidth: 0,
        useGradient: false,
        disableAfterRate: false,
        minRating: 1,
        useFullStars: true,
        onHover: (i) => $('.live-rating').text(i),
        onLeave: (i, r) => $('.live-rating').text(r),
        callback: (rating) => $('.give_rating').val(rating)
    });

    $(document).on('click', '.less-more-btn', function () {
        let that = this;
        let page = parseInt($(this).data('page')) + 1;
        let url = $(this).data('url');
        let selector = $(this).closest('.less-more');
        $(that).addClass('d-none');
        $(selector).find('.loading_button').removeClass('d-none');

        $.ajax({
            url,
            type: "GET",
            data: { page, id: window.courseConfig.id, type: 'course' },
            success: function (data) {
                if (data.success) $('.comments-list').append(data.html);
                else toastr.error(data.error);
                $(that).data('page', page);
                initiateRating();
                selector.find('.loading_button').addClass('d-none');
                if (data.next_page_url) $(that).removeClass('d-none');
            }
        });
    });

    $(document).on("click", ".copy_text", function () {
        let text = $(this).data("text");
        let success_txt = $(".text_copied").val();
        let error_txt = $(".text_copied_fail").val();
        navigator.clipboard.writeText(text)
            .then(() => toastr.success(success_txt))
            .catch(err => toastr.error(error_txt + ": ", err));
    });

    $(document).on('click', '.player-src', function () {
        let provider = $(this).data("source");
        let video = $(this).data("video");
        let type = $(this).data("type");
        let poster = $(this).data("poster");

        if (provider == 'upload' || provider == 'mp4') {
            player.source = {
                type,
                title: 'Example title',
                sources: [{ src: video, type: 'video/mp4', size: 720 }],
                poster
            };
        } else {
            player.source = {
                type,
                poster,
                sources: [{ src: video, provider }]
            };
        }
        player.on('ready', () => player.play());
    });
});

function initiateRating() {
    $(".review_list").starRating({
        starShape: 'rounded',
        starSize: 20,
        readOnly: true,
        activeColor: '#fdcc0d',
        useGradient: false
    });
}
