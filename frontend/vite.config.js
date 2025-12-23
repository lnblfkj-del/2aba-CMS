import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
  plugins: [vue()],
  server: {
    host: '0.0.0.0',
    port: 5173,
    proxy: {
      '/api/admin': {
        target: 'http://localhost:8000',
        changeOrigin: true
      }
    }
  },
  base: '/admin/'
});
