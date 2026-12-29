<?php

namespace App\Models;

use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    public const TYPES = ['Single', 'Double', 'Deluxe'];

    public const STATUSES = ['available', 'maintenance'];

    protected $fillable = ['room_number', 'type', 'price_per_night', 'status'];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Confirmed bookings where the guest is staying tonight.
     */
    public function currentBookings(): HasMany
    {
        return $this->bookings()
            ->confirmed()
            ->where('check_in', '<=', today()->toDateString())
            ->where('check_out', '>', today()->toDateString());
    }

    /**
     * Rooms that can be booked for the whole period.
     * Pass a booking id to ignore that booking (used when editing it).
     */
    public function scopeAvailableBetween(Builder $query, string $checkIn, string $checkOut, ?int $ignoreBookingId = null): void
    {
        $query->where('status', 'available')
            ->whereDoesntHave('bookings', function (Builder $bookings) use ($checkIn, $checkOut, $ignoreBookingId) {
                $bookings->confirmed()
                    ->overlapping($checkIn, $checkOut)
                    ->when($ignoreBookingId, fn (Builder $q) => $q->where('id', '!=', $ignoreBookingId));
            });
    }

    public function isAvailableBetween(string $checkIn, string $checkOut, ?int $ignoreBookingId = null): bool
    {
        return self::whereKey($this->id)
            ->availableBetween($checkIn, $checkOut, $ignoreBookingId)
            ->exists();
    }

    /**
     * Status shown to the admin: available, occupied or maintenance.
     */
    public function displayStatus(): string
    {
        if ($this->status === 'maintenance') {
            return 'maintenance';
        }

        return $this->currentBookings->isNotEmpty() ? 'occupied' : 'available';
    }
}
