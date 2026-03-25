<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Services\ServicePage;
use Illuminate\Support\Str;

class ServicePageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryId = 1; // Assuming 'Pendirian Badan Usaha' is ID 1

        // Parent Pages
        $pendirianPerusahaan = ServicePage::create([
            'service_category_id' => $categoryId,
            'title' => 'Pendirian Perusahaan',
            'slug' => 'pendirian-perusahaan',
            'hero_title' => 'Layanan Pendirian Perusahaan',
            'hero_description' => 'Kami menyediakan berbagai layanan pendirian perusahaan untuk membantu Anda memulai bisnis.',
        ]);

        $pt = ServicePage::create([
            'service_category_id' => $categoryId,
            'parent_id' => $pendirianPerusahaan->id,
            'title' => 'Pendirian PT (Perseroan Terbatas)',
            'slug' => 'pt',
            'hero_title' => 'Pilih Jenis PT Anda',
            'hero_description' => 'Kami melayani pendirian PT untuk perorangan maupun persekutuan modal.',
        ]);

        // Child pages that will have plans
        ServicePage::create([
            'service_category_id' => $categoryId,
            'parent_id' => $pt->id,
            'title' => 'PT Perorangan',
            'slug' => 'pt-perorangan',
            'long_description' => 'Deskripsi lengkap tentang PT Perorangan...',
        ]);

        ServicePage::create([
            'service_category_id' => $categoryId,
            'parent_id' => $pt->id,
            'title' => 'PT Persekutuan Modal',
            'slug' => 'pt-persekutuan-modal',
            'long_description' => 'Deskripsi lengkap tentang PT Persekutuan Modal...',
        ]);

        ServicePage::create([
            'service_category_id' => $categoryId,
            'parent_id' => $pendirianPerusahaan->id,
            'title' => 'Pendirian CV (Persekutuan Komanditer)',
            'slug' => 'cv',
            'long_description' => 'Deskripsi lengkap tentang CV...',
        ]);
        
        // ... Add other pages like Firma, Yayasan, etc. here
    }
}
