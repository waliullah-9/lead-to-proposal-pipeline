<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $fillable = [
        'lead_id', 'pdf_path', 'total_estimate', 'line_items', 'sent_at', 'status',
    ];

    protected $casts = [
        'line_items' => 'array',
        'sent_at' => 'datetime',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}