document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(btn => {
        const target = document.querySelector(btn.getAttribute('data-bs-target'));
        const arrow = btn.querySelector('.arrow');
        if (target && arrow) arrow.textContent = target.classList.contains('show') ? '▲' : '▼';
    });

    document.querySelectorAll('.accordion-collapse').forEach(collapseEl => {
        collapseEl.addEventListener('show.bs.collapse', () => {
            const btn = document.querySelector(`[data-bs-target="#${collapseEl.id}"]`);
            const arrow = btn?.querySelector('.arrow');
            if (arrow) arrow.textContent = '▲';
            btn?.classList.remove('collapsed');
        });
        collapseEl.addEventListener('hide.bs.collapse', () => {
            const btn = document.querySelector(`[data-bs-target="#${collapseEl.id}"]`);
            const arrow = btn?.querySelector('.arrow');
            if (arrow) arrow.textContent = '▼';
            btn?.classList.add('collapsed');
        });
    });
});
