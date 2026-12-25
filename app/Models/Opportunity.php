<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};

class Opportunity extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'description', 'type', 'city', 'status', 'deadline'];
    protected $casts = ['deadline' => 'date'];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function skills(): BelongsToMany { return $this->belongsToMany(Skill::class); }
    public function applications(): HasMany { return $this->hasMany(Application::class); }
    public function scopeActive(Builder $q): Builder { return $q->where('status', 'active'); }
    public function scopeForCompany(Builder $q, int $id): Builder { return $q->where('company_id', $id); }
}
