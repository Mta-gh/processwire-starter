# haus303 ProcessWire Starter

A ProcessWire starter kit with Lando and Vite integration.

## Prerequisites

- [Lando](https://lando.dev/)
- [Docker](https://www.docker.com/)

## Getting Started

1. **Start the environment:**
   ```bash
   lando start
   ```

2. **Install Node dependencies:**
   ```bash
   lando npm install
   ```

3. **Start the Vite development server:**
   ```bash
   lando npm run dev
   ```
   Or simply:
   ```bash
   lando vite
   ```

4. **Access the site:**
   - Website: [https://processwire.lndo.site](https://processwire.lndo.site)
   - Vite Dev Server: [http://localhost:5173](http://localhost:5173)

## Building for Production

To build the assets for production:

```bash
lando npm run build
```

This will generate the production assets in `site/templates/dist`.

## Project Structure

- `site/templates/assets`: Source files (SCSS, JS)
- `site/templates/dist`: Compiled assets (Git ignored)
- `site/templates/_vite.php`: Vite helper functions
- `vite.config.js`: Vite configuration

## Notes

- The `vite()` helper function in `site/templates/_vite.php` automatically switches between the dev server and production build based on the presence of the `hot` file.
- Ensure your Lando configuration exposes port 5173 for the Vite dev server.