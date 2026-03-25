<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Services\ServicePlan;

class ServicePlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Plans for PT Perorangan (ServicePage ID 3)
        ServicePlan::create([
            'service_page_id' => 3,
            'name' => 'Paket Dasar PT Perorangan',
            'price' => 999000,
            'features' => ['Sertifikat Pendaftaran', 'Pernyataan Mandiri'],
            'is_highlighted' => false,
        ]);
        ServicePlan::create([
            'service_page_id' => 3,
            'name' => 'Paket Lengkap PT Perorangan',
            'price' => 1500000,
            'features' => ['Sertifikat Pendaftaran', 'Pernyataan Mandiri', 'NIB', 'Sertifikat Standar'],
            'is_highlighted' => true,
        ]);

        // Plans for PT Persekutuan Modal (ServicePage ID 4)
        ServicePlan::create([
            'service_page_id' => 4,
            'name' => 'Paket Dasar PM',
            'price' => 3000000,
            'features' => ['Drafting Akta', 'Pesan Nama PT', 'SK Kemenkumham'],
            'is_highlighted' => false,
        ]);
        ServicePlan::create([
            'service_page_id' => 4,
            'name' => 'Paket Lengkap PM',
            'price' => 5000000,
            'features' => ['Drafting Akta', 'Pesan Nama PT', 'SK Kemenkumham', 'NIB', 'Sertifikat Standar', 'NPWP Badan'],
            'is_highlighted' => true,
        ]);
    }
}
