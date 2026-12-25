<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};

class CandidateProfile extends Model
{
    protected $fillable = ['headline', 'city', 'experience_years', 'education', 'experience'];
    protected $casts = ['education' => 'array', 'experience' => 'array', 'experience_years' => 'integer'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function skills(): BelongsToMany { return $this->belongsToMany(Skill::class, 'candidate_skill'); }
    public function applications(): HasMany { return $this->hasMany(Application::class, 'candidate_id'); }
}
