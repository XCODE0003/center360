<?php

namespace App\Models;

use Database\Factories\ParticipantEnrollmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantEnrollment extends Model
{
    /** @use HasFactory<ParticipantEnrollmentFactory> */
    use HasFactory;

    protected $fillable = [
        'program_id',
        'name',
        'email',
        'phone',
        'selected_tier',
        'paid_amount',
        'payment_status',
        'enrollment_status',
        'notes',
        'admin_notes',
        'enrolled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_amount' => 'decimal:2',
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
