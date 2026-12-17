import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import fs from 'fs'; // Import fs to read cert files

export default defineConfig({
    server: {
        host: true,       // Allow external access
        port: 5174,  

        hmr: {
            host: 'dev.justmyiq.com',
            protocol: 'wss', // Use secure WebSocket for HMR
            port: 5174,
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});