<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Image extends Model
{
    protected $fillable = [
        'name',
        'origin_name',
        'extension',
        'mime_type',
        'category',
        'description',
    ];

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }
}
