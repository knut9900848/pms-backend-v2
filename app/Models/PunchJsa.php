<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PunchJsa extends Model
{
    protected $fillable = [
        'punch_id',
        'jsa_no',
        'submitted_by',
        'reviewed_by',
        'approved_by',
        'job_description',
        'location',
        'date',
        'ppe',
        'steps',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'ppe' => 'array',
            'steps' => 'array',
        ];
    }

    public function punch(): BelongsTo
    {
        return $this->belongsTo(Punch::class);
    }
}
