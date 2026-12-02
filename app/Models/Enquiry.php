<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    /** Explicit fillable list: the public form can never set status, GHL or evidence fields directly. */
    protected $guarded = ['id'];
    protected $casts = [
        'quiz_answers' => 'array', 'tracking_first' => 'array', 'tracking_last' => 'array',
        'consent_given' => 'boolean', 'consent_at' => 'datetime', 'ghl_synced_at' => 'datetime',
    ];
    public function package() { return $this->belongsTo(Package::class); }
    public function getFullNameAttribute(): string { return trim($this->first_name.' '.$this->last_name); }
}
