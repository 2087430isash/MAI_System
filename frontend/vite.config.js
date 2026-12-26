import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { VitePWA } from 'vite-plugin-pwa';

// Prototype build. The PWA plugin generates the web app manifest and a service worker,
// so the app can be installed on a laptop and opened like an app.
export default defineConfig({
  plugins: [
    react(),
    VitePWA({
      registerType: 'autoUpdate',
      includeAssets: ['favicon.svg', 'icons/apple-touch-icon.png'],
      manifest: {
        name: 'MUSIKArch — CUGC Music Archive',
        short_name: 'MUSIKArch',
        description: 'Music Archive e-library of the Capitol University Glee Club (prototype).',
        theme_color: '#7b171a',
        background_color: '#faf7f5',
        display: 'standalone',
        start_url: '/',
        scope: '/',
        icons: [
          { src: 'icons/icon-192.png', sizes: '192x192', type: 'image/png' },
          { src: 'icons/icon-512.png', sizes: '512x512', type: 'image/png' },
          { src: 'icons/icon-maskable-512.png', sizes: '512x512', type: 'image/png', purpose: 'maskable' },
        ],
      },
      workbox: {
        navigateFallback: '/index.html',
        runtimeCaching: [
          {
            // Google Fonts (DM Serif Display, Manrope), the same fonts the legacy system loads.
            urlPattern: ({ url }) => url.origin === 'https://fonts.googleapis.com' || url.origin === 'https://fonts.gstatic.com',
            handler: 'StaleWhileRevalidate',
            options: { cacheName: 'google-fonts' },
          },
        ],
      },
      // Lets the service worker run under `npm run dev`, so installing can be tried without a build.
      devOptions: { enabled: true },
    }),
  ],
});
