/**
 * socket_invitation.js
 * ------------------------------------------
 * Handles real-time invitations through Socket.IO
 * Shows modal with Accept / Decline buttons
 */

document.addEventListener("DOMContentLoaded", function () {
    // Only run if socket and user ID are defined globally
    if (typeof io === "undefined" || !window.socketUserId) return;

    const socketUrl = window.location.hostname + ":3001";
    const socket = io(socketUrl, { transports: ["websocket"] });
    const userId = window.socketUserId;

    socket.emit("joinUserRoom", userId);

    socket.on("new-invitation", ({ type, invitations }) => {
        // avoid duplicate modal
        if (!invitations.length || document.getElementById(`${type}-invitationModal`)) return;

        let modalHtml = `
        <div class="modal fade show allrequest" id="${type}-invitationModal" tabindex="-1"
            style="display:block; background-color:rgba(0,0,0,0.4);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Pending ${type === 'career' ? 'Career 360 Language Training' : 'Achieve 360 Language Training'} Invitations</h5>
                    </div>
                    <div class="modal-body">`;

        invitations.forEach(invite => {
            modalHtml += `
                <div class="border rounded p-3 mb-3">
                    <p><strong>Lecture:</strong> ${invite.lecture_title}</p>
                    <p><strong>Group ID:</strong> ${invite.group_id}</p>
                    <form class="invite-form d-flex gap-2" data-type="${type}" data-id="${invite.id}">
                        <button type="submit" class="btn btn-sm btn-success" data-action="accept">Accept</button>
                        <button type="submit" class="btn btn-sm btn-secondary" data-action="reject">Decline</button>
                    </form>
                </div>`;
        });

        modalHtml += `</div></div></div></div>`;
        document.body.insertAdjacentHTML('beforeend', modalHtml);

        // Handle Accept / Reject
        document.querySelectorAll('.invite-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const action = e.submitter.dataset.action;
                const inviteId = this.dataset.id;
                const type = this.dataset.type;

                const formData = new FormData();
                formData.append('action', action);
                formData.append('invite_id', inviteId);

                const route = type === 'career'
                    ? window.invitationRoutes.career
                    : window.invitationRoutes.training;

                fetch(route, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': window.csrfToken },
                    body: formData
                })
                    .then(res => res.json())
                    .then(res => {
                        alert(res.success ? "Successfully Added." : "Declined Successfully.");
                        localStorage.setItem('refresh_all_tabs', Date.now());
                        window.location.reload();
                    })
                    .catch(err => console.error('Invite response error:', err));
            });
        });
    });
});

// Refresh all tabs when action is taken in one
window.addEventListener('storage', (e) => {
    if (e.key === 'refresh_all_tabs') {
        window.location.reload();
    }
});
