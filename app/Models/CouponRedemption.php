<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'coupon_id',
        'user_id',
        'order_id',
        'discount_amount',
    ];

    /**
     * সম্পর্ক: কোন কুপনের সাথে যুক্ত
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * সম্পর্ক: কোন ইউজারের সাথে যুক্ত
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * সম্পর্ক: কোন অর্ডারের সাথে যুক্ত
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
