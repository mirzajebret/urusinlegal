<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Services\ServiceCategory;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ServiceCategory::create([
            'name' => 'Pendirian Badan Usaha',
            'slug' => Str::slug('Pendirian Badan Usaha'),
            'description' => 'Layanan lengkap untuk membantu Anda mendirikan berbagai jenis badan usaha di Indonesia, mulai dari PT, CV, hingga Firma, sesuai dengan peraturan yang berlaku.',
        ]);
    }
}
