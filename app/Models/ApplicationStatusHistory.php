<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};

class ApplicationStatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['from_status', 'to_status', 'changed_by', 'note'];

    public function application(): BelongsTo { return $this->belongsTo(Application::class); }
}
