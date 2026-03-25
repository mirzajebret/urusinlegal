<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create the main Admin User
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@urusinlegal.com',
        ]);

        // New service seeders
        $this->call(ServiceCategorySeeder::class);
        $this->call(ServicePageSeeder::class);
        $this->call(ServicePlanSeeder::class);
        
        // Settings seeder
        $this->call(SettingSeeder::class);
    }
}
