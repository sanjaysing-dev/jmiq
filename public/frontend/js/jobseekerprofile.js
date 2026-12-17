
 /**
 * Jobseeker Dashboard JS
 * Handles Resume Preview Modal & Sliders
 */
document.addEventListener("DOMContentLoaded", () => {
    // === Resume Slider Scroll ===
    window.scrollSlider = function (dir) {
        const slider = document.getElementById("resumeSlider");
        if (slider) slider.scrollBy({ left: dir * 220, behavior: "smooth" });
    };

    // === Skill Slider Scroll ===
    window.scrollSkill = function (direction) {
        const slider = document.getElementById("skillSlider");
        if (!slider) return;
        const card = slider.querySelector(".resume-card");
        if (!card) return;
        const cardWidth = card.offsetWidth + 16;
        slider.scrollBy({ left: direction * cardWidth, behavior: "smooth" });
    };

    // === Resume Modal Preview ===
    const iframeModal = document.getElementById("_resume_preview");
    const loader = document.querySelector(".loader");
    const subsription = window.jobseekerData.subscrption ?? false;

    if (iframeModal) {
        iframeModal.addEventListener("show.bs.modal", (event) => {
            loader.style.display = "block";

            const button = event.relatedTarget;
            const type = button.getAttribute("data-type");
            const url = button.getAttribute("data-url");

            const iframe = document.getElementById("iframeContent");
            iframe.style.display = "none";
            iframe.src = "about:blank";

            // Update "Use this template" button if subscribed
            if (subsription) {
                const usethis = document.getElementById("_usethis1");
                if (usethis) {
                    const usethis_url = window.jobseekerData.usethisBaseUrl + "/" + type;
                    usethis.setAttribute("href", usethis_url);
                }
            }

            setTimeout(() => {
                iframe.src = url;
            }, 100);

            iframe.onload = () => {
                loader.style.display = "none";
                iframe.style.display = "block";
            };

            setTimeout(() => {
                if (
                    iframe.contentDocument &&
                    iframe.contentDocument.body.innerHTML.trim() === ""
                ) {
                    console.warn("Iframe blank, retrying load...");
                    iframe.src = url;
                }
            }, 2000);
        });

        iframeModal.addEventListener("hidden.bs.modal", () => {
            const iframe = document.getElementById("iframeContent");
            iframe.src = "";
        });
    }

    // === Edit Resume (if used somewhere) ===
    const editBtn = document.getElementById("_editResume");
    if (editBtn) {
        editBtn.addEventListener("click", (e) => {
            const url = editBtn.getAttribute("data-url");
            const iframe = document.getElementById("iframeContent");
            iframe.style.display = "none";
            loader.style.display = "block";
            iframe.src = url;
            iframe.onload = () => {
                loader.style.display = "none";
                iframe.style.display = "block";
            };
        });
    }

    // === Listen for postMessage to close modal ===
    window.addEventListener("message", (event) => {
        if (event.data.action === "closeModal") {
            const modal = bootstrap.Modal.getInstance(iframeModal);
            modal?.hide();
        }
    });
});


  /* --- keep your slider function --- */
  function scrollSlider(direction) {
    let slider = document.getElementById('resumeSlider');
    if (!slider) return;
    let card = slider.querySelector('.resume-card');
    if (card) {
      let scrollAmount = card.offsetWidth + 20; // card width + gap
      slider.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
    }
  }

  /* --- DOM ready handlers for modal iframe --- */
  document.addEventListener('DOMContentLoaded', function () {
    try {
      const iframeModal = document.getElementById('_resume_preview');
      const loader = document.querySelector('.loader');

      if (!iframeModal) return; // nothing to do if modal missing

      iframeModal.addEventListener('show.bs.modal', function (event) {
        try {
          if (loader) loader.style.display = 'block';
          const button = event.relatedTarget;
          const url = button ? button.getAttribute('data-url') : null;
          const iframe = document.getElementById('iframeContent');

          if (iframe && url) {
            iframe.style.display = 'none';
            iframe.src = url;
            iframe.onload = function () {
              if (loader) loader.style.display = 'none';
              iframe.style.display = 'block';
            };
          } else {
            if (loader) loader.style.display = 'none';
          }
        } catch (innerErr) {
          console.error('Error in show.bs.modal handler:', innerErr);
          if (loader) loader.style.display = 'none';
        }
      });

      iframeModal.addEventListener('hidden.bs.modal', function () {
        try {
          const iframe = document.getElementById('iframeContent');
          if (iframe) iframe.src = '';
        } catch (err) {
          console.error('Error in hidden.bs.modal handler:', err);
        }
      });

    } catch (err) {
      console.error('DOMContentLoaded block error:', err);
    }
  });

  /* --- safe message handler: prefer bootstrap.Modal, fallback to jQuery plugin, final safe fallback --- */
  window.addEventListener('message', function (event) {
    try {
      if (!event || !event.data || event.data.action !== 'closeModal') return;

      const modalEl = document.getElementById('_resume_preview');
      if (!modalEl) return;

      // 1) Preferred: Bootstrap 5 native API
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        try {
          let modalInstance = bootstrap.Modal.getInstance(modalEl);
          if (!modalInstance) modalInstance = new bootstrap.Modal(modalEl);
          modalInstance.hide();
          return;
        } catch (bsErr) {
          console.warn('bootstrap.Modal hide failed, falling back:', bsErr);
        }
      }

      // 2) Fallback: jQuery plugin (only if loaded and provides modal plugin)
      if (typeof $ === 'function') {
        try {
          const $modal = $('#_resume_preview');
          if ($modal && typeof $modal.modal === 'function') {
            $modal.modal('hide');
            return;
          }
        } catch (jqErr) {
          console.warn('jQuery modal hide fallback failed:', jqErr);
        }
      }

      // 3) Final safe fallback: manually remove show/backdrop & reset body (best-effort).
      try {
        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        document.body.classList.remove('modal-open');

        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) backdrop.remove();
      } catch (finalErr) {
        console.error('Final fallback to hide modal failed:', finalErr);
      }

    } catch (err) {
      console.error('Error in window.message handler:', err);
    }
    
  });
document.addEventListener("click", function (e) {
    // Check if user clicked on title
    if (e.target.classList.contains("_title")) {

        // Get the parent LI
        let li = e.target.closest("li");

        // Find description inside same LI
        let desc = li.querySelector("._description");

        // Toggle
        if (desc.style.display === "none" || desc.style.display === "") {
            desc.style.display = "block";
        } else {
            desc.style.display = "none";
        }
    }
});