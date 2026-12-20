import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'

const proxy = { '/api': 'http://127.0.0.1:8080' }

export default defineConfig({
  appType: 'mpa',
  plugins: [vue(), tailwindcss()],
  server: {
    proxy,
    fs: { deny: ['.env', '.env.*', '*.{crt,pem}', '**/.git/**', '**/backend/**'] },
    watch: { ignored: ['**/backend/**'] },
  },
  preview: { proxy },
})
