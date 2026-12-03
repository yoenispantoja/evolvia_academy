<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProgram extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'status', 'is_demo', 'created_by'];

    protected $casts = ['is_demo' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (TrainingProgram $program): void {
            $program->created_by ??= auth()->id();
        });
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ProgramVersion::class)->orderByDesc('version');
    }
}
