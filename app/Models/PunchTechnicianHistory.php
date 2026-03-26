<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PunchTechnicianHistory extends Model
{
    protected $fillable = [
        'action',
        'punch_id',
        'technician_id',
        'performed_by',
    ];

    public function punch(): BelongsTo
    {
        return $this->belongsTo(Punch::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
