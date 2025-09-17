<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Costum extends Model
{
    //
    protected $guarded = [];

    //
    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }
}
