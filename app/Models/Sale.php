<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'sale_date',
        'total_price',
        'total_amount', // Tambahkan ini
        'paid_amount',
        'change_amount',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'total_price' => 'integer',
        'paid_amount' => 'integer',
        'change_amount' => 'integer',
    ];

    /**
     * Set the total price attribute.
     */
    public function setTotalPriceAttribute($value)
    {
        $this->attributes['total_price'] = min((int)$value, PHP_INT_MAX / 2);
    }

    /**
     * Set the paid amount attribute.
     */
    public function setPaidAmountAttribute($value)
    {
        $this->attributes['paid_amount'] = min((int)$value, PHP_INT_MAX / 2);
    }

    /**
     * Set the change amount attribute.
     */
    public function setChangeAmountAttribute($value)
    {
        $this->attributes['change_amount'] = min((int)$value, PHP_INT_MAX / 2);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function getTotalPriceAttribute($value)
    {
        if ($value !== null) {
            return $value;
        }

        $possibleAttributes = ['total_amount', 'amount', 'grand_total'];

        foreach ($possibleAttributes as $attr) {
            if (array_key_exists($attr, $this->attributes) && $this->attributes[$attr] !== null) {
                return $this->attributes[$attr];
            }
        }

        return 0;
    }

    protected static function booted()
    {
        static::creating(function ($sale) {
            if (is_null($sale->sale_date)) {
                $sale->sale_date = now();
            }
        });
    }
}
