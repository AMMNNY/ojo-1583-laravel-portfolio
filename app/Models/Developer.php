<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Developer extends Model
{
    protected $fillable = ['name', 'job_title', 'skills'];
    protected $casts = ['skills' => 'array'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
