<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Material extends Model
{
    protected $fillable = [
        'name',
        'size',
        'quantity',
        'unit',
        'punch_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    public function punch(): BelongsTo
    {
        return $this->belongsTo(Punch::class);
    }

    public function status(): HasOne
    {
        return $this->hasOne(MaterialStatus::class);
    }
}
