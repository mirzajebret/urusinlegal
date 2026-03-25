<?php

declare(strict_types=1);

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ServicePage extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_category_id',
        'parent_id',
        'title',
        'slug',
        'hero_title',
        'hero_description',
        'image_url',
        'long_description',
        'faq',
    ];

    protected $casts = [
        'faq' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ServicePage::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ServicePage::class, 'parent_id');
    }

    public function plans(): HasMany
    {
        return $this->hasMany(ServicePlan::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(Requirement::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        static::updating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }
} 