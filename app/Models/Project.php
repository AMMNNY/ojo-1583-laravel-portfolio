<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    public const STATUSES = ['Planned', 'In progress', 'Complete'];

    protected $fillable = ['title', 'description', 'status'];

    public function developer(): BelongsTo
    {
        return $this->belongsTo(Developer::class);
    }
}
