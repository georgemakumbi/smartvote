<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRegistry extends Model
{
    protected $table = 'student_registries';

    protected $fillable = [
        'student_number',
        'full_name',
        'official_email',
        'is_eligible',
    ];

    protected $casts = [
        'is_eligible' => 'boolean',
    ];
}
