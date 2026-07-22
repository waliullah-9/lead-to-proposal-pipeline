<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    protected $fillable = [
        'feature_keyword', 'category', 'base_price', 'price_per_complexity_unit',
    ];
}