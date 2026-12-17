/**
 * Test Section Timer + Navigation
 * Works with window.testSectionData set from Blade
 */

document.addEventListener('DOMContentLoaded', () => {
    let isSubmitted = false;

    const sectionEndTimestamp = window.testSectionData.sectionEndTimestamp;
    const serverNow = window.testSectionData.serverNow;
    const testId = window.testSectionData.testId;
    const sectionId = window.testSectionData.sectionId;

    // Server-client offset
    let clientNow = Date.now();
    let offset = serverNow - clientNow;

    function getAccurateNow() {
        return Date.now() + offset;
    }

    async function syncServerTime() {
        try {
            const res = await fetch(window.testSectionData.syncUrl);
            const d = await res.json();
            if (d.server_time) {
                const srv = parseInt(d.server_time) * 1000;
                clientNow = Date.now();
                offset = srv - clientNow;
            }
        } catch (e) {
            // ignore if failed
        }
    }

    // Periodic sync every 30 seconds
    setInterval(syncServerTime, 30000);

    function autoSubmit() {
        if (!isSubmitted) {
            isSubmitted = true;
            document.getElementById('auto_submit_flag').value = '1';
            try {
                document.getElementById('sectionForm').requestSubmit();
            } catch (e) {
                // fallback reload
                window.location.reload();
            }
        }
    }

    // ========== TIMER ==========
    const timerEl = document.getElementById('timer');
    const tick = () => {
        const now = getAccurateNow();
        const remaining = sectionEndTimestamp - now;

        if (remaining <= 0 && !isSubmitted) {
            autoSubmit();
            return;
        }

        const m = Math.floor(remaining / 60000);
        const s = Math.floor((remaining / 1000) % 60);
        timerEl.innerText = `${m}m ${s < 10 ? '0' : ''}${s}s`;
    };
    tick();
    setInterval(tick, 1000);

    // ========== NAVIGATION ==========
    const questions = document.querySelectorAll('.question-block');
    const totalQuestions = questions.length;
    let currentIndex = 0;

    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    function showQuestion(index) {
        questions.forEach((q, i) => q.style.display = (i === index) ? 'block' : 'none');
        prevBtn.style.display = (index === 0) ? 'none' : 'inline-block';
        nextBtn.style.display = (index === totalQuestions - 1) ? 'none' : 'inline-block';
        submitBtn.classList.toggle('d-none', index !== totalQuestions - 1);

        try {
            localStorage.setItem(`lastQuestionIndex_${testId}_${sectionId}`, index);
        } catch (e) {}
    }

    prevBtn.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
            showQuestion(currentIndex);
        }
    });

    nextBtn.addEventListener('click', () => {
        if (currentIndex < totalQuestions - 1) {
            currentIndex++;
            showQuestion(currentIndex);
        }
    });

    const savedIndex = localStorage.getItem(`lastQuestionIndex_${testId}_${sectionId}`);
    currentIndex = savedIndex ? parseInt(savedIndex) : 0;
    showQuestion(currentIndex);
});
