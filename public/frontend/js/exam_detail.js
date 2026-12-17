/**
 * Exam Detail Page JS
 * - Smooth scroll navigation to sections
 * - Highlight active tab while scrolling
 */

document.addEventListener("DOMContentLoaded", () => {
    const navLinks = document.querySelectorAll(".nav-link");
    const sections = Array.from(navLinks).map(link => {
        const target = document.querySelector(link.getAttribute("href"));
        return { link, target };
    });

    // =============================
    // 🧭 Smooth Scroll on Click
    // =============================
    navLinks.forEach(link => {
        link.addEventListener("click", e => {
            e.preventDefault();

            navLinks.forEach(nav => nav.classList.remove("active"));
            link.classList.add("active");

            const target = document.querySelector(link.getAttribute("href"));
            if (target) {
                const offset = 250; // adjust if needed
                const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - offset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
            }
        });
    });

    // =============================
    // 🧭 Auto Highlight Active Tab While Scrolling
    // =============================
    window.addEventListener("scroll", () => {
        let scrollPos = window.scrollY + 260; // offset matches smooth scroll offset
        sections.forEach(({ link, target }) => {
            if (!target) return;
            if (
                target.offsetTop <= scrollPos &&
                target.offsetTop + target.offsetHeight > scrollPos
            ) {
                navLinks.forEach(nav => nav.classList.remove("active"));
                link.classList.add("active");
            }
        });
    });
});
