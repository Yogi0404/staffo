<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkShift extends Model
{
    protected $fillable = [
        'name',
        'code',
        'start_time',
        'end_time',
        'break_duration',
        'late_tolerance',
        'is_overnight',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'break_duration' => 'integer',
            'late_tolerance' => 'integer',
            'is_overnight' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function employeeSchedules(): HasMany
    {
        return $this->hasMany(EmployeeSchedule::class);
    }
}