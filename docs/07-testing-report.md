- **Proyek:** Company Profile CV Sentra Artha Sejati
- **Tanggal Uji:** 20 Desember 2026
- **Lingkungan:** Lokal (`http://127.0.0.1:8000`) — Branch `develop`
- **Penguji:** Adhima Tenri

## 1. Skenario Pengujian Fungsional

| ID | Fitur / Skenario | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status | Bukti Screenshot |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| FT-01 | Navigasi Navbar & Footer | Klik menu Home, About Us, Services, dan Contact satu per satu | Semua halaman terbuka (`200 OK`), indikator menu aktif sesuai, dan tidak ada error 404 di Console | Semua halaman termuat normal dengan status HTTP `200 OK`, indikator menu aktif berjalan akurat, dan console bersih dari error aset | **Pass** | ![Navigasi](screenshots/ft-01-navigasi.png) |
| FT-02 | CTA & Pre-fill RFQ | Klik tombol "Minta Penawaran" dari halaman Services | Redirect ke `/contact` dengan kolom Subjek terisi otomatis sesuai layanan | Berhasil diarahkan ke halaman `/contact` dengan field **Subjek** terisi otomatis | **Pass** | ![Pre-fill](screenshots/ft-02-prefill-rfq.png) |
| FT-03 | Validasi Form Kontak | Submit form dalam kondisi kosong & format email tidak valid | Pengiriman ditolak dan muncul pesan error validasi berwarna merah | Validasi berjalan baik; muncul peringatan error berwarna merah pada kolom wajib yang belum diisi | **Pass** | ![Validasi](screenshots/ft-03-validasi-kosong.png) |
| FT-04 | Pengiriman RFQ Valid | Isi seluruh form kontak dengan data valid lalu klik Kirim | Muncul alert hijau sukses & email notifikasi tercatat di log sistem | Muncul notifikasi sukses berwarna hijau dan data pengajuan RFQ berhasil diproses oleh sistem | **Pass** | ![Sukses](screenshots/ft-04-submit-sukses.png) |
| FT-05 | Alur Proses RFQ & WhatsApp B2B | Cek tampilan 3 langkah Alur Proses RFQ & klik tombol WhatsApp B2B | Kartu 01–03 tampil sejajar 3 kolom & tombol WA mengarah ke nomor resmi perusahaan | Kartu Alur Proses RFQ tampil rapi 3 kolom sejajar dengan badge lurus, serta tombol WhatsApp B2B mengarah ke nomor & pesan resmi | **Pass** | ![Alur RFQ & WA](screenshots/ft-05-peta-wa.png) |

## 2. Pengujian Lintas Browser & Responsif

| Browser / Perangkat | Tampilan Layout | Navigasi & Form | Catatan | Status |
| :--- | :--- | :--- | :--- | :--- |
| Google Chrome (macOS) | Rapi | Normal | DevTools Network `200 OK`, Console bersih | **Pass** |
| Safari / Opera (macOS) | Rapi | Normal | Tampilan konsisten sesuai ekspektasi | **Pass** |
| Browser Mobile (DevTools) | Rapi | Menu mobile normal | Tidak ada elemen terpotong / horizontal scroll | **Pass** |

## 3. Catatan Perbaikan Selama Pengujian
- **Halaman Home (`home.blade.php`):** Mengganti referensi aset lokal `hero-logistics.webp` dan `office-facility.webp` yang belum tersedia menjadi tautan gambar resolusi tinggi sehingga error `404 (Not Found)` teratasi.
- **Halaman Contact (`contact.blade.php`):** Mengganti embed Google Maps dengan bagian **Alur Proses Permintaan Penawaran (RFQ)** 3 langkah dan merapikan duplikasi tag grid sehingga ketiga kartu tampil sejajar.
- **Branding Navbar:** Mempersiapkan integrasi logo perusahaan di samping teks *Sentra Artha Sejati*.
