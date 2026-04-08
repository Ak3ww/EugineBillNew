import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';
import path from 'path';

export default defineConfig({
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/js/Landing'),
        },
    },
    server: {
        port: 5174, // Ganti port Vite spesifik untuk EugineBill
        strictPort: true,
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/Landing/main.tsx',
                'resources/js/Daftar/main.tsx',
                'resources/js/Landing/tracking-main.tsx',
                'resources/js/Admin/admin-theme-island.tsx',
            ],
            refresh: true,
        }),
        react(),
        tailwindcss(),
    ],
});
