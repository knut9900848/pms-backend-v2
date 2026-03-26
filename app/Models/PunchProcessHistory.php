<?php

namespace App\Models;

use App\Enums\PunchProcess;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PunchProcessHistory extends Model
{
    protected $fillable = [
        'process',
        'user_id',
        'punch_id',
    ];

    protected function casts(): array
    {
        return [
            'process' => PunchProcess::class,
        ];
    }

    public function punch(): BelongsTo
    {
        return $this->belongsTo(Punch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
