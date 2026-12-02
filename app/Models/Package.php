<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = [];
    protected $casts = [
        'highlights' => 'array', 'itinerary' => 'array', 'inclusions' => 'array',
        'exclusions' => 'array', 'faqs' => 'array',
        'is_published' => 'boolean', 'is_featured' => 'boolean', 'noindex' => 'boolean',
        'price_from' => 'float', 'price_was' => 'float',
    ];

    public function tourType() { return $this->belongsTo(TourType::class); }
    public function destination() { return $this->belongsTo(Destination::class); }
    public function images() { return $this->hasMany(PackageImage::class)->orderBy('sort_order'); }
    public function scopePublished($q) { return $q->where('is_published', true)->orderBy('sort_order'); }
    public function getRouteKeyName(): string { return 'slug'; }
}
