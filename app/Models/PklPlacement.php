<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PklPlacement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pkl_location_id',
        'pembimbing_name',
        'start_date',
        'end_date',
        'check_in_time',
        'check_out_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(PklLocation::class, 'pkl_location_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'pkl_placement_id');
    }

    public function scopeActiveOn(Builder $query, string $date): Builder
    {
        return $query->where('status', 'active')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
    }
}