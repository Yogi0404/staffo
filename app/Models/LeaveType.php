<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    protected $fillable = [
        'name',
        'code',
        'default_days',
        'is_paid',
        'requires_attachment',
        'deduct_from_balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_days' => 'integer',
            'is_paid' => 'boolean',
            'requires_attachment' => 'boolean',
            'deduct_from_balance' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }
}