<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Reservation;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create(Reservation $reservation)
    {
        $this->authorize('create', [Feedback::class, $reservation]);

        return view('guest.feedback.create', [
            'reservation' => $reservation->load('room'),
        ]);
    }

    public function store(Request $request, Reservation $reservation)
    {
        $this->authorize('create', [Feedback::class, $reservation]);

        $data = $request->validate([
            'rating'      => ['required','integer','min:1','max:5'],
            'recommend'   => ['required','boolean'],
            'cleanliness' => ['nullable','integer','between:1,5'],
            'staff'       => ['nullable','integer','between:1,5'],
            'comfort'     => ['nullable','integer','between:1,5'],
            'comments'    => ['nullable','string','max:2000'],
        ]);

        $data['reservation_id'] = $reservation->id;

        Feedback::create($data);

        return redirect()
            ->route('guest.reservations.show', $reservation)
            ->with('success', 'Thanks for your feedback!');
    }
}
