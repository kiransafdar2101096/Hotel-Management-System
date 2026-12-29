<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = ['guest_id', 'room_id', 'check_in', 'check_out', 'total_price', 'status'];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function scopeConfirmed(Builder $query): void
    {
        $query->where('status', 'confirmed');
    }

    /**
     * Two stays overlap when each one starts before the other one ends.
     * A new guest may check in on the day the previous guest checks out.
     */
    public function scopeOverlapping(Builder $query, string $checkIn, string $checkOut): void
    {
        $query->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn);
    }

    public function nights(): int
    {
        return (int) round($this->check_in->diffInDays($this->check_out));
    }

    /**
     * Only confirmed bookings that have not ended can be edited or cancelled.
     */
    public function canBeChanged(): bool
    {
        return $this->status === 'confirmed' && $this->check_out->isAfter(today());
    }

    /**
     * Status shown to the admin: confirmed, completed or cancelled.
     */
    public function displayStatus(): string
    {
        if ($this->status === 'confirmed' && ! $this->canBeChanged()) {
            return 'completed';
        }

        return $this->status;
    }
}
