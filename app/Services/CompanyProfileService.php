<?php

declare(strict_types=1);

namespace App\Services;

final class CompanyProfileService
{
    /**
     * Data layanan utama yang ditampilkan di halaman Home & Services.
     *
     * @return array<int, array{
     *     title: string,
     *     category: string,
     *     description: string,
     *     image: string,
     *     alt: string,
     *     anchor: string
     * }>
     */
    public function getFeaturedServices(): array
    {
        return [
            [
                'title' => 'Perangkat IT & Elektronik',
                'category' => 'Pengadaan Barang',
                'description' => 'Pengadaan laptop kerja, PC desktop, printer korporat, perangkat jaringan, serta aksesoris resmi bergaransi.',
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&fm=webp&w=600&q=80',
                'alt' => 'Perangkat laptop dan peralatan IT korporat untuk pengadaan kantor B2B',
                'anchor' => '#barang',
            ],
            [
                'title' => 'Perlengkapan Kantor & ATK',
                'category' => 'Pengadaan Barang',
                'description' => 'Suplai rutin alat tulis kantor, kertas dokumen, tinta toner, dan furnitur penunjang produktivitas kerja.',
                'image' => 'https://images.unsplash.com/photo-1497032628192-86f99bcd76bc?auto=format&fit=crop&fm=webp&w=600&q=80',
                'alt' => 'Perlengkapan alat tulis kantor dan kebutuhan administrasi perusahaan',
                'anchor' => '#barang',
            ],
            [
                'title' => 'Industrial & Alat K3',
                'category' => 'Pengadaan Barang',
                'description' => 'Peralatan keselamatan dan kesehatan kerja (APD/K3), perkakas teknis, serta perlengkapan operasional gudang.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&fm=webp&w=600&q=80',
                'alt' => 'Peralatan keselamatan kerja K3 dan perlengkapan operasional industri',
                'anchor' => '#barang',
            ],
            [
                'title' => 'Kemasan & Logistik',
                'category' => 'Pengadaan Barang',
                'description' => 'Karton gelombang (corrugated box), lakban industri, pallet, dan material pengemasan distribusi skala B2B.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&fm=webp&w=600&q=80',
                'alt' => 'Kardus kemasan dan material pengemasan logistik untuk distribusi bisnis',
                'anchor' => '#barang',
            ],
            [
                'title' => 'Pemeliharaan Fasilitas',
                'category' => 'Pengadaan Jasa',
                'description' => 'Layanan perawatan berkala unit AC, kelistrikan ringan, sanitasi gedung, dan perbaikan sarana kantor.',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&fm=webp&w=600&q=80',
                'alt' => 'Teknisi melakukan pemeliharaan dan perawatan fasilitas gedung perkantoran',
                'anchor' => '#jasa',
            ],
            [
                'title' => 'Dukungan Event & Operasional',
                'category' => 'Pengadaan Jasa',
                'description' => 'Penyediaan kebutuhan teknis, perlengkapan rapat korporat, pelatihan, dan dukungan logistik lapangan.',
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&fm=webp&w=600&q=80',
                'alt' => 'Pengaturan perlengkapan ruang konferensi dan dukungan operasional acara korporat',
                'anchor' => '#jasa',
            ],
        ];
    }

    /**
     * Poin keunggulan kompetitif (Value Proposition) perusahaan.
     *
     * @return array<int, string>
     */
    public function getValuePropositions(): array
    {
        return [
            'Legalitas badan usaha lengkap (Akta, NIB, NPWP) siap untuk registrasi vendor (AVL)',
            'Penawaran harga transparan, kompetitif, dan disesuaikan dengan anggaran (RAB)',
            'Komitmen ketepatan jadwal pengiriman sesuai Service Level Agreement (SLA)',
            'Fleksibilitas pengadaan barang & jasa khusus (custom procurement) multi-sektor',
            'Tim responsif dengan pendampingan penuh dari permintaan RFQ hingga serah terima',
        ];
    }

    /**
     * Wilayah cakupan layanan utama.
     *
     * @return array<int, string>
     */
    public function getServiceAreas(): array
    {
        return [
            'DKI Jakarta',
            'Bogor & Depok',
            'Tangerang Raya',
            'Bekasi & Cikarang',
            'Karawang & Purwakarta',
            'Pengiriman Nasional (B2B)',
        ];
    }

    /**
     * Data lengkap untuk halaman About Us (Profil, Visi Misi, Nilai, Struktur Tim, Legalitas).
     *
     * @return array{
     *     history: array<int, string>,
     *     vision: string,
     *     missions: array<int, string>,
     *     coreValues: array<int, array{title: string, description: string}>,
     *     teamStructure: array<int, array{role: string, division: string, focus: string}>,
     *     legalDocuments: array<int, array{name: string, status: string, detail: string}>
     * }
     */
    public function getCompanyAboutData(): array
    {
        return [
            'history' => [
                'CV Sentra Artha Sejati didirikan pada tahun 2026 sebagai perusahaan yang bergerak di bidang pengadaan barang dan jasa (general supplier) untuk menjawab kebutuhan rantai pasok bisnis modern yang menuntut kecepatan, ketepatan spesifikasi, dan transparansi anggaran.',
                'Berawal dari pemahaman mendalam terhadap tantangan tim procurement dan general affairs perusahaan dalam mencari mitra vendor yang responsif, kami membangun sistem kerja yang terstandarisasi—mulai dari kurasi kualitas produk, verifikasi dokumen legalitas, hingga pengawasan pengiriman berbasis Service Level Agreement (SLA).',
                'Sebagai mitra strategis bagi perusahaan swasta, instansi, maupun pelaku industri di wilayah Jabodetabek dan nasional, kami berkomitmen menjadi solusi pengadaan satu pintu yang akuntabel dan dapat diandalkan dalam jangka panjang.',
            ],
            'vision' => 'Menjadi mitra pengadaan barang dan jasa B2B terdepan di Indonesia yang dikenal atas integritas, ketepatan waktu, dan keunggulan standar layanan bagi setiap klien.',
            'missions' => [
                'Menyediakan produk dan jasa pengadaan yang sesuai spesifikasi teknis dengan kualitas terjamin dan harga kompetitif.',
                'Membangun proses kerja sama yang transparan, cepat, dan mudah diaudit sesuai tata kelola pengadaan korporat.',
                'Menjaga kepatuhan penuh terhadap regulasi usaha dan perpajakan untuk kelancaran administrasi mitra bisnis.',
                'Mengembangkan kemitraan jangka panjang yang saling menguntungkan bersama klien maupun jaringan prinsipal/distributor resmi.',
            ],
            'coreValues' => [
                [
                    'title' => 'Integritas & Akuntabilitas',
                    'description' => 'Setiap penawaran harga, spesifikasi barang, dan dokumen transaksi disusun secara jujur, terbuka, dan dapat dipertanggungjawabkan.',
                ],
                [
                    'title' => 'Ketepatan Waktu (SLA)',
                    'description' => 'Disiplin terhadap jadwal pengadaan dan distribusi agar operasional bisnis klien berjalan tanpa hambatan.',
                ],
                [
                    'title' => 'Kualitas Terkurasi',
                    'description' => 'Setiap barang maupun tenaga jasa melalui tahap pemeriksaan kualitas sebelum diserahterimakan kepada klien.',
                ],
                [
                    'title' => 'Responsif & Adaptif',
                    'description' => 'Sigap merespons permintaan penawaran (RFQ) dan fleksibel menyesuaikan kebutuhan pengadaan khusus perusahaan.',
                ],
            ],
            'teamStructure' => [
                [
                    'role' => 'Direktur Utama',
                    'division' => 'Pimpinan & Kebijakan Strategis',
                    'focus' => 'Bertanggung jawab atas arah strategis perusahaan, tata kelola kemitraan korporat, dan persetujuan kontrak utama.',
                ],
                [
                    'role' => 'Divisi Pengadaan & Sourcing',
                    'division' => 'Product & Vendor Management',
                    'focus' => 'Melakukan kurasi prinsipal resmi, negosiasi harga terbaik, dan memastikan kesesuaian spesifikasi teknis barang/jasa.',
                ],
                [
                    'role' => 'Divisi Operasional & Logistik',
                    'division' => 'Quality Control & Delivery',
                    'focus' => 'Mengawasi proses pengemasan, jadwal pengiriman armada, serta berita acara serah terima barang (BAST) di lokasi klien.',
                ],
                [
                    'role' => 'Divisi Administrasi & Keuangan',
                    'division' => 'Legal, Tax & Billing',
                    'focus' => 'Menangani kelengkapan dokumen registrasi vendor (AVL), penerbitan penawaran resmi, invoice, dan kepatuhan perpajakan.',
                ],
            ],
            'legalDocuments' => [
                [
                    'name' => 'Akta Pendirian Badan Usaha',
                    'status' => 'Terdaftar Resmi',
                    'detail' => 'Disahkan sesuai ketentuan hukum Perseroan Komanditer (CV) di Republik Indonesia.',
                ],
                [
                    'name' => 'Nomor Induk Berusaha (NIB)',
                    'status' => 'Aktif (OSS RBA)',
                    'detail' => 'Perizinan berusaha berbasis risiko dengan KBLI yang mencakup perdagangan besar dan pengadaan jasa.',
                ],
                [
                    'name' => 'NPWP & Administrasi Pajak',
                    'status' => 'Terverifikasi',
                    'detail' => 'Kelengkapan dokumen perpajakan perusahaan untuk mendukung kelancaran proses penagihan B2B.',
                ],
            ],
        ];
    }

    /**
     * Daftar lengkap kategori Pengadaan Barang & Pengadaan Jasa beserta spesifikasi teknis.
     *
     * @return array{
     *     goods: array<int, array{
     *         title: string,
     *         description: string,
     *         image: string,
     *         specs: array<int, string>
     *     }>,
     *     services: array<int, array{
     *         title: string,
     *         description: string,
     *         image: string,
     *         specs: array<int, string>
     *     }>
     * }
     */
    public function getDetailedServices(): array
    {
        return [
            'goods' => [
                [
                    'title' => 'Perangkat IT & Elektronik',
                    'description' => 'Penyediaan perangkat komputasi dan infrastruktur jaringan kantor resmi bergaransi pabrik untuk mendukung produktivitas tim.',
                    'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Laptop bisnis, PC desktop, monitor, dan workstation',
                        'Printer korporat, scanner dokumen, dan proyektor rapat',
                        'Perangkat jaringan (router, switch, access point) & UPS',
                        'Garansi resmi distributor dan dukungan purnajual',
                    ],
                ],
                [
                    'title' => 'Perlengkapan Kantor & ATK',
                    'description' => 'Suplai rutin maupun pengadaan berkala kebutuhan administrasi perkantoran dengan ketersediaan stok terjamin.',
                    'image' => 'https://images.unsplash.com/photo-1497032628192-86f99bcd76bc?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Kertas HVS berbagai gramasi, map arsip, dan alat tulis',
                        'Tinta printer original dan toner cartridge berbagai merek',
                        'Furnitur kantor ergonomis (meja kerja, kursi, lemari arsip)',
                        'Paket suplai bulanan sesuai kebutuhan divisi General Affairs',
                    ],
                ],
                [
                    'title' => 'Industrial & Alat K3',
                    'description' => 'Peralatan keselamatan kerja standar industri dan perkakas teknis untuk operasional pabrik maupun gudang.',
                    'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Alat Pelindung Diri (APD): helm proyek, rompi, sepatu safety',
                        'Perlengkapan P3K industri, rambu K3, dan APAR standar',
                        'Perkakas teknik (hand tools & power tools) operasional',
                        'Sertifikasi standar keselamatan (SNI / ANSI) sesuai regulasi',
                    ],
                ],
                [
                    'title' => 'Kemasan & Logistik',
                    'description' => 'Material pengemasan dan perlengkapan gudang untuk menjaga keamanan barang selama penyimpanan hingga distribusi.',
                    'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Karton gelombang (corrugated box) standar maupun custom ukuran',
                        'Stretch film, bubble wrap, lakban industri, dan strapping band',
                        'Pallet kayu / plastik dan kontainer penyimpanan gudang',
                        'Pengiriman terjadwal langsung ke fasilitas gudang klien',
                    ],
                ],
            ],
            'services' => [
                [
                    'title' => 'Pemeliharaan Fasilitas Gedung',
                    'description' => 'Jasa perawatan preventif dan perbaikan sarana kerja agar lingkungan kantor tetap nyaman, aman, dan berfungsi optimal.',
                    'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Servis berkala & pengisian freon unit pendingin ruangan (AC)',
                        'Perawatan instalasi kelistrikan ringan dan pencahayaan gedung',
                        'Perbaikan ringan interior ruang kerja dan sanitasi kantor',
                        'Laporan pengerjaan terukur serta garansi hasil pekerjaan',
                    ],
                ],
                [
                    'title' => 'Dukungan Event & Operasional',
                    'description' => 'Penyediaan sarana teknis dan logistik pendukung untuk kelancaran rapat korporat, pelatihan, maupun acara perusahaan.',
                    'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Penyediaan peralatan audiovisual, sound system, dan layar presentasi',
                        'Pengadaan seminar kit, merchandise korporat, dan materi cetak',
                        'Dukungan logistik transportasi dan penataan area kegiatan',
                        'Koordinasi teknis penuh di lapangan selama acara berlangsung',
                    ],
                ],
                [
                    'title' => 'Custom Procurement & Sourcing',
                    'description' => 'Layanan pencarian dan pengadaan barang atau jasa khusus sesuai Bill of Quantities (BoQ) dan spesifikasi unik perusahaan Anda.',
                    'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&fm=webp&w=600&q=80',
                    'specs' => [
                        'Pencarian item spesifik dari jaringan prinsipal & distributor resmi',
                        'Opsi perbandingan spesifikasi teknis dan alternatif efisiensi biaya',
                        'Pengelolaan pengiriman bertahap (partial delivery) sesuai jadwal proyek',
                        'Dokumentasi lengkap (Penawaran, PO, Surat Jalan, BAST, Invoice)',
                    ],
                ],
            ],
        ];
    }

    /**
     * Tahapan alur kerja sama pengadaan B2B.
     *
     * @return array<int, array{step: string, title: string, description: string}>
     */
    public function getProcurementWorkflow(): array
    {
        return [
            [
                'step' => '01',
                'title' => 'Pengajuan Permintaan (RFQ)',
                'description' => 'Klien mengirimkan daftar kebutuhan barang/jasa beserta spesifikasi teknis, jumlah, dan target waktu pengiriman.',
            ],
            [
                'step' => '02',
                'title' => 'Analisis & Penawaran Resmi',
                'description' => 'Tim kami memverifikasi ketersediaan stok dan mengirimkan Surat Penawaran Harga (SPH) transparan dalam waktu < 24 jam.',
            ],
            [
                'step' => '03',
                'title' => 'Penerbitan PO & Persiapan',
                'description' => 'Setelah penawaran disetujui dan Purchase Order (PO) diterbitkan, kami melakukan kurasi dan pemeriksaan kualitas (QC).',
            ],
            [
                'step' => '04',
                'title' => 'Pengiriman & Serah Terima (BAST)',
                'description' => 'Barang dikirim atau jasa dilaksanakan sesuai SLA, ditutup dengan penandatanganan BAST dan kelengkapan dokumen penagihan.',
            ],
        ];
    }

    /**
     * Informasi kontak resmi perusahaan dan koordinat peta lokasi.
     *
     * @return array{
     *     companyName: string,
     *     address: string,
     *     operationalHours: string,
     *     email: string,
     *     phone: string,
     *     whatsappNumber: string,
     *     whatsappMessage: string,
     *     mapEmbedUrl: string
     * }
     */
    public function getContactInfo(): array
    {
        return [
            'companyName' => 'CV Sentra Artha Sejati',
            'address' => 'Kawasan Bisnis & Perkantoran Jabodetabek, Bogor, Jawa Barat, Indonesia',
            'operationalHours' => 'Senin – Jumat: 08.00 – 17.00 WIB (Sabtu, Minggu & Hari Libur Nasional Tutup)',
            'email' => 'info@sentraarthasejati.co.id',
            'phone' => '+62 812-0000-2026',
            'whatsappNumber' => '6281200002026',
            'whatsappMessage' => 'Halo CV Sentra Artha Sejati, saya ingin mengajukan permintaan penawaran (RFQ) untuk kebutuhan pengadaan perusahaan kami.',
            'mapEmbedUrl' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253840.4878845067!2d106.68942995!3d-6.229728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
        ];
    }
}
