import { resolve } from 'path'
import { defineConfig } from 'vite'
import fs from 'fs'

export default defineConfig(({ command }) => ({
  base: command === 'serve' ? '' : '/site/templates/dist/',
  build: {
    manifest: true,
    outDir: 'site/templates/dist',
    rollupOptions: {
      input: resolve(__dirname, 'site/templates/assets/js/main.js'),
    },
  },
  resolve: {
    alias: {
      '@': resolve(__dirname, 'site/templates/assets'),
    },
  },
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    origin: 'http://processwire-starter.lndo.site:5173',
    cors: {
      origin: /https?:\/\/([A-Za-z0-9\-\.]+)?(\.lndo\.site)(?::\d+)?$/,
    },
    allowedHosts: [
      '.lndo.site',
      'localhost',
      'processwire.lndo.site',
      'processwire-starter.lndo.site'
    ]
  },
  plugins: [
    {
      name: 'hot-file',
      configureServer(server) {
        const hotFile = resolve(__dirname, 'site/templates/dist/hot');
        server.httpServer?.on('listening', () => {
          const address = server.httpServer.address();
          if (!fs.existsSync('site/templates/dist')) {
            fs.mkdirSync('site/templates/dist', { recursive: true });
          }
          fs.writeFileSync(hotFile, 'http://localhost:5173');
        });
        server.httpServer?.on('close', () => {
          if (fs.existsSync(hotFile)) {
            fs.unlinkSync(hotFile);
          }
        });
      }
    }
  ]
}))
