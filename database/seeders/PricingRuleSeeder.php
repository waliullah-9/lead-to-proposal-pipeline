<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingRule;

class PricingRuleSeeder extends Seeder
{
    public function run()
    {
        $rules = [
            ['feature_keyword' => 'user authentication', 'category' => 'auth', 'base_price' => 150, 'price_per_complexity_unit' => 20],
            ['feature_keyword' => 'payment gateway', 'category' => 'payments', 'base_price' => 400, 'price_per_complexity_unit' => 50],
            ['feature_keyword' => 'admin dashboard', 'category' => 'admin', 'base_price' => 600, 'price_per_complexity_unit' => 40],
            ['feature_keyword' => 'wordpress setup', 'category' => 'cms', 'base_price' => 200, 'price_per_complexity_unit' => 10],
        ];

        foreach ($rules as $rule) {
            PricingRule::create($rule);
        }
    }
}