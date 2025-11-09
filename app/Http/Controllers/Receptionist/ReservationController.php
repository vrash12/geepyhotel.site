<?php
// app/Http/Controllers/Receptionist/ReservationController.php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $q      = (string) $request->query('q', ''); // room#, guest name/email
        $date   = $request->date('date'); // optional date filter on check_in

        $reservations = Reservation::query()
            ->with(['room','user'])
            ->when($status !== '', fn($qb) => $qb->where('status', $status))
            ->when($q !== '', function ($qb) use ($q) {
                $qb->whereHas('user', fn($u) =>
                        $u->where('name','like',"%{$q}%")->orWhere('email','like',"%{$q}%"))
                   ->orWhereHas('room', fn($r) =>
                        $r->where('number','like',"%{$q}%")->orWhere('name','like',"%{$q}%"));
            })
            ->when($date, fn($qb) => $qb->whereDate('check_in', '=', Carbon::parse($date)->toDateString()))
            ->orderBy('check_in')
            ->paginate(12)
            ->withQueryString();

        // handy counts for cards
        $today = Carbon::now('Asia/Manila')->toDateString();
        $arrivals   = Reservation::whereDate('check_in', $today)->whereIn('status', ['pending','confirmed'])->count();
        $departures = Reservation::whereDate('check_out', $today)->where('status', 'checked_in')->count();
        $inhouse    = Reservation::where('status', 'checked_in')->count();

        return view('reception.reservations.index', compact('reservations','status','q','date','arrivals','departures','inhouse'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $data = $request->validate([
            'action' => ['required','in:confirm,check_in,check_out,cancel'],
        ]);

        $map = [
            'confirm'   => 'confirmed',
            'check_in'  => 'checked_in',
            'check_out' => 'checked_out',
            'cancel'    => 'cancelled',
        ];

        $target = $map[$data['action']] ?? null;

        // Basic guardrails on transitions
        $ok = match ($data['action']) {
            'confirm'   => in_array($reservation->status, ['pending','confirmed'], true),
            'check_in'  => in_array($reservation->status, ['confirmed','pending'], true),
            'check_out' => $reservation->status === 'checked_in',
            'cancel'    => $reservation->status !== 'checked_out',
            default     => false,
        };

        if (! $ok || ! $target) {
            return back()->with('error', 'Invalid status transition.');
        }

        $reservation->status = $target;
        $reservation->save();

        return back()->with('success', 'Reservation updated.');
    }

    /* =======================
     |  NEW: Walk-in actions  |
     ======================= */

    public function createWalkIn(Request $request)
    {
        $today = Carbon::now('Asia/Manila')->toDateString();
        $defaults = [
            'check_in'  => $request->date('check_in')  ? $request->date('check_in')->toDateString()  : $today,
            'check_out' => $request->date('check_out') ? $request->date('check_out')->toDateString() : Carbon::parse($today)->addDay()->toDateString(),
            'guests'    => (int) $request->input('guests', 1),
            'status'    => (string) $request->input('status', 'checked_in'),
        ];

        // Available rooms for the default (or provided) date range
        [$in, $out] = [Carbon::parse($defaults['check_in']), Carbon::parse($defaults['check_out'])];
        $rooms = $this->availableRooms($in, $out);

        return view('reception.reservations.walkin', [
            'defaults' => $defaults,
            'rooms'    => $rooms,
        ]);
    }

    public function storeWalkIn(Request $request)
    {
        // Basic input validation
        $data = $request->validate([
            // Guest quick create / match-by-email
            'guest_name'   => ['required','string','min:2','max:120'],
            'guest_email'  => ['required','email','max:255'],
            'guest_phone'  => ['nullable','string','max:50'],

            // Stay details
            'room_id'      => ['required','exists:rooms,id'],
            'check_in'     => ['required','date'],
            'check_out'    => ['required','date','after:check_in'],
            'guests'       => ['required','integer','min:1'],
            'status'       => ['required','in:confirmed,checked_in'],
            'notes'        => ['nullable','string','max:2000'],
        ]);

        $in  = Carbon::parse($data['check_in'])->startOfDay();
        $out = Carbon::parse($data['check_out'])->startOfDay();

        // 1) Room availability (no-overlap) check
        $overlapExists = Reservation::where('room_id', $data['room_id'])
            ->where('status','!=','cancelled')
            ->where('check_in','<',$out)
            ->where('check_out','>',$in)
            ->exists();

        if ($overlapExists) {
            return back()->withInput()->withErrors(['room_id' => 'Selected room is not available for the chosen dates.']);
        }

        // 2) Capacity check
        $room = Room::findOrFail($data['room_id']);
        $capacity = (int) ($room->capacity ?? 1);
        if ((int)$data['guests'] > $capacity) {
            return back()->withInput()->withErrors(['guests' => "Guests exceed room capacity ({$capacity})."]);
        }

        // 3) Resolve or create the guest (match by email, verify in person)
        $user = User::where('email', $data['guest_email'])->first();
        if (! $user) {
            $user = new User([
                'name'     => $data['guest_name'],
                'email'    => $data['guest_email'],
                'password' => Hash::make(Str::random(16)),
                'role'     => 'guest',
                'phone'    => $data['guest_phone'] ?? null,
            ]);
            // Mark as verified since identity is checked at the desk
            $user->email_verified_at = now('Asia/Manila');
            $user->save();
        } else {
            // keep phone up to date if provided
            if (!empty($data['guest_phone']) && empty($user->phone)) {
                $user->phone = $data['guest_phone'];
                $user->save();
            }
        }

        // 4) Compute total price (simple nights × nightly rate; fall back smartly)
        $nights = max(1, $in->diffInDays($out));
        $nightly = $room->rate ?? $room->price_per_night ?? 0;

        // Prefer a RateEngine if your app provides one
        $total = $nightly * $nights;
        if (class_exists(\App\Support\RateEngine::class)) {
            $total = \App\Support\RateEngine::priceFor($room, $in->copy(), $out->copy());
        }

        // 5) Create reservation
        $reservation = Reservation::create([
            'user_id'      => $user->id,
            'room_id'      => $room->id,
            'check_in'     => $in->toDateString(),
            'check_out'    => $out->toDateString(),
            'guests_count' => (int)$data['guests'],
            'status'       => $data['status'],          // usually 'checked_in' for walk-ins
            'source'       => 'walk_in',                // mark the source
            'notes'        => $data['notes'] ?? null,
            'total_price'  => $total,
        ]);

        return redirect()
            ->route('reception.reservations.index', ['status' => $reservation->status])
            ->with('success', 'Walk-in reservation created.');
    }

    /* ---------- helpers ---------- */

    private function availableRooms(Carbon $checkIn, Carbon $checkOut)
    {
        // Show rooms without overlapping non-cancelled reservations in the window
        return Room::query()
            ->with('reservations:id,room_id,check_in,check_out,status')
            ->whereDoesntHave('reservations', function ($q) use ($checkIn, $checkOut) {
                $q->where('status','!=','cancelled')
                  ->where('check_in','<',$checkOut)
                  ->where('check_out','>',$checkIn);
            })
            ->orderBy('number')
            ->get(['id','number','name','type','capacity','rate','price_per_night']);
    }
}
