<?php
// app/Http/Controllers/Guest/ReservationController.php
/** Guest reservation flow; pricing via RateEngine, NoOverlap validation, optional payment, and policies. */

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Payment;
use App\Rules\NoOverlap;
use App\Support\RateEngine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /** List the authenticated guest's reservations. */
    public function index()
    {
        $reservations = Reservation::query()
            ->with(['room'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('guest.reservations.index', compact('reservations'));
    }

    /** Show create form. Accepts optional ?room_id to preselect a room. */
    public function create(Request $request)
    {
        $this->authorize('create', Reservation::class);

        $rooms = Room::query()->orderBy('number')->get();
        $selectedRoomId = (int) $request->query('room_id', 0);

        return view('guest.reservations.create', compact('rooms', 'selectedRoomId'));
    }

    /** Store a new reservation with RateEngine pricing and overlap validation. Optionally records a payment. */
    public function store(Request $request)
    {
        $this->authorize('create', Reservation::class);

        $validated = $request->validate([
            'room_id'      => ['required','exists:rooms,id'],
            'check_in'     => ['required','date'],
            'check_out'    => ['required','date','after:check_in'],
            'guests_count' => ['required','integer','min:1'],
            'notes'        => ['nullable','string','max:1000'],
            // Payment fields are validated conditionally below
        ]);

        // Validate overlap AFTER basic date rules pass
        $request->validate([
            'check_in' => [new NoOverlap(
                $validated['room_id'],
                $validated['check_in'],
                $validated['check_out']
            )],
        ]);

        $room   = Room::findOrFail($validated['room_id']);
        $nights = Carbon::parse($validated['check_in'])->diffInDays(Carbon::parse($validated['check_out']));
        if ($nights < 1) {
            return back()->withInput()->with('error', 'Check-out must be at least 1 day after check-in.');
        }

        // Quote using the RateEngine: override → seasonal → base
        try {
            $quote = RateEngine::quote($room, $validated['check_in'], $validated['check_out']);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Optional payment validation
        $payNow = $request->boolean('pay_now');
        $payData = null;
        if ($payNow) {
            $payData = $request->validate([
                'pay_amount'    => ['required','numeric','min:0.01'],
                'pay_method'    => ['required','in:cash,card,bank,gcash,online,other'],
                'pay_posted_at' => ['required','date'],
                'pay_reference' => ['nullable','string','max:100'],
                'pay_notes'     => ['nullable','string','max:255'],
            ]);
        }

        // Save reservation (+ optional payment) atomically
        DB::transaction(function () use ($validated, $quote, $room, $payNow, $payData) {
            $reservation = new Reservation();
            $reservation->user_id      = Auth::id();
            $reservation->room_id      = $room->id;
            $reservation->check_in     = $validated['check_in'];
            $reservation->check_out    = $validated['check_out'];
            $reservation->guests_count = $validated['guests_count'];
            $reservation->notes        = $validated['notes'] ?? null;
            $reservation->status       = 'pending';
            $reservation->source       = 'online';
            $reservation->total_price  = $quote['total'];
            $reservation->save();

            if ($payNow && $payData) {
                // Clamp amount to not exceed total (just in case)
                $amount = min((float)$payData['pay_amount'], (float)$reservation->total_price);

                Payment::create([
                    'reservation_id' => $reservation->id,
                    'amount'         => $amount,
                    'method'         => $payData['pay_method'],
                    'posted_at'      => Carbon::parse($payData['pay_posted_at']),
                    'reference'      => $payData['pay_reference'] ?? null,
                    'notes'          => $payData['pay_notes'] ?? null,
                ]);
            }
        });

        $msg = $payNow ? 'Reservation created and payment recorded!' : 'Reservation created! We’ll confirm shortly.';
        return redirect()->route('guest.reservations.index')->with('success', $msg);
    }

    /** Show a single reservation (owner-only via policy). */
    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        $reservation->load(['room','payments']);
        $nights = Carbon::parse($reservation->check_in)->diffInDays(Carbon::parse($reservation->check_out));

        return view('guest.reservations.show', compact('reservation', 'nights'));
    }
}
