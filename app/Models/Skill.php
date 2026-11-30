<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'category',
        'level',
        'years_experience',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'years_experience' => 'integer',
            'is_primary' => 'boolean',
        ];
    }
}
