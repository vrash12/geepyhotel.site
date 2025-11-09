<?php

namespace App\Policies;

use App\Models\Feedback;
use App\Models\Reservation;
use App\Models\User;

class FeedbackPolicy
{
    /**
     * A guest may create feedback only for:
     * - their own reservation
     * - that is already checked_out
     * - and only if no feedback exists yet.
     */
    public function create(User $user, Reservation $reservation): bool
    {
        return $reservation->user_id === $user->id
            && $reservation->status === 'checked_out'
            && !$reservation->feedback()->exists();
    }

    /**
     * Guests can view their own feedback; staff can view any.
     */
    public function view(User $user, Feedback $feedback): bool
    {
        return in_array($user->role, ['receptionist','admin'], true)
            || $feedback->reservation->user_id === $user->id;
    }

    /**
     * Staff can list all feedback.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['receptionist','admin'], true);
    }
}
