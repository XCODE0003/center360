<?php

namespace App\Models;

use Database\Factories\InvestorRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorRequest extends Model
{
    /** @use HasFactory<InvestorRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'investment_amount',
        'message',
        'status',
        'admin_notes',
        'contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'investment_amount' => 'decimal:2',
            'contacted_at' => 'datetime',
        ];
    }
}
