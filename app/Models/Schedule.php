<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_id',
        'date',
        'start_time',
        'end_time',
        'price',
        'status',
        'notes',
    ];

    protected $casts = [
        'date'  => 'date',
        'price' => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────────

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeByDate($query, string $date)
    {
        return $query->where('date', $date);
    }

    public function scopeByField($query, int $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    // ─── Helpers ─────────────────────────────────────────────────────

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function markAsBooked(): void
    {
        $this->update(['status' => 'booked']);
    }

    public function markAsAvailable(): void
    {
        $this->update(['status' => 'available']);
    }
}
