<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'value',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * সম্পর্ক: অফার কোন প্রোডাক্টে প্রযোজ্য
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * চেক করো অফার Active কিনা
     */
    public function isValid(): bool
    {
        return $this->is_active &&
            (!$this->start_at || $this->start_at->isPast()) &&
            (!$this->end_at || $this->end_at->isFuture());
    }

    /**
     * ডিসকাউন্ট ক্যালকুলেশন
     */
    public function calculateDiscount(float $price): float
    {
        if ($this->type === 'percent') {
            return round(($price * ($this->value / 100)), 2);
        }

        return min($price, $this->value); // fixed amount
    }

    /**
     * Scope for active offers
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_at')->orWhere('start_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_at')->orWhere('end_at', '>=', now());
            });
    }
}
