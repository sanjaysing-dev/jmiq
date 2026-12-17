const fs = require('fs');
const https = require('https');
const WebSocket = require('ws');
const http = require('http');

// Use your real cPanel SSL certificate paths
const server = https.createServer({
    cert: fs.readFileSync('/home/justmyiq91/ssl/certs/justmyiq_com_a1986_8b19b_1780012799_65b4f21c249dae11165bed3088f75977.crt'),
    key: fs.readFileSync('/home/justmyiq91/ssl/keys/a1986_8b19b_a75524e7a0c7d29791a7c74c00ad6098.key'),
   // ca: fs.readFileSync('/etc/ssl/certs/ca-bundle.pem') // optional but recommended
});

// const server = http.createServer({});
 
// Attach WebSocket to HTTPS server
const wss = new WebSocket.Server({ server });

const rooms = {};

wss.on('connection', (ws) => {
    ws.on('message', (message) => {
        let data;
        try {
            data = JSON.parse(message);
        } catch (err) {
            console.log('Invalid JSON', err);
            return;
        }

        switch (data.type) {
            case 'join':
                ws.name = data.name;
                ws.room = data.room;
                if (!rooms[ws.room]) {
                    rooms[ws.room] = [];
                }
                rooms[ws.room].push(ws);

                rooms[ws.room].forEach(client => {
                    if (client !== ws) {
                        client.send(JSON.stringify({
                            type: 'new-user',
                            name: ws.name
                        }));
                    }
                });
                break;

            case 'offer':
            case 'answer':
            case 'candidate':
                const target = rooms[ws.room].find(c => c.name === data.target);
                if (target) {
                    target.send(JSON.stringify({
                        type: data.type,
                        offer: data.offer,
                        answer: data.answer,
                        candidate: data.candidate,
                        name: ws.name
                    }));
                }
                break;

            case 'leave':
                if (rooms[ws.room]) {
                    rooms[ws.room] = rooms[ws.room].filter(c => c !== ws);
                    rooms[ws.room].forEach(client => {
                        client.send(JSON.stringify({ type: 'leave', name: ws.name }));
                    });
                }
                break;
        }
    });

    ws.on('close', () => {
        if (rooms[ws.room]) {
            rooms[ws.room] = rooms[ws.room].filter(c => c !== ws);
            rooms[ws.room].forEach(client => {
                client.send(JSON.stringify({ type: 'leave', name: ws.name }));
            });
        }
    });
});

server.listen(3000, () => {
    console.log("Signaling server running on :3000");
});