<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends Model
{
    protected $fillable = [
        'name',
        'dean_full_name',
    ];

    public function directions(): HasMany
    {
        return $this->hasMany(Direction::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }
}
