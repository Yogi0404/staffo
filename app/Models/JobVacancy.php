<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{
    protected $fillable = [
        'department_id',
        'position_id',
        'created_by',
        'title',
        'description',
        'requirements',
        'available_positions',
        'published_at',
        'closing_date',
        'employment_type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'available_positions' => 'integer',
            'published_at' => 'datetime',
            'closing_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}