<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\PricingRule;
use Illuminate\Support\Str;

class EstimationEngine
{
    public function estimate(Lead $lead): array
    {
        $rules = PricingRule::all();
        $lineItems = [];

        foreach ($lead->features as $feature) {
            $matchedRule = $this->matchRule($feature, $rules);

            if ($matchedRule) {
                $price = $matchedRule->base_price;
                $lineItems[] = [
                    'item' => ucfirst($feature),
                    'price' => round($price, 2),
                ];
            } else {
                // Unmatched feature — flag with a default estimate for manual review
                $lineItems[] = [
                    'item' => ucfirst($feature) . ' (needs manual review)',
                    'price' => 100.00,
                ];
            }
        }

        // Timeline rush premium
        if ($lead->timeline_weeks && $lead->timeline_weeks <= 2) {
            $subtotal = collect($lineItems)->sum('price');
            $lineItems[] = [
                'item' => 'Rush delivery premium (< 2 weeks)',
                'price' => round($subtotal * 0.20, 2),
            ];
        }

        return $lineItems;
    }

    protected function matchRule(string $feature, $rules)
    {
        $featureLower = Str::lower($feature);

        foreach ($rules as $rule) {
            if (Str::contains($featureLower, Str::lower($rule->feature_keyword))) {
                return $rule;
            }
        }

        return null;
    }
}