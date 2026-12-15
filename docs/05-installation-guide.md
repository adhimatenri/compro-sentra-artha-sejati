Dokumentasi ini menjelaskan langkah-langkah instalasi dan konfigurasi proyek **Company Profile CV Sentra Artha Sejati** di lingkungan pengembangan lokal maupun *staging*.

## 1. Prasyarat Sistem
Pastikan perangkat pengembangan sudah memiliki komponen berikut:
- **PHP**: versi 8.3 atau lebih baru (disarankan menggunakan Laravel Herd, Valet, atau PHP CLI)
- **Composer**: versi 2.x
- **Node.js & NPM**: Node.js versi 20+ untuk kompilasi aset frontend (Tailwind CSS & Vite)
- **Git**: untuk manajemen versi kode sumber

> **Catatan Arsitektur:** Aplikasi ini menggunakan pendekatan *Stateless / Configuration-Driven* berbasis file `config/company.php`, sehingga **tidak memerlukan koneksi database (MySQL/PostgreSQL)** untuk menjalankan halaman publik maupun fitur pengajuan RFQ.

## 2. Langkah Instalasi Lokal

1. **Clone Repositori**
   ```bash
   git clone <url-repositori-git> compro-sentra-artha-sejati
   cd compro-sentra-artha-sejati
   git checkout develop
Instal Dependensi Backend (PHP)
composer install
Instal Dependensi Frontend (Node/NPM); npm install
Salin File Konfigurasi Environment (.env) cp .env.example .env
php artisan key:generate
Sesuaikan Variabel Konfigurasi di .env
Buka file .env dan pastikan pengaturan berikut sesuai dengan lingkungan lokal:
APP_NAME="CV Sentra Artha Sejati"
APP_ENV=local
APP_DEBUG=true
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

# Konfigurasi Email & Notifikasi RFQ
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@sentraarthasejati.co.id"
MAIL_FROM_NAME="${APP_NAME}"
COMPANY_CONTACT_EMAIL="sentraarthasejati@gmail.com"
Kompilasi Aset Frontend
npm run dev
Untuk kompilasi aset statis siap pakai:npm run build
Menjalankan Server Lokal; php artisan serve
Verifikasi Pasca-Instalasi; php artisan optimize:clear
php artisan test
