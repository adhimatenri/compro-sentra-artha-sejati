# System Design: Navigasi, Sitemap & User Flow
**Proyek:** Website Company Profile — CV Sentra Artha Sejati  
**Fase:** Week 1 — Perancangan Struktur & Alur Pengguna

---

## 1. Struktur Navigasi Utama (Main Navigation)

Karena arsitektur website bersifat **Full Statis** dengan fokus membangun kredibilitas B2B secara instan, struktur navigasi dibuat ringkas, lugas, dan berorientasi pada konversi penawaran (*Request for Quotation* / RFQ).

| Menu Navigasi | Path URL | Tujuan & Konten Utama |
| :--- | :--- | :--- |
| **Home** | `/` | Ringkasan proposisi nilai (*Hero*), sorotan layanan pengadaan barang & jasa, keunggulan kompetitif, dan tombol CTA cepat menuju penawaran. |
| **About Us** | `/about` | Profil resmi **CV Sentra Artha Sejati** (berdiri 2026), Visi & Misi, Nilai Perusahaan, serta ringkasan legalitas usaha (NIB, NPWP, Akta) untuk validasi vendor B2B. |
| **Services** | `/services` | Rincian kategori pengadaan barang (*General Supply*, IT, perlengkapan kantor/operasional) dan pengadaan jasa beserta standar alur kerja sama. |
| **Contact** | `/contact` | Alamat kantor, jam operasional, kontak email/telepon resmi, tombol pintasan WhatsApp Business, dan formulir permintaan penawaran harga (RFQ). |

*Catatan UI/UX Navigasi:*
* **Header (Navbar):** Menampilkan logo perusahaan di kiri, 4 menu utama di tengah/kanan, serta 1 tombol CTA kontras (**"Minta Penawaran"**) yang mengarah langsung ke bagian formulir di halaman `/contact`.
* **Footer:** Menampilkan ringkasan profil singkat, tautan cepat ke 4 halaman utama, informasi kontak & jam operasional, serta hak cipta.

---

## 2. Diagram Sitemap Website

Diagram berikut menggambarkan hierarki halaman dan bagian konten utama pada website **CV Sentra Artha Sejati**:

    Root["🌐 Website CV Sentra Artha Sejati"]
    
    Root --> Home["🏠 Home (/)"]
    Root --> About["🏢 About Us (/about)"]
    Root --> Services["📦 Services (/services)"]
    Root --> Contact["📞 Contact (/contact)"]

    Home --> H1["Hero Section & Value Proposition"]
    Home --> H2["Ringkasan Layanan Utama"]
    Home --> H3["Keunggulan Kompetitif (Why Us)"]
    Home --> H4["CTA Banner Minta Penawaran"]

    About --> A1["Profil & Sejarah Perusahaan (2026)"]
    About --> A2["Visi, Misi & Budaya Kerja"]
    About --> A3["Legalitas & Kepatuhan Usaha (B2B)"]

    Services --> S1["Kategori Pengadaan Barang"]
    Services --> S2["Kategori Pengadaan Jasa"]
    Services --> S3["Alur Kerja Sama & Pengiriman"]

    Contact --> C1["Formulir Pengajuan Penawaran (RFQ)"]
    Contact --> C2["Kontak Langsung (WhatsApp & Email)"]
    Contact --> C3["Lokasi Kantor & Jam Operasional"]