<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use Carbon\CarbonInterface;

class BookingService
{
    public function isAvailable(Room $room, CarbonInterface $checkIn, CarbonInterface $checkOut, ?int $ignoreBookingId = null): bool
    {
        $booked = Booking::query()
            ->where('room_id', $room->id)
            ->active()
            ->where('check_in', '<', $checkOut->toDateString())
            ->where('check_out', '>', $checkIn->toDateString())
            ->when($ignoreBookingId, fn ($query) => $query->whereKeyNot($ignoreBookingId))
            ->count();

        return $booked < $room->total_units;
    }

    /**
     * @return array{nights: int, total_price: int}
     */
    public function quote(Room $room, CarbonInterface $checkIn, CarbonInterface $checkOut): array
    {
        $nights = max(1, (int) $checkIn->diffInDays($checkOut));

        return [
            'nights' => $nights,
            'total_price' => $nights * $room->price_per_night,
        ];
    }
}
