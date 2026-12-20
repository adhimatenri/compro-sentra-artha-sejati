- **Proyek:** Company Profile CV Sentra Artha Sejati
- **Tanggal Uji:** 20 Desember 2026
- **Lingkungan:** Lokal (`http://127.0.0.1:8000`) — Branch `develop`
- **Penguji:** Adhima Tenri

## 1. Audit Dependensi (Library)

| Tool | Perintah | Temuan Awal | Tindakan Perbaikan | Hasil Akhir | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Composer | `composer audit` | 34 security vulnerability advisories affecting 8 packages (`guzzlehttp/guzzle`, `laravel/framework`, dan komponen `symfony/*`) | Menjalankan `composer update --with-all-dependencies` ke versi patch aman | `No security vulnerability advisories found.` | **Pass** |
| NPM | `npm audit` | Tidak ditemukan celah | — | `found 0 vulnerabilities` | **Pass** |

## 2. Pengujian Keamanan & Penetrasi Ringan

| ID | Skenario Uji | Metode | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| SEC-01 | Proteksi XSS pada Form Kontak | Input `<script>alert('XSS')</script>` pada form `/contact` | Script tidak dieksekusi (di-escape otomatis oleh Blade) | Tidak muncul alert dan tidak ada error; di log Laravel tersimpan aman sebagai teks biasa | **Pass** |
| SEC-02 | Proteksi CSRF | Cek directive `@csrf` pada form kontak | Form menolak request POST tanpa token CSRF | `@csrf` aktif pada form `/contact` dan cookie `XSRF-TOKEN` terpasang (`samesite=lax`) | **Pass** |
| SEC-03 | Proteksi File `.env` | `curl -I http://127.0.0.1:8000/.env` | Akses ditolak (`403` / `404`) | `HTTP/1.1 404 Not Found` (file aman di luar folder `public/`) | **Pass** |
| SEC-04 | Konfigurasi Anti-Leak Error | `grep -E "APP_ENV\|APP_DEBUG" .env .env.example` | Template production menggunakan `APP_ENV=production` & `APP_DEBUG=false` | `.env.example` telah diperbarui ke `APP_ENV=production` & `APP_DEBUG=false` | **Pass** |
| SEC-05 | Security Headers & Cookie Sesi | `curl -I http://127.0.0.1:8000/` | Respons `200 OK` dengan atribut cookie aman (`HttpOnly`, `SameSite`) | `HTTP/1.1 200 OK`; `Cache-Control: no-cache, private`, session cookie `httponly; samesite=lax`, `XSRF-TOKEN` `samesite=lax` | **Pass** |

## 3. Rekomendasi Deployment Production
- Pastikan file `.env` di server production menggunakan `APP_ENV=production` dan `APP_DEBUG=false`.
- Aktifkan HTTPS (SSL/TLS) serta tambahkan header keamanan `X-Frame-Options: SAMEORIGIN` dan `X-Content-Type-Options: nosniff` pada konfigurasi web server (Nginx/Apache).
- Nonaktifkan `expose_php` (`expose_php = Off` di `php.ini`) untuk menyembunyikan header `X-Powered-By: PHP/8.4.10`.
