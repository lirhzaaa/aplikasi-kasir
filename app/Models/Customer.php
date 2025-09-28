<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function memberPoint()
    {
        return $this->hasOne(MemberPoint::class);
    }
    
    /**
     * Get customer's current points
     */
    public function getPointsAttribute()
    {
        return $this->memberPoint ? $this->memberPoint->points : 0;
    }
}