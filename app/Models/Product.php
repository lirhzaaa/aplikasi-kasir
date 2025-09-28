<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
        'image',
    ];

    /**
     * Get the sale details for the product.
     */
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
