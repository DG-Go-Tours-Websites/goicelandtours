<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = [];

    /** Cards and pages show the cover photo, so load the gallery with every package. */
    protected $with = ['images'];
    protected $casts = [
        'highlights' => 'array', 'itinerary' => 'array', 'inclusions' => 'array',
        'exclusions' => 'array', 'faqs' => 'array', 'extra_sections' => 'array',
        'is_published' => 'boolean', 'is_featured' => 'boolean', 'noindex' => 'boolean',
        'price_from' => 'float', 'price_was' => 'float',
    ];

    /** The crossed-out price, only when it really is higher than the current one; otherwise there is no saving to show. */
    public function getOldPriceAttribute(): ?float
    {
        return $this->price_was && $this->price_from && $this->price_was > $this->price_from ? $this->price_was : null;
    }

    public function tourType() { return $this->belongsTo(TourType::class); }
    public function destination() { return $this->belongsTo(Destination::class); }
    /** First gallery photo (never an itinerary map): used as the card and hero cover. */
    public function getCoverAttribute(): ?PackageImage
    {
        return $this->images->firstWhere('kind', 'photo');
    }

    public function getMapsAttribute()
    {
        return $this->images->where('kind', 'map')->values();
    }

    public function images() { return $this->hasMany(PackageImage::class)->orderBy('sort_order'); }
    public function scopePublished($q) { return $q->where('is_published', true)->orderBy('sort_order'); }
    public function getRouteKeyName(): string { return 'slug'; }

    /** Photo key (config/photos.php) chosen from the title, falling back to the tour type. */
    public function getPhotoKeyAttribute(): string
    {
        $title = strtolower($this->title);
        foreach (config("photos.keywords") as $word => $key) {
            if (str_contains($title, $word)) {
                return $key;
            }
        }
        return config("photos.tour_types.".$this->tourType?->slug, config("photos.default"));
    }
}
