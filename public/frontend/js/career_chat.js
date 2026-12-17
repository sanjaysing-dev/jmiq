/**
 * Career Language Training Chat & Participant Handling
 * Real-time messaging with Socket.IO + Laravel backend
 */
document.addEventListener("DOMContentLoaded", () => {
    const {
        lectureId,
        groupId,
        auth,
        csrf,
        messageUrl,
        participantUrl,
        socketServer,
        invitationType
    } = window.careerLectureData;

    const chatInput = document.getElementById("chatInput");
    const chatForm = document.getElementById("chatForm");
    const chatBox = document.getElementById("chatBox");

    // ✅ Connect to socket
    const socket = io(socketServer, { transports: ["websocket"] });

    socket.on("connect", () => console.log("🔗 Socket connected:", socket.id));
    socket.on("connect_error", (err) => console.error("❌ Socket error:", err.message));

    // ✅ Join the specific lecture room
    socket.emit("joinRoom", { lectureId, groupId });

    // ✅ Listen for messages
    socket.on("chat:message", (data) => {
        const bubble = document.createElement("div");
        bubble.className = `d-flex mb-2 ${data.user.id == auth.id ? "justify-content-end" : "justify-content-start"}`;
        bubble.innerHTML = `
            <div class="p-2 rounded shadow-sm" 
                 style="max-width: 75%; background-color: ${data.user.id == auth.id ? "#d1e7dd" : "#f8f9fa"}">
                <strong class="text-primary">${data.user.name}:</strong>
                <div>${data.message}</div>
            </div>
        `;
        chatBox.appendChild(bubble);
        chatBox.scrollTop = chatBox.scrollHeight;
    });

    // ✅ Handle sending new message
    if (chatForm) {
        chatForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const message = chatInput.value.trim();
            if (!message) return;

            try {
                // Save message in DB
                await fetch(messageUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf
                    },
                    body: JSON.stringify({ message })
                });

                // Emit to socket server
                socket.emit("chat:message", {
                    lectureId,
                    groupId,
                    user: auth,
                    message
                });

                chatInput.value = "";
                chatBox.scrollTop = chatBox.scrollHeight;
            } catch (err) {
                console.error("❌ Failed to send message:", err);
            }
        });
    }

    // ✅ Handle user dropdown selection
    document.querySelectorAll(".user-option").forEach(item => {
        item.addEventListener("click", function (e) {
            e.preventDefault();
            const uid = this.getAttribute("data-id");
            const uname = this.textContent.trim();
            document.getElementById("selectedUserId").value = uid;
            document.getElementById("userDropdownBtn").textContent = uname;
        });
    });

    // ✅ Handle Add Participant form
    const addForm = document.getElementById("addParticipantCareerForm");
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
                    body: formData
                });

                const data = await res.json();
                if (data.success) {
                    socket.emit("send-invitation", {
                        userId: uid,
                        type: invitationType,
                        invitations: [
                            {
                                lecture_title: data.lecture_title,
                                group_id: data.group_id,
                                id: data.invite_id
                            }
                        ]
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
                console.error("❌ Error sending invitation:", err);
                alert("Failed to send invitation.");
            }
        });
    }
});
