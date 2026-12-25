<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};

class Application extends Model
{
    protected $fillable = ['cover_letter'];

    public function opportunity(): BelongsTo { return $this->belongsTo(Opportunity::class); }
    public function candidate(): BelongsTo { return $this->belongsTo(CandidateProfile::class, 'candidate_id'); }
    public function histories(): HasMany { return $this->hasMany(ApplicationStatusHistory::class); }
}
