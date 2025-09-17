<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Series extends Model
{
    //
    protected $guarded = [];

    //
    public function character(): HasMany
    {
        return $this->hasMany(Character::class);
    }

    public function costum(): HasMany
    {
        return $this->hasMany(Costum::class);
    }
}
