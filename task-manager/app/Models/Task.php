<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    protected $fillable = ['project_id', 'tille', 'description', 'status'];

    public function getTitleAttribute(): ?string
    {
        return $this->attributes['tille'] ?? null;
    }

    public function setTitleAttribute($value): void
    {
        $this->attributes['tille'] = $value;
    }

    public function project() {
        return $this->belongsTo(Project::class);
    }   
} 
