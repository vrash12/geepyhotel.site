<?php
// app/Http/Controllers/Receptionist/ReservationController.php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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
}
