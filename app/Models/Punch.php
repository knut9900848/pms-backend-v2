<?php

namespace App\Models;

use App\Enums\PunchProcess;
use App\Enums\PunchStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Punch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'number',
        'tag_no',
        'grade',
        'client_id',
        'project_id',
        'sub_project_id',
        'type',
        'discipline',
        'ref_no',
        'priority',
        'issued_date',
        'target_date',
        'closed_date',
        'issued_by',
        'estimated_mh',
        'client_comment',
        'vendor_comment',
        'description',
        'working_summary',
        'status',
        'process',
        'sys_no',
    ];

    protected function casts(): array
    {
        return [
            'status' => PunchStatus::class,
            'process' => PunchProcess::class,
            'priority' => 'integer',
            'estimated_mh' => 'decimal:2',
            'issued_date' => 'date',
            'target_date' => 'date',
            'closed_date' => 'date',
        ];
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function subProject(): BelongsTo
    {
        return $this->belongsTo(SubProject::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(PunchStatusHistory::class);
    }

    public function processHistories(): HasMany
    {
        return $this->hasMany(PunchProcessHistory::class);
    }

    public function scopes(): HasMany
    {
        return $this->hasMany(PunchScopeItem::class);
    }

    public function technicianHistories(): HasMany
    {
        return $this->hasMany(PunchTechnicianHistory::class);
    }

    public function jsa(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(PunchJsa::class);
    }
}
