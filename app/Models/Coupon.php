<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Coupon extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $dates = ['start_at', 'end_at'];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'one_per_user' => 'boolean',
    ];

    /**
     * সম্পর্ক: এই কুপনের সব redemption
     */
    public function redemptions()
    {
        return $this->hasMany(CouponRedemption::class);
    }

    /**
     * কুপন Active এবং মেয়াদোত্তীর্ণ নয় কিনা তা যাচাই
     */
    public function isValid(): bool
    {
        return $this->is_active &&
            (!$this->expires_at || $this->expires_at->isFuture()) &&
            (!$this->usage_limit || $this->used_count < $this->usage_limit);
    }

    /**
     * ডিসকাউন্ট ক্যালকুলেশন
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'percent') {
            return round(($subtotal * ($this->value / 100)), 2);
        }

        return min($subtotal, $this->value); // fixed amount
    }

    /**
     * কুপন কোড দ্বারা সার্চের scope
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }
}
