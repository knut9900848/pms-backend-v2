<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MaterialStatus extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'step',
        'estimated_delivery_date',
        'ship_address',
        'shipper',
        'receiver',
        'related_document',
        'description',
        'material_id',
    ];

    protected function casts(): array
    {
        return [
            'step' => 'integer',
            'estimated_delivery_date' => 'date',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

}
