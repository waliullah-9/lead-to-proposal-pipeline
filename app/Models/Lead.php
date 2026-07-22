<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name', 'email', 'company', 'project_type', 'features',
        'tech_stack', 'timeline_weeks', 'budget_range', 'status', 'raw_conversation',
    ];

    protected $casts = [
        'features' => 'array',
        'raw_conversation' => 'array',
    ];

    public function proposal()
    {
        return $this->hasOne(Proposal::class);
    }
}