Dokumen ini menjadi pedoman standar struktur kode, pengelolaan data, keamanan backend, dan *quality assurance* pada pengembangan website **CV Sentra Artha Sejati**.

## 1. Arsitektur & Struktur Kode Utama

Aplikasi menerapkan prinsip *Single Responsibility Principle* (SRP) dengan pemisahan tanggung jawab per lapisan:

- **`config/company.php`**  
  Sumber data tunggal (*Single Source of Truth*) yang menyimpan informasi profil perusahaan, sejarah, visi & misi, nilai inti, struktur tim, legalitas vendor, katalog layanan pengadaan, alur kerja, serta kontak resmi perusahaan.
- **`app/Services/CompanyProfileService.php`**  
  Lapisan layanan (*Service Layer*) yang bertanggung jawab mengambil dan menyusun struktur data dari `config/company.php` agar siap dikonsumsi oleh controller.
- **`app/Http/Controllers/Public/`**  
  Controller publik terpisah berdasarkan halaman:
  - `HomeController`: menangani halaman beranda (`/`), layanan unggulan, proposisi nilai, dan area layanan.
  - `AboutController`: menangani halaman profil perusahaan (`/about`).
  - `ServiceController`: menangani katalog layanan pengadaan barang/jasa dan alur kerja (`/services`).
  - `ContactController`: menangani tampilan halaman kontak (`/contact`) termasuk fitur *pre-filled subject* (`?layanan=`) serta pemrosesan pengajuan RFQ (`POST /contact`).
- **`app/Http/Requests/StoreContactRequest.php`**  
  *Form Request* khusus untuk validasi ketat (tipe data, panjang karakter, format email RFC), sanitasi input (`strip_tags`, `FILTER_SANITIZE_EMAIL`), pesan error berbahasa Indonesia, dan deteksi *honeypot*.
- **`app/Mail/ContactInquiryMail.php` & `resources/views/emails/contact-inquiry.blade.php`**  
  Kelas *Mailable* dan template email HTML responsif yang meneruskan pengajuan RFQ klien ke `sentraarthasejati@gmail.com` dengan header `Reply-To` otomatis mengarah ke alamat email pengirim.

## 2. Panduan Pembaruan Konten Perusahaan

Seluruh perubahan konten profil, daftar layanan, nomor WhatsApp, maupun alamat email dilakukan melalui file **`config/company.php`** tanpa perlu mengubah struktur HTML Blade:
1. Buka `config/company.php` dan perbarui nilai array pada bagian yang sesuai (`about`, `services`, `workflow`, atau `contact`).
2. Jalankan `php artisan config:clear` agar perubahan langsung diterapkan.
3. Simpan aset gambar statis (seperti ilustrasi hero atau dokumentasi) di dalam direktori `public/images/` dengan format optimal (`.webp` atau `.png`).

## 3. Standar Keamanan Aplikasi

1. **Proteksi XSS (Cross-Site Scripting):** Seluruh output variabel pada template Blade wajib menggunakan sintaks *escaped* `{{ $variable }}`. Penggunaan `{!! ... !!}` dilarang untuk menampilkan input pengguna maupun data konfigurasi.
2. **Proteksi CSRF:** Setiap formulir `POST` wajib menyertakan direktif `@csrf`.
3. **Rate Limiting:** Rute `POST /contact` dilindungi oleh middleware `throttle:5,1` (maksimal 5 pengiriman per menit per alamat IP) untuk mencegah *spam* dan *email flooding*.
4. **Anti-Bot Honeypot:** Input tersembunyi `website_url` divalidasi dengan aturan `max:0` pada `StoreContactRequest` untuk menolak pengiriman otomatis dari bot.

## 4. Quality Assurance (QA) & Testing

Sebelum melakukan *commit* ke branch `develop` atau menggabungkan perubahan ke `main`, pastikan seluruh pemeriksaan kualitas berikut lulus tanpa error:

1. **Automated Feature & Unit Tests (PHPUnit)**
   ```bash
   php artisan test
tests/Feature/PublicPagesTest.php: memverifikasi seluruh halaman publik (/, /about, /services, /contact) mengembalikan status 200 OK.

tests/Feature/ContactFormTest.php: memverifikasi skenario pengiriman formulir valid, penolakan input tidak valid (422), blokir honeypot anti-bot, dan pembatasan spam (rate limiting 429).
Code Style Formatting (Laravel Pint — Standar PSR-12); ./vendor/bin/pint
Static Type Analysis (PHPStan / Larastan Level 6); ./vendor/bin/phpstan analyse
5. Konvensi Git & Branching
main: kode stabil yang siap untuk deployment produksi.

develop: branch integrasi utama pengembangan mingguan.

feature/<nama-fitur>: branch pengerjaan fitur baru sebelum di-merge ke develop.

Gunakan format pesan commit konvensional, misalnya: feat(contact): ..., fix(ui): ..., test(feature): ..., atau docs(week-3): ....
