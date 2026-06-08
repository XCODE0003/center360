<?php

namespace App\Models;

use Database\Factories\ExpertRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpertRequest extends Model
{
    /** @use HasFactory<ExpertRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'academic_degree',
        'expertise_area',
        'email',
        'phone',
        'research_interests',
        'message',
        'status',
        'admin_notes',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }
}
