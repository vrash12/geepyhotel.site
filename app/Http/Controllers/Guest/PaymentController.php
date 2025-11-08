<?php
// app/Http/Controllers/Guest/PaymentController.php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Reservation $reservation)
    {
        // Only the owner (or staff) can add a payment to a reservation
        $this->authorize('update', $reservation);

        // Limit guest-allowed methods (no 'cash'/'card' since those are front-desk)
        $data = $request->validate([
            'amount'    => ['required','numeric','min:0.01'],
            'method'    => ['required','in:gcash,bank,online,other'],
            'reference' => ['nullable','string','max:191'],
            'notes'     => ['nullable','string','max:500'],
            'posted_at' => ['required','date'],
        ]);

        // Optional: prevent overpayment if total_price is known
        if (!is_null($reservation->total_price)) {
            $newTotalPaid = (float) $reservation->paid_amount + (float) $data['amount'];
            if ($newTotalPaid - (float) $reservation->total_price > 0.009) {
                return back()->with('error', 'Amount exceeds outstanding balance.')->withInput();
            }
        }

        $data['posted_at']      = Carbon::parse($data['posted_at'], 'Asia/Manila');
        $data['reservation_id'] = $reservation->id;

        Payment::create($data);

        return back()->with('success', 'Payment submitted. Thank you!');
    }
}
