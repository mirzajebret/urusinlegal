<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timezones = [
            'UTC' => 'UTC (Coordinated Universal Time)',
            'Asia/Jakarta' => 'WIB - Jakarta (GMT+7)',
            'Asia/Makassar' => 'WITA - Makassar (GMT+8)',
            'Asia/Jayapura' => 'WIT - Jayapura (GMT+9)',
            'America/New_York' => 'EST - New York (GMT-5)',
            'America/Los_Angeles' => 'PST - Los Angeles (GMT-8)',
            'Europe/London' => 'GMT - London (GMT+0)',
            'Europe/Berlin' => 'CET - Berlin (GMT+1)',
            'Asia/Tokyo' => 'JST - Tokyo (GMT+9)',
            'Asia/Singapore' => 'SGT - Singapore (GMT+8)',
            'Australia/Sydney' => 'AEDT - Sydney (GMT+11)',
        ];

        $defaultSettings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Urusin Legal',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nama Situs',
                'description' => 'Nama website yang akan ditampilkan di title dan header',
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'site_description',
                'value' => 'Platform layanan hukum terpercaya untuk berbagai kebutuhan legal Anda',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Deskripsi Situs',
                'description' => 'Deskripsi singkat tentang website',
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'site_timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'select',
                'group' => 'general',
                'label' => 'Zona Waktu',
                'description' => 'Zona waktu yang digunakan website',
                'options' => $timezones,
                'is_public' => false,
                'sort_order' => 3,
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@urusinlegal.com',
                'type' => 'email',
                'group' => 'general',
                'label' => 'Email Kontak',
                'description' => 'Email utama untuk kontak',
                'is_public' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'contact_phone',
                'value' => '+62 21 1234 5678',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nomor Telepon',
                'description' => 'Nomor telepon untuk kontak',
                'is_public' => true,
                'sort_order' => 5,
            ],
            [
                'key' => 'contact_address',
                'value' => 'Jakarta, Indonesia',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Alamat',
                'description' => 'Alamat kantor utama',
                'is_public' => true,
                'sort_order' => 6,
            ],

            // Appearance Settings
            [
                'key' => 'site_logo',
                'value' => 'images/logo/urusin-legal-logo.svg',
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Logo Situs',
                'description' => 'Logo utama website (SVG/PNG recommended)',
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'site_logo_white',
                'value' => 'images/logo/urusin-legal-logo-white.svg',
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Logo Putih',
                'description' => 'Logo versi putih untuk background gelap',
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'site_favicon',
                'value' => 'favicon.ico',
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Favicon',
                'description' => 'Icon kecil yang muncul di tab browser',
                'is_public' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'hero_title',
                'value' => 'Solusi Hukum Terpercaya untuk Bisnis Anda',
                'type' => 'text',
                'group' => 'appearance',
                'label' => 'Judul Hero',
                'description' => 'Judul utama di halaman beranda',
                'is_public' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'hero_subtitle',
                'value' => 'Dapatkan layanan hukum profesional dengan proses yang mudah, cepat, dan terpercaya',
                'type' => 'textarea',
                'group' => 'appearance',
                'label' => 'Subjudul Hero',
                'description' => 'Deskripsi di bawah judul hero',
                'is_public' => true,
                'sort_order' => 5,
            ],

            // Content Settings
            [
                'key' => 'posts_per_page',
                'value' => '10',
                'type' => 'number',
                'group' => 'content',
                'label' => 'Artikel per Halaman',
                'description' => 'Jumlah artikel yang ditampilkan per halaman',
                'is_public' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'excerpt_length',
                'value' => '150',
                'type' => 'number',
                'group' => 'content',
                'label' => 'Panjang Excerpt',
                'description' => 'Jumlah karakter maksimal untuk excerpt artikel',
                'is_public' => false,
                'sort_order' => 2,
            ],
            [
                'key' => 'allow_comments',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'content',
                'label' => 'Izinkan Komentar',
                'description' => 'Aktifkan sistem komentar pada artikel',
                'is_public' => false,
                'sort_order' => 3,
            ],

            // SEO Settings
            [
                'key' => 'meta_title',
                'value' => 'Urusin Legal - Platform Layanan Hukum Terpercaya',
                'type' => 'text',
                'group' => 'seo',
                'label' => 'Meta Title Default',
                'description' => 'Judul SEO default untuk halaman',
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'meta_description',
                'value' => 'Platform layanan hukum terpercaya untuk berbagai kebutuhan legal bisnis Anda. Proses mudah, cepat, dan profesional.',
                'type' => 'textarea',
                'group' => 'seo',
                'label' => 'Meta Description Default',
                'description' => 'Deskripsi SEO default untuk halaman',
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'meta_keywords',
                'value' => 'layanan hukum, konsultan hukum, pendirian PT, pendirian CV, hukum bisnis',
                'type' => 'textarea',
                'group' => 'seo',
                'label' => 'Meta Keywords',
                'description' => 'Kata kunci SEO (pisahkan dengan koma)',
                'is_public' => true,
                'sort_order' => 3,
            ],

            // Social Media Settings
            [
                'key' => 'facebook_url',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'URL Facebook',
                'description' => 'Link halaman Facebook resmi',
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'twitter_url',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'URL Twitter',
                'description' => 'Link akun Twitter resmi',
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'instagram_url',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'URL Instagram',
                'description' => 'Link akun Instagram resmi',
                'is_public' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'linkedin_url',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'URL LinkedIn',
                'description' => 'Link halaman LinkedIn resmi',
                'is_public' => true,
                'sort_order' => 4,
            ],

            // System Settings
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'label' => 'Mode Maintenance',
                'description' => 'Aktifkan untuk menutup sementara website',
                'is_public' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'cache_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'system',
                'label' => 'Cache Aktif',
                'description' => 'Aktifkan sistem caching untuk performa',
                'is_public' => false,
                'sort_order' => 2,
            ],
            [
                'key' => 'debug_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'label' => 'Mode Debug',
                'description' => 'Aktifkan untuk debugging (hanya untuk development)',
                'is_public' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
