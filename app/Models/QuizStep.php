<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizStep extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];
    public function options() { return $this->hasMany(QuizOption::class)->where('is_active', true)->orderBy('sort_order'); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order'); }
}
