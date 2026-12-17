function scrollSlider(direction) {
    let slider = document.getElementById('resumeSlider');
    let card = slider.querySelector('.resume-card');
    if (card) {
        let scrollAmount = card.offsetWidth + 20;
        slider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const iframeModal = document.getElementById('_resume_preview');
    const loader = document.querySelector('.loader');

    iframeModal.addEventListener('show.bs.modal', function (event) {
        loader.style.display = 'block';
        const button = event.relatedTarget;
        const url = button.getAttribute('data-url');
        const iframe = document.getElementById('iframeContent');
        iframe.style.display = 'none';
        iframe.src = url;
        iframe.onload = function () {
            loader.style.display = 'none';
            iframe.style.display = 'block';
        };
    });

    iframeModal.addEventListener('hidden.bs.modal', function () {
        const iframe = document.getElementById('iframeContent');
        iframe.src = '';
    });

    window.addEventListener('message', function (event) {
        if (event.data.action === 'closeModal') {
            $('#_resume_preview').modal('hide');
        }
    });
});
