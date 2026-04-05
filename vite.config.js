import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

const themeDir = fileURLToPath(new URL('.', import.meta.url));

export default defineConfig({
  publicDir: false,
  base: '/wp-content/themes/inclusivefuture/assets/build/',
  build: {
    manifest: true,
    outDir: 'assets/build',
    emptyOutDir: true,
    rollupOptions: {
      input: path.resolve(themeDir, 'assets/src/js/app.js'),
    },
  },
  server: {
    host: '127.0.0.1',
    port: 5173,
    strictPort: true,
    cors: true,
    origin: 'http://127.0.0.1:5173',
  },
});
