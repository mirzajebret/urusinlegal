<?php

declare(strict_types=1);

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_page_id',
        'name',
        'price',
        'original_price',
        'features',
        'is_highlighted',
        'cta_text',
        'cta_url',
    ];

    protected $casts = [
        'features' => 'array',
        'is_highlighted' => 'boolean',
    ];

    public function servicePage(): BelongsTo
    {
        return $this->belongsTo(ServicePage::class);
    }

    public function setFeaturesAttribute($value): void
    {
        $this->attributes['features'] = is_array($value) ? json_encode($value) : json_encode([]);
    }

    public function getFeaturesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }
} 