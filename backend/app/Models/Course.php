<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedCurriculum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use ProtectsPublishedCurriculum;

    protected $fillable = ['program_version_id', 'name', 'description', 'position'];

    public function programVersion(): BelongsTo
    {
        return $this->belongsTo(ProgramVersion::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('position');
    }
}
