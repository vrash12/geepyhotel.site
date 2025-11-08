<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    protected function isStaff(User $user): bool
    {
        return in_array($user->role, ['admin', 'receptionist'], true);
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $this->isStaff($user) || $reservation->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->isStaff($user) || $user->role === 'guest';
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $this->isStaff($user) || $reservation->user_id === $user->id;
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $this->isStaff($user) || $reservation->user_id === $user->id;
    }
}
