const fs = require("fs");
const https = require("https");
const express = require("express");
const { Server } = require("socket.io");
const cors = require("cors");
const http = require("http");
const app = express();
app.use(cors());

// ✅ Use your real cPanel SSL certs (same as working WS server)
const server = https.createServer(
  {
    cert: fs.readFileSync(
      "/home/justmyiq91/ssl/certs/justmyiq_com_a1986_8b19b_1780012799_65b4f21c249dae11165bed3088f75977.crt"
    ),
    key: fs.readFileSync(
      "/home/justmyiq91/ssl/keys/a1986_8b19b_a75524e7a0c7d29791a7c74c00ad6098.key"
    ),
    // ca: fs.readFileSync("/etc/ssl/certs/ca-bundle.pem"), // optional but recommended
  },
  app
);

  // const server = http.createServer(app);


// ✅ Attach Socket.IO to HTTPS server
const io = new Server(server, {
  cors: {
    origin: "*", // later restrict to your Laravel domain
    methods: ["GET", "POST"],
  },
});

server.on("error", (err) => console.error("Server error:", err));
io.engine.on("connection_error", (err) =>
  console.error("Engine connection error:", err)
);

// ✅ Handle connections
io.on("connection", (socket) => {
  console.log("✅ User connected:", socket.id);

  const host = socket.handshake.headers.host;
  console.log(`🌍 Detected domain: https://${host}`);

  // Join training room
  socket.on("joinRoom", ({ lectureId, groupId }) => {
    const room = `training-${lectureId}-${groupId}`;
    socket.join(room);
    console.log(`🔗 ${socket.id} joined ${room}`);
  });

  // Broadcast chat messages
  socket.on("chat:message", (data) => {
    const room = `training-${data.lectureId}-${data.groupId}`;
    io.to(room).emit("chat:message", data);
    console.log(`💬 Message in ${room}: ${data.message}`);
  });


 socket.on("joinUserRoom", async (userId) => {
    socket.join(`user-${userId}`);
    console.log(`👤 ${socket.id} joined user-${userId}`);

    try {
      // fetch pending invitations for both modules from Laravel (server-to-server)
     const baseUrl = `https://justmyiq.com`; 
      const [trainingRes, careerRes] = await Promise.all([
        fetch(`${baseUrl}/api/pending-invitations/training/${userId}`),
        fetch(`${baseUrl}/api/pending-invitations/career/${userId}`)
      ]);

      const training = await trainingRes.json();
      const career = await careerRes.json();

      if (training.success && training.invitations.length > 0) {
        io.to(`user-${userId}`).emit("new-invitation", { type: "training", invitations: training.invitations });
      }
      if (career.success && career.invitations.length > 0) {
        io.to(`user-${userId}`).emit("new-invitation", { type: "career", invitations: career.invitations });
      }
    } catch (err) {
      console.error("❌ Error fetching pending invites:", err.message);
    }
  }); 

socket.on("send-invitation", (data) => {
  const { userId, type, invitations } = data;

  io.to(`user-${userId}`).emit("new-invitation", { type, invitations });
  console.log(`📨 Sent ${type} invitation to user-${userId}`);
});

  socket.on("disconnect", () => {
    console.log("❌ User disconnected:", socket.id);
  });

  });

// ✅ Start server on port 3001
const PORT = 3001;
server.listen(PORT, "0.0.0.0", () => {
  console.log(`🚀 Node Chat Server running with SSL on ${PORT}`);
});
