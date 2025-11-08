<?php
// app/Http/Controllers/Admin/PaymentController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $data = $request->validate([
            'amount'    => ['required','numeric','min:0.01'],
            'method'    => ['required','in:cash,card,bank,gcash,online,other'],
            'reference' => ['nullable','string','max:191'],
            'notes'     => ['nullable','string','max:500'],
            'posted_at' => ['required','date'],
        ]);

        // Optional: prevent overpayment when total_price is known
        if (!is_null($reservation->total_price)) {
            $newTotalPaid = (float) $reservation->paid_amount + (float) $data['amount'];
            if ($newTotalPaid - (float) $reservation->total_price > 0.009) {
                return back()->with('error', 'Amount exceeds outstanding balance.')->withInput();
            }
        }

        $data['posted_at']      = Carbon::parse($data['posted_at'], 'Asia/Manila');
        $data['reservation_id'] = $reservation->id;

        Payment::create($data);

        return back()->with('success', 'Payment recorded.');
    }

    public function destroy(Reservation $reservation, Payment $payment)
    {
        $this->authorize('update', $reservation);

        // safety: only allow delete if payment belongs to reservation
        if ($payment->reservation_id !== $reservation->id) {
            abort(404);
        }

        $payment->delete();

        return back()->with('success', 'Payment removed.');
    }
}
