/**
 * Lecture Chat & Participants
 * Real-time messaging with Socket.IO + Laravel backend
 */
document.addEventListener("DOMContentLoaded", () => {
    const lectureId = window.lectureData.lectureId;
    const groupId = window.lectureData.groupId;
    const userId = window.lectureData.auth.id;
    const userName = window.lectureData.auth.name;
    const csrf = window.lectureData.csrf;
    const messageUrl = window.lectureData.messageUrl;
    const socketServer = window.lectureData.socketServer;
    const participantUrl = window.lectureData.participantUrl;

    const chatInput = document.getElementById("chatInput");
    const chatForm = document.getElementById("chatForm");
    const chatBox = document.getElementById("chatBox");

    // ✅ Connect to socket server
    const socket = io(socketServer, { transports: ["websocket"] });


    // ✅ Join room
    socket.emit("joinRoom", { lectureId, groupId });

    // ✅ Listen for messages
    socket.on("chat:message", (data) => {
        const bubble = document.createElement("div");
        bubble.className = `d-flex mb-2 ${data.user.id == userId ? "justify-content-end" : "justify-content-start"}`;
        bubble.innerHTML = `
            <div class="p-2 rounded shadow-sm" 
                style="max-width: 75%; background-color: ${data.user.id == userId ? "#d1e7dd" : "#f8f9fa"}">
                <strong class="text-primary">${data.user.name}:</strong>
                <div>${data.message}</div>
            </div>
        `;
        chatBox.appendChild(bubble);
        chatBox.scrollTop = chatBox.scrollHeight;
    });

    // ✅ Handle message form submit
    if (chatForm) {
        chatForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const message = chatInput.value;
            if (!message.trim()) return;

            try {
                // Save in Laravel DB
                await fetch(messageUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf,
                    },
                    body: JSON.stringify({ message }),
                });

                // Emit to socket
                socket.emit("chat:message", {
                    lectureId,
                    groupId,
                    user: { id: userId, name: userName },
                    message,
                });

                chatInput.value = "";
                chatBox.scrollTop = chatBox.scrollHeight;
            } catch (err) {
                console.error("❌ Message send error:", err);
            }
        });
    }

    // ✅ User dropdown select
    document.querySelectorAll(".user-option").forEach((item) => {
        item.addEventListener("click", function (e) {
            e.preventDefault();
            const uid = this.getAttribute("data-id");
            const uname = this.textContent.trim();
            document.getElementById("selectedUserId").value = uid;
            document.getElementById("userDropdownBtn").textContent = uname;
        });
    });

    // ✅ Add Participant form
    const addForm = document.getElementById("addParticipantTranningForm");
    if (addForm) {
        addForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(addForm);
            const uid = formData.get("user_id");

            if (!uid) {
                alert("Please select a user first!");
                return;
            }

            try {
                const res = await fetch(participantUrl, {
                    method: "POST",
                    headers: { "X-CSRF-TOKEN": csrf },
                    body: formData,
                });

                const data = await res.json();
                if (data.success) {
                    socket.emit("send-invitation", {
                        userId: uid,
                        type: "training",
                        invitations: [
                            {
                                lecture_title: data.lecture_title,
                                group_id: data.group_id,
                                id: data.invite_id,
                            },
                        ],
                    });

                    Swal.fire({
          icon: "success",
          title: "Invitations Sent!",
          text: "Invitation sent successfully.",
          timer: 2000,
          showConfirmButton: false
        });
        
                } else {
                    alert("Failed to send invitation.");
                }
            } catch (err) {
                alert("Failed to send invitation.");
            }
        });
    }
});
