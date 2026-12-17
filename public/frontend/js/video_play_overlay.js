document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('courseVideo');
    const overlay = document.getElementById('videoOverlay');

    if (video && video.dataset.src) {
        const source = video.querySelector('source');
        if (source && !source.src) {
            source.src = video.dataset.src;
            video.load();
        }
    }

    const playVideo = () => {
        if (overlay) overlay.style.display = 'none';
        video.play().catch(e => console.warn('Playback prevented:', e));
    };

    if (overlay) {
        overlay.addEventListener('click', playVideo);
        video.addEventListener('play', () => overlay.style.display = 'none');
        video.addEventListener('ended', () => overlay.style.display = '');
    }
});
