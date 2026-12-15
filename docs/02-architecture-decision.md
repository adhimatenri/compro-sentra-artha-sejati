## 1. Konteks & Latar Belakang
**CV Sentra Artha Sejati** adalah perusahaan pengadaan barang dan jasa (*procurement & general supplier*) yang berdiri pada tahun 2026 dan sedang berada pada tahap ekspansi awal untuk menjalin kerja sama B2B dengan perusahaan-perusahaan potensial. 

Kebutuhan utama pada tahap ini adalah memiliki website *company profile* yang kredibel, cepat diakses, aman, dan mampu menampung permintaan penawaran harga (*Request for Quotation* / RFQ) secara efisien tanpa kompleksitas pemeliharaan infrastruktur backend yang berat.

## 2. Keputusan Arsitektur
Untuk versi rilis pertama (MVP), sistem ditetapkan menggunakan **Arsitektur Data Full Statis (Static-First Architecture)** tanpa penggunaan database relasional (seperti MySQL) maupun sistem manajemen konten (*CMS Dashboard*) internal.

Rincian implementasi teknisnya meliputi:
* **Penyimpanan Konten Profil & Layanan:** Seluruh data profil perusahaan, legalitas, visi-misi, dan katalog layanan dikelola langsung sebagai data statis di dalam kode sumber (*hardcoded structured data* / file konfigurasi JSON atau TypeScript).
* **Penanganan Formulir Kontak & RFQ:** Pengiriman pesan dari formulir penawaran tidak disimpan ke dalam database lokal, melainkan diteruskan secara langsung ke alamat email resmi perusahaan menggunakan layanan pengiriman email (*SMTP / Nodemailer* melalui *serverless API route* atau layanan *form-to-email* pihak ketiga) serta opsi integrasi langsung ke WhatsApp Business.
* **Deployment & Hosting:** Website di-*build* menjadi aset statis yang dioptimalkan dan di-*deploy* pada platform modern berbasis CDN (seperti Vercel atau Netlify).

## 3. Alasan & Pertimbangan Utama
1. **Kecepatan *Time-to-Market*:** Tim pengembang dapat memfokuskan waktu sepenuhnya pada kualitas UI/UX, responsivitas, keamanan frontend, dan *copywriting* persuasif agar website segera siap digunakan untuk kebutuhan *pitching* ke klien.
2. **Karakteristik Data yang Jarang Berubah:** Informasi inti perusahaan (profil, struktur legalitas, dan lini utama pengadaan barang/jasa) bersifat stabil dan tidak memerlukan pembaruan harian.
3. **Performa & Keandalan Tinggi:** Halaman statis yang disajikan melalui jaringan CDN memiliki waktu muat (*load time*) sangat cepat, mendukung pencapaian target skor performa SEO/Lighthouse, serta bebas dari risiko *downtime* server database.
4. **Efisiensi Biaya Operasional:** Menghilangkan kebutuhan penyewaan *server* database 24/7 sehingga biaya pemeliharaan infrastruktur tetap minimal di fase awal bisnis.
5. **Permukaan Serangan Keamanan Lebih Kecil:** Tanpa koneksi database aktif dan tanpa halaman *login* administrator publik, risiko kerentanan seperti *SQL Injection* dan pembobolan akun admin dapat dieliminasi sejak awal.

## 4. Konsekuensi & Rencana Skalabilitas ke Depan
* **Konsekuensi Saat Ini:** Setiap perubahan teks, penambahan portofolio proyek, atau pembaruan daftar layanan harus dilakukan melalui pembaruan kode di repositori GitHub (*code deployment*).
* **Rencana Skalabilitas (Fase Lanjutan):** Apabila di masa mendatang **CV Sentra Artha Sejati** membutuhkan pengelolaan katalog barang dalam jumlah besar, publikasi artikel/berita rutin, atau rekapitulasi data penawaran di dalam sistem, arsitektur ini dapat ditingkatkan secara bertahap dengan mengintegrasikan *Headless CMS* atau menambahkan backend API dan database **MySQL** tanpa harus merombak ulang tampilan antarmuka (*frontend*) yang sudah ada.

======================

## 1. Keputusan Arsitektur
Untuk versi rilis pertama (MVP), sistem ditetapkan menggunakan **Arsitektur Data Full Statis (*Static-First / Stateless Architecture*)** tanpa penggunaan database relasional (seperti MySQL) maupun sistem manajemen konten (*CMS Dashboard*) internal.

## 2. Rincian Implementasi Teknis
* **Penyimpanan Konten Profil & Layanan:** Seluruh data profil perusahaan, legalitas, visi-misi, dan katalog layanan dikelola sebagai data terstruktur di dalam kode sumber melalui file konfigurasi PHP (`config/company.php`) dan *Service Layer* (`App\Services\CompanyProfileService`) agar terpisah rapi dari lapisan tampilan (*Blade*).
* **Penanganan Formulir Kontak & RFQ:** Pengiriman pesan dari formulir penawaran tidak disimpan ke dalam tabel database lokal, melainkan divalidasi secara ketat melalui `StoreContactRequest`, diteruskan secara langsung ke alamat email resmi perusahaan menggunakan layanan pengiriman email (**Laravel Mail / SMTP**), dicatat dalam log audit aplikasi, serta dilengkapi opsi integrasi langsung ke **WhatsApp Business**.
* **Driver Sistem Berbasis File:** Konfigurasi sesi dan *cache* aplikasi dijalankan menggunakan driver *file-based* (`SESSION_DRIVER=file`, `CACHE_STORE=file`) sehingga aplikasi beroperasi penuh tanpa dependensi database.
* **Deployment & Hosting:** Aset frontend dikompilasi dan diminifikasi menggunakan **Vite (`npm run build`)**, sementara konfigurasi dan rute Laravel dioptimalkan (*cached*) sebelum di-*deploy* pada server berbasis PHP/Cloud.

## 3. Alasan & Pertimbangan Utama
1. **Kecepatan Time-to-Market:** Tim pengembang dapat memfokuskan waktu sepenuhnya pada kualitas UI/UX, responsivitas lintas perangkat, keamanan aplikasi, dan *copywriting* persuasif agar website segera siap digunakan untuk kebutuhan *pitching* ke klien.
2. **Karakteristik Data yang Jarang Berubah:** Informasi inti perusahaan (profil, struktur legalitas, dan lini utama pengadaan barang/jasa) bersifat stabil dan tidak memerlukan pembaruan harian.
3. **Performa & Keandalan Tinggi:** Pembacaan data langsung dari konfigurasi PHP yang di-*cache* menghasilkan waktu muat (*load time*) sangat cepat tanpa *overhead* kueri jaringan database, sekaligus mendukung pencapaian skor performa SEO/Lighthouse.
4. **Efisiensi Biaya Operasional:** Menghilangkan kebutuhan penyewaan dan pemeliharaan server database 24/7 sehingga biaya infrastruktur tetap minimal di fase awal bisnis.
5. **Permukaan Serangan Keamanan Lebih Kecil:** Tanpa koneksi database aktif dan tanpa halaman *login* administrator publik, risiko kerentanan seperti *SQL Injection* dan pembobolan akun admin dapat dieliminasi sejak awal.

## 4. Konsekuensi & Rencana Skalabilitas ke Depan
* **Konsekuensi Saat Ini:** Setiap perubahan teks, penambahan portofolio proyek, atau pembaruan daftar layanan harus dilakukan melalui pembaruan kode di repositori GitHub (*code deployment*).
* **Rencana Skalabilitas (Fase Lanjutan):** Apabila di masa mendatang **CV Sentra Artha Sejati** membutuhkan pengelolaan katalog barang dalam jumlah besar, publikasi artikel/berita rutin, atau rekapitulasi riwayat penawaran di dalam sistem, arsitektur ini dapat ditingkatkan secara bertahap dengan menambahkan migrasi database MySQL (tabel `contacts` dan `services`) atau mengintegrasikan *Headless CMS* tanpa harus merombak ulang tampilan antarmuka (*frontend*) yang sudah ada.
