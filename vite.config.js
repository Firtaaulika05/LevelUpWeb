import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: Number(process.env.VITE_DEV_SERVER_PORT || 5173),
        strictPort: true,
        origin: process.env.VITE_DEV_SERVER_URL || undefined,
        hmr: process.env.VITE_HMR_HOST
            ? {
                  host: process.env.VITE_HMR_HOST,
                  protocol: process.env.VITE_HMR_PROTOCOL || 'wss',
                  clientPort: Number(process.env.VITE_HMR_CLIENT_PORT || 443),
              }
            : undefined,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
