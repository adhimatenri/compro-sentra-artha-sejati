- **Proyek:** Company Profile CV Sentra Artha Sejati
- **Tanggal:** 21 Desember 2026
- **Branch:** `develop` (siap merge ke `main`)

## 1. Environment Server / Hosting
- **Platform:** Render.com (Free Tier, HTTPS otomatis, auto-deploy dari GitHub)
- **Runtime:** PHP 8.4 + Composer 2.x + Node.js (untuk Vite build)
- **Web Root:** `/public`

## 2. Konfigurasi Database
- **Status:** Tidak menggunakan MySQL (arsitektur website statis tanpa login/dashboard admin).
- **Driver Pengganti:** `SESSION_DRIVER=cookie`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync`.

## 3. Konfigurasi `.env` Production
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY` digenerate baru khusus production (tidak di-commit ke Git)
- `LOG_LEVEL=error`
