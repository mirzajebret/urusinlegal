<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Setting;

class WhatsAppHelper
{
    /**
     * Generate WhatsApp URL with pre-filled message
     */
    public static function generateUrl(string $service, string $package, string $price): string
    {
        $whatsappNumber = Setting::where('key', 'whatsapp_number')->value('value') ?? '6285117120611';
        $message = self::generateMessage($service, $package, $price);
        
        return "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
    }

    /**
     * Generate message template based on service and package
     */
    public static function generateMessage(string $service, string $package, string $price): string
    {
        $templates = [
            'PT Perorangan' => [
                'UMKM Mandiri' => "Halo! Saya tertarik dengan layanan Pendirian PT Perorangan - Paket UMKM Mandiri ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Proses pendirian PT Perorangan untuk usaha mikro\n• Timeline pengerjaan dan persyaratan dokumen\n• Detail layanan konsultasi advokat 6 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'UMKM Berkembang' => "Halo! Saya tertarik dengan layanan Pendirian PT Perorangan - Paket UMKM Berkembang ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian PT untuk bisnis yang berkembang\n• Desain logo dan website profil perusahaan\n• NIB dengan 8 KBLI dan konsultasi 1 tahun\n\nMohon informasinya. Terima kasih! 🙏",
                'UMKM Pro' => "Halo! Saya tertarik dengan layanan Pendirian PT Perorangan - Paket UMKM Pro ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Paket premium untuk ekspansi bisnis\n• Website 3 halaman + domain custom\n• NIB 10 KBLI + konsultasi advokat & kenotariatan\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'PT Persekutuan Modal' => [
                'Launchpad' => "Halo! Saya tertarik dengan layanan Pendirian PT Persekutuan Modal - Paket Launchpad ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian PT dengan struktur kepemilikan bersama\n• Persyaratan minimal 2 pemegang saham\n• Proses dan timeline untuk bisnis startup\n\nMohon informasinya. Terima kasih! 🙏",
                'Premium' => "Halo! Saya tertarik dengan layanan Pendirian PT Persekutuan Modal - Paket Premium ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Paket paling populer untuk pertumbuhan bisnis\n• Desain logo dan NIB 5 KBLI\n• Detail konsultasi advokat 6 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Enterprise' => "Halo! Saya tertarik dengan layanan Pendirian PT Persekutuan Modal - Paket Enterprise ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan premium untuk perusahaan besar\n• Website PT + company profile lengkap\n• NIB 12 KBLI + BNRI + konsultasi komprehensif\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'CV' => [
                'Ekonomis' => "Halo! Saya tertarik dengan layanan Pendirian CV - Paket Ekonomis ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian CV untuk partnership bisnis\n• Proses cepat dengan dokumen lengkap\n• Konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Bisnis' => "Halo! Saya tertarik dengan layanan Pendirian CV - Paket Bisnis ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Paket terlengkap untuk bisnis berkembang\n• NIB 6 KBLI + desain logo\n• NPWP & SKT Pajak + konsultasi lengkap\n\nMohon informasinya. Terima kasih! 🙏",
                'Profesional' => "Halo! Saya tertarik dengan layanan Pendirian CV - Paket Profesional ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan komprehensif untuk ekspansi CV\n• Website 3 halaman + company profile\n• NIB 12 KBLI + konsultasi advokat & kenotariatan\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'Firma' => [
                'Dasar' => "Halo! Saya tertarik dengan layanan Pendirian Firma - Paket Dasar ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian Firma untuk usaha bersama\n• Tanggung jawab penuh para pendiri\n• Proses dan konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Profesional' => "Halo! Saya tertarik dengan layanan Pendirian Firma - Paket Profesional ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Solusi lengkap untuk Firma berkembang\n• NIB 5 KBLI + desain logo + akun OSS\n• Konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Established' => "Halo! Saya tertarik dengan layanan Pendirian Firma - Paket Established ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan premium untuk Firma mapan\n• Website 3 halaman + company profile\n• NIB 10 KBLI + konsultasi advokat & kenotariatan\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'Koperasi' => [
                'Pemula' => "Halo! Saya tertarik dengan layanan Pendirian Koperasi - Paket Pemula ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian koperasi untuk komunitas\n• Persyaratan minimal 9 anggota\n• Proses dan dokumen yang diperlukan\n\nMohon informasinya. Terima kasih! 🙏",
                'Berdaya' => "Halo! Saya tertarik dengan layanan Pendirian Koperasi - Paket Berdaya ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Solusi lengkap untuk operasional koperasi\n• NIB 5 KBLI + desain logo\n• Konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Mandiri' => "Halo! Saya tertarik dengan layanan Pendirian Koperasi - Paket Mandiri ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan premium untuk koperasi berkembang\n• Website 3 halaman + company profile\n• NIB 10 KBLI + BNRI + konsultasi komprehensif\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'Perkumpulan' => [
                'Dasar' => "Halo! Saya tertarik dengan layanan Pendirian Perkumpulan - Paket Dasar ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian perkumpulan untuk organisasi\n• Legalitas komunitas/organisasi nirlaba\n• AD/ART dan konsultasi advokat\n\nMohon informasinya. Terima kasih! 🙏",
                'Komunitas' => "Halo! Saya tertarik dengan layanan Pendirian Perkumpulan - Paket Komunitas ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Solusi ideal untuk komunitas berkembang\n• NIB 5 KBLI + desain logo\n• Konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Organisasi' => "Halo! Saya tertarik dengan layanan Pendirian Perkumpulan - Paket Organisasi ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan premium untuk organisasi mapan\n• Website 3 halaman + company profile\n• NIB 10 KBLI + BNRI + konsultasi komprehensif\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'Yayasan' => [
                'Inisiasi' => "Halo! Saya tertarik dengan layanan Pendirian Yayasan - Paket Inisiasi ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Pendirian yayasan untuk tujuan sosial\n• Persyaratan dan struktur kepengurusan\n• Legalitas untuk kegiatan kemanusiaan\n\nMohon informasinya. Terima kasih! 🙏",
                'Amanah' => "Halo! Saya tertarik dengan layanan Pendirian Yayasan - Paket Amanah ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Solusi lengkap untuk perizinan operasional\n• NIB 5 KBLI + desain logo\n• Konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Berdampak' => "Halo! Saya tertarik dengan layanan Pendirian Yayasan - Paket Berdampak ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan premium untuk maksimalkan dampak\n• Website 3 halaman + company profile\n• NIB 10 KBLI + BNRI + konsultasi komprehensif\n\nMohon informasinya. Terima kasih! 🙏",
            ],
            'Persekutuan Perdata' => [
                'Dasar' => "Halo! Saya tertarik dengan layanan Persekutuan Perdata - Paket Dasar ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Perjanjian kemitraan bisnis yang fleksibel\n• Dasar hukum untuk persekutuan\n• Proses dan konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Kemitraan' => "Halo! Saya tertarik dengan layanan Persekutuan Perdata - Paket Kemitraan ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Solusi ideal untuk kemitraan berkembang\n• NIB 5 KBLI + desain logo\n• Konsultasi advokat 3 bulan\n\nMohon informasinya. Terima kasih! 🙏",
                'Profesional' => "Halo! Saya tertarik dengan layanan Persekutuan Perdata - Paket Profesional ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Layanan lengkap untuk persekutuan kompleks\n• Website 3 halaman + company profile\n• NIB 10 KBLI + konsultasi advokat & kenotariatan\n\nMohon informasinya. Terima kasih! 🙏",
            ],
        ];

        // Get specific template or return generic message
        return $templates[$service][$package] ?? self::generateGenericMessage($service, $package, $price);
    }

    /**
     * Generate generic message for cases not covered by specific templates
     */
    private static function generateGenericMessage(string $service, string $package, string $price): string
    {
        return "Halo! Saya tertarik dengan layanan {$service} - Paket {$package} ({$price})\n\nSaya ingin berkonsultasi mengenai:\n• Proses dan timeline pengurusan\n• Detail layanan yang disertakan\n• Persyaratan dokumen yang diperlukan\n\nMohon informasinya. Terima kasih! 🙏";
    }

    /**
     * Generate generic consultation WhatsApp URL
     */
    public static function generateConsultationUrl(): string
    {
        $whatsappNumber = Setting::where('key', 'whatsapp_number')->value('value') ?? '6285117120611';
        $message = "Halo! Saya ingin berkonsultasi mengenai layanan legal Urusin Legal.\n\nSaya ingin mendapatkan:\n• Konsultasi gratis sesuai kebutuhan\n• Informasi lengkap tentang layanan\n• Rekomendasi paket yang tepat\n\nMohon dijadwalkan konsultasi. Terima kasih! 🙏";
        
        return "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
    }
    
    /**
     * Generate promotion WhatsApp URL
     */
    public static function generatePromotionUrl(): string
    {
        $whatsappNumber = Setting::where('key', 'whatsapp_number')->value('value') ?? '6285117120611';
        $message = "Halo! Saya tertarik dengan Promo Juli untuk Pembuatan PT.\n\nMohon informasinya. Terima kasih! 🙏";
        
        return "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
    }
}