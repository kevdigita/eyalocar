<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'guide_user',
        'guide_firstname',
        'guide_lastname',
        'guide_photo',
        'guide_gender',
        'guide_age',
        'guide_nationality',
        'guide_country',
        'guide_email',
        'guide_whatsapp',
        'guide_languages',
        'guide_bio',
        'guide_experience_years',
        'guide_specialties',
        'guide_has_certification',
        'guide_certification_file',
        'guide_cities',
        'guide_tourist_sites',
        'guide_services',
        'guide_rate',
        'guide_availability',
        'guide_status',
    ];

    protected $casts = [
        'guide_languages' => 'array',
        'guide_specialties' => 'array',
        'guide_cities' => 'array',
        'guide_tourist_sites' => 'array',
        'guide_services' => 'array',
        'guide_has_certification' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guide_user');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(GuideReview::class);
    }

    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating'), 1) ?? 0;
    }

    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }
}
