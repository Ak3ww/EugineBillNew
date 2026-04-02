<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('homepage.hero_title', 'Konektivitas Tanpa Batas');
        $this->migrator->add('homepage.hero_subtitle', 'IT and Network Solution');
        $this->migrator->add('homepage.hero_description', 'Eugine Media Group (EMG) menghadirkan infrastruktur digital masa depan dengan layanan IT & Media terintegrasi untuk mendukung pertumbuhan bisnis Anda.');
        $this->migrator->add('homepage.cta_primary_label', 'Lihat Paket Internet');
        $this->migrator->add('homepage.cta_secondary_label', 'Lacak Pesanan');

        $this->migrator->add('homepage.about_title', 'Tentang Eugine Media Group');
        $this->migrator->add('homepage.about_description', 'EMG adalah penyedia solusi IT & Media terintegrasi yang berkomitmen menghadirkan konektivitas berkualitas tinggi untuk bisnis dan hunian Anda.');

        $this->migrator->add('homepage.contact_address', '');
        $this->migrator->add('homepage.contact_phone', '');
        $this->migrator->add('homepage.contact_email', '');
        $this->migrator->add('homepage.contact_whatsapp', '');

        $this->migrator->add('homepage.testimonials', [
            ['name' => 'Ahmad', 'packageName' => 'Paket Hemat 20 Mbps', 'quote' => 'Pengiriman dan Pemasangan sangat efisien dan telaten, produk tidak ada gangguan. Layanan internetnya stabil untuk WFH setiap hari tanpa kendala.'],
            ['name' => 'Iyan37', 'packageName' => 'Paket Spesial 30 Mbps', 'quote' => 'Malem-malem laptop rusak butuh buat kerja, pengerjaan cepat, ditinggal malem paginya bisa diambil. Sangat membantu saat darurat.'],
            ['name' => 'Cintya Dewi', 'packageName' => 'Paket Premium 50 Mbps', 'quote' => 'Order PC buat kebutuhan kantor, pengiriman cepat dan instalasi gratis barang bagus. Rekomendasi untuk pengadaan IT perusahaan.'],
            ['name' => 'Wijaya Kusuma', 'packageName' => 'Paket Platinum 75 Mbps', 'quote' => 'Pemasangan UPS di BSI cabang Bogor, pengerjaan cepat dan bekerja dengan baik dan lancar. Teknisi sangat profesional dan rapih.'],
            ['name' => 'Roby Kusna', 'packageName' => 'Paket Hemat 20 Mbps', 'quote' => 'COD PC selernya santai ngejelasinnya juga jelas, barang sesuai dengan deskripsi. Transaksi aman dan nyaman.'],
            ['name' => 'Hayati Nur', 'packageName' => 'Paket Spesial 30 Mbps', 'quote' => 'Kabel Wifi putus tengah malem, kontak Admin teknisinya langsung dateng pelayanannya cepat. Support 24/7 nya luar biasa.'],
            ['name' => 'Andi Wijaya', 'packageName' => 'Paket Spesial 30 Mbps', 'quote' => 'Internet paling stabil untuk mabar Mobile Legends. Ping selalu hijau di bawah 20ms. Mantap Eugine Media!'],
            ['name' => 'Siska Pratama', 'packageName' => 'Paket Hemat 20 Mbps', 'quote' => 'Sangat terbantu untuk WFH dan sekolah daring anak-anak. Harganya terjangkau banget buat kantong keluarga.'],
            ['name' => 'Rizky Ramadhan', 'packageName' => 'Paket Premium 50 Mbps', 'quote' => 'Uptime-nya luar biasa. Sejak pasang EMG, cafe saya gak pernah dapet komplain wifi lemot lagi dari pelanggan.'],
            ['name' => 'Budi Santoso', 'packageName' => 'Paket Platinum 75 Mbps', 'quote' => 'Streaming 4K lancar jaya tanpa buffering. Teknisi pasangnya juga rapih dan ramah.'],
            ['name' => 'Dewi Lestari', 'packageName' => 'Paket Hemat 20 Mbps', 'quote' => 'Layanannya responsif. Pernah ada kendala router, langsung dikirim teknisi di hari yang sama.'],
            ['name' => 'Agus Setiawan', 'packageName' => 'Paket Premium 50 Mbps', 'quote' => 'Bandwidth simetris sangat ngebantu buat upload file kerjaan yang gede-gede ke cloud server.'],
        ]);

        $this->migrator->add('homepage.section_visibility', [
            'hero' => true,
            'logo-carousel' => true,
            'pricing' => true,
            'testimonials' => true,
            'about' => true,
            'contact' => true,
        ]);

        $this->migrator->add('homepage.section_order', [
            'hero', 'logo-carousel', 'pricing', 'testimonials', 'about', 'contact'
        ]);

        $this->migrator->add('homepage.logo_path', '/images/landing/logo-em.png');
        $this->migrator->add('homepage.hero_image_light', '');
        $this->migrator->add('homepage.hero_image_dark', '');
        $this->migrator->add('homepage.is_published', false);
    }
};
