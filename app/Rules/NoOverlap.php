<?php

namespace App\Rules;

use App\Models\Reservation;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;

class NoOverlap implements ValidationRule
{
    public function __construct(
        protected int $roomId,
        protected string $checkIn,
        protected string $checkOut,
        protected ?int $ignoreReservationId = null
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $in  = Carbon::parse($this->checkIn)->toDateString();
        $out = Carbon::parse($this->checkOut)->toDateString();

        $exists = Reservation::where('room_id', $this->roomId)
            ->when($this->ignoreReservationId, fn($q)=>$q->where('id','!=',$this->ignoreReservationId))
            ->where('status','!=','cancelled')
            ->where(function ($q) use ($in, $out) {
                // overlap: existing.check_in < new.check_out AND existing.check_out > new.check_in
                $q->where('check_in','<',$out)->where('check_out','>',$in);
            })
            ->exists();

        if ($exists) {
            $fail('Selected room is already booked for that date range.');
        }
    }
}
