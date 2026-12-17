/**
 * Load Subjects by Classroom ID
 * - Listens for classroom dropdown changes
 * - Fetches subjects via GET
 * - Renders subject fields dynamically
 */

$(document).ready(function () {
    const classroomSelect = $('#classroom_id');
    const container = $('#subjects-container');

    if (classroomSelect.length === 0 || container.length === 0) return;

    classroomSelect.on('change', function () {
        const classroomId = $(this).val();
        container.empty();

        if (!classroomId) return;

        $.get(`${window.subjectLoadConfig.endpoint}/${classroomId}`, function (subjects) {
            if (!Array.isArray(subjects) || subjects.length === 0) {
                container.html('<p class="text-muted">No subjects found for this class.</p>');
                return;
            }

            let html = '';
            subjects.forEach((subject, index) => {
                html += `
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">${subject.name}</label>
                        <input type="hidden" name="marks[${index}][subject_id]" value="${subject.id}">
                        <input type="number" 
                               name="marks[${index}][mark]" 
                               class="form-control rounded-3 shadow-sm" 
                               placeholder="Enter marks for ${subject.name}" 
                               min="0" max="100" required>
                    </div>
                `;
            });

            container.html(html);
        }).fail(function () {
            container.html('<p class="text-danger">Failed to load subjects.</p>');
        });
    });
});
