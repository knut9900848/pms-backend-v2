<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PunchScopeItem extends Model
{
    protected $table = 'punch_scopes';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'punch_id',
    ];

    public function punch(): BelongsTo
    {
        return $this->belongsTo(Punch::class);
    }
}
