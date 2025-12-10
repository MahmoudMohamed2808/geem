<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'member_id',
        'title',
        'description',
        'scheduled_at',
        'duration',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'duration' => 'integer',
        'status' => AppointmentStatus::class,
    ];

    /**
     * Get the member that owns the appointment
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Scope for upcoming appointments
     */
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>=', now())
                     ->where('status', 'scheduled')
                     ->orderBy('scheduled_at');
    }

    /**
     * Scope for past appointments
     */
    public function scopePast($query)
    {
        return $query->where('scheduled_at', '<', now())
                     ->orderBy('scheduled_at', 'desc');
    }

    /**
     * Scope for today's appointments
     */
    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_at', today())
                     ->orderBy('scheduled_at');
    }

    /**
     * Mark appointment as completed
     */
    public function markAsCompleted(): void
    {
        $this->update(['status' => AppointmentStatus::COMPLETED]);
    }

    /**
     * Mark appointment as cancelled
     */
    public function markAsCancelled(): void
    {
        $this->update(['status' => AppointmentStatus::CANCELLED]);
    }

    /**
     * Mark appointment as no show
     */
    public function markAsNoShow(): void
    {
        $this->update(['status' => AppointmentStatus::NO_SHOW]);
    }

    /**
     * Validation rules
     */
    public static function validationRules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'duration' => 'required|integer|min:1',
            'status' => 'required|in:scheduled,completed,cancelled,no_show',
            'notes' => 'nullable|string',
        ];
    }
}
