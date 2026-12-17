

import fs from "fs";
import https from "https";
import express from "express";
import cors from "cors";
import { Server } from "socket.io";

const app = express();
app.use(cors());

const server = https.createServer({
  cert: fs.readFileSync(
    "/home/justmyiq91/ssl/certs/justmyiq_com_a1986_8b19b_1780012799_65b4f21c249dae11165bed3088f75977.crt"
  ),
  key: fs.readFileSync(
    "/home/justmyiq91/ssl/keys/a1986_8b19b_a75524e7a0c7d29791a7c74c00ad6098.key"
  ),
});

const io = new Server(server, {
  cors: {
    origin: [
      "https://justmyiq.com",
      "http://localhost:8000",
      "http://127.0.0.1:8000"
    ],
    methods: ["GET", "POST"]
  }
});

const roomUsers = new Map();

io.on("connection", (socket) => {
  console.log(" Whiteboard connected:", socket.id);

  socket.on("joinRoom", (roomId) => {
    if (!roomId) return;
    socket.join(roomId);
    const users = roomUsers.get(roomId) || [];
    users.push(socket.id);
    roomUsers.set(roomId, users);
    console.log(`User ${socket.id} joined room ${roomId}`);
  });

  socket.on("draw", (data) => {
    if (!data || !data.roomId) return;
    socket.to(data.roomId).emit("draw", data);
  });

  socket.on("clearCanvas", ({ roomId, role }) => {
    if (!roomId) return;
    if (role === "teacher" || role === "admin") {
      io.to(roomId).emit("clearCanvas");
      console.log(`Board cleared in room ${roomId}`);
    } else {
      console.warn(`Unauthorized clear attempt by ${socket.id}`);
    }
  });

  socket.on("disconnect", () => {
    for (const [roomId, users] of roomUsers.entries()) {
      const updated = users.filter((u) => u !== socket.id);
      roomUsers.set(roomId, updated);
    }
    console.log(" Whiteboard disconnected:", socket.id);
  });

  socket.on("chatMessage", (data) => {
    if (!data || !data.roomId) return;
    io.to(data.roomId).emit("chatMessage", data);
  });

});

server.on("error", (err) => {
  console.error(" Whiteboard server error:", err);
});

process.on("SIGINT", () => {
  console.log(" Whiteboard server shutting down...");
  server.close(() => process.exit(0));
});

const PORT = 6001;
server.listen(PORT, () => {
  console.log(` Whiteboard server running on https://justmyiq.com:${PORT}`);
});
