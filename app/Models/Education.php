<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'school', 'major', 'start_year', 'end_year', 'description', 'is_current', 'sort_order',
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];
}
