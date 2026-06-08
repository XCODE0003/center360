<?php

namespace App\Models;

use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'target_audience',
        'included_items',
        'pricing',
        'start_date',
        'available_slots',
        'duration_months',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'included_items' => 'array',
            'pricing' => 'array',
            'start_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function enrollments()
    {
        return $this->hasMany(ParticipantEnrollment::class);
    }
}
