<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add WhatsApp number setting to the settings table
        \App\Models\Setting::create([
            'key' => 'whatsapp_number',
            'value' => '6281234567890', // Default example number
            'type' => 'text',
            'group' => 'contact',
            'label' => 'Nomor WhatsApp',
            'description' => 'Nomor WhatsApp untuk konsultasi (format: 62xxxxxxxxxx)',
            'is_public' => true,
            'sort_order' => 10,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \App\Models\Setting::where('key', 'whatsapp_number')->delete();
    }
};
