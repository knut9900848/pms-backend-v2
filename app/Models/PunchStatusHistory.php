<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PunchStatusHistory extends Model
{
    protected $fillable = [
        'status',
        'user_id',
        'punch_id',
    ];

    public function punch(): BelongsTo
    {
        return $this->belongsTo(Punch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
