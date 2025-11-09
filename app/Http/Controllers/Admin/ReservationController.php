<?php
// app/Http/Controllers/Admin/ReservationController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $q      = (string) $request->query('q', '');
        $date   = $request->query('date'); // YYYY-MM-DD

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

        return view('admin.reservations.index', compact('reservations','status','q','date'));
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);
        $reservation->load(['room','user']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function confirm(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        if (! in_array($reservation->status, ['pending','confirmed'], true)) {
            return back()->with('error', 'Invalid status transition.');
        }

        $reservation->update(['status' => 'confirmed']);
        return back()->with('success', 'Reservation confirmed.');
    }

    public function checkIn(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        if (! in_array($reservation->status, ['pending','confirmed'], true)) {
            return back()->with('error', 'Only pending/confirmed can be checked in.');
        }

        $reservation->update(['status' => 'checked_in']);
        return back()->with('success', 'Guest checked in.');
    }

    public function checkOut(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        if ($reservation->status !== 'checked_in') {
            return back()->with('error', 'Only in-house guests can be checked out.');
        }

        $reservation->update(['status' => 'checked_out']);
        return back()->with('success', 'Guest checked out.');
    }

    public function cancel(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        if ($reservation->status === 'checked_out') {
            return back()->with('error', 'Checked-out reservations cannot be cancelled.');
        }

        $reservation->update(['status' => 'cancelled']);
        return back()->with('success', 'Reservation cancelled.');
    }

    public function housekeepingTasks()
{
    return $this->hasMany(\App\Models\HousekeepingTask::class);
}

protected static function booted()
{
    static::updated(function ($reservation) {
        if ($reservation->isDirty('status') && $reservation->status === 'checked_out') {
            \App\Models\HousekeepingTask::create([
                'room_id'        => $reservation->room_id,
                'reservation_id' => $reservation->id,
                'type'           => 'cleaning',
                'priority'       => 'normal',
                'status'         => 'pending',
                'scheduled_for'  => now('Asia/Manila'),
                'title'          => 'Post-stay cleaning',
                'notes'          => 'Auto-generated on checkout',
            ]);
        }
    });
}
}
