<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};

class Company extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'city', 'website'];
    protected $casts = ['verified_at' => 'datetime'];

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function opportunities(): HasMany { return $this->hasMany(Opportunity::class); }
}
