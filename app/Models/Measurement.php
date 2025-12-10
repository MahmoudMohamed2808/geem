<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Measurement extends Model
{
    protected $fillable = [
        'member_id',
        'weight',
        'height',
        'bmi',
        'body_fat_percentage',
        'muscle_mass',
        'notes',
        'measured_at',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'bmi' => 'decimal:2',
        'body_fat_percentage' => 'decimal:2',
        'muscle_mass' => 'decimal:2',
        'measured_at' => 'date',
    ];

    /**
     * Boot the model
     */
    protected static function booted(): void
    {
        static::saving(function ($measurement) {
            if ($measurement->weight && $measurement->height) {
                $measurement->calculateBMI();
            }
        });
    }

    /**
     * Get the member that owns the measurement
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Calculate BMI automatically
     */
    public function calculateBMI(): void
    {
        if ($this->weight && $this->height) {
            // BMI = weight (kg) / (height (m))^2
            $heightInMeters = $this->height / 100;
            $this->bmi = round($this->weight / ($heightInMeters * $heightInMeters), 2);
        }
    }

    /**
     * Get BMI category
     */
    public function getBmiCategoryAttribute(): string
    {
        if (!$this->bmi) {
            return 'Unknown';
        }

        return match (true) {
            $this->bmi < 18.5 => 'Underweight',
            $this->bmi < 25 => 'Normal',
            $this->bmi < 30 => 'Overweight',
            default => 'Obese',
        };
    }

    /**
     * Scope to order by measurement date
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('measured_at', 'desc');
    }
}
