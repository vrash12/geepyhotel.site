<?php
// app/Http/Controllers/Admin/RateController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rate;
use App\Models\RateOverride;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RateController extends Controller
{
    // Month calendar with filters: room_type (required), optional room_id, month
    public function calendar(Request $request)
    {
        $this->authorize('viewAny', Room::class); // or gate by role: admin only

        $types = \App\Models\Room::TYPES;
        $type  = $request->string('type')->toString() ?: $types[0];

        $month = Carbon::parse($request->get('month', now('Asia/Manila')->format('Y-m-01')));
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $rooms = Room::where('type', $type)->orderBy('number')->get();
        $roomId = (int) $request->get('room_id');

        // Seasonal in range (to show "effective" type rate)
        $seasons = Rate::where('room_type', $type)
            ->whereDate('end_date', '>=', $start->toDateString())
            ->whereDate('start_date', '<=', $end->toDateString())
            ->orderBy('start_date')
            ->get();

        // Overrides (only if room chosen)
        $overrides = collect();
        if ($roomId) {
            $overrides = RateOverride::where('room_id', $roomId)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get()
                ->keyBy(fn($r) => $r->date->toDateString());
        }

        return view('admin/rates/calendar', compact(
            'types', 'type', 'rooms', 'roomId', 'month', 'start', 'end', 'seasons', 'overrides'
        ));
    }

    // Create season row for a room_type and date range (price or blackout)
    public function storeSeason(Request $request)
    {
        $this->authorize('create', Rate::class);

        $data = $request->validate([
            'room_type'  => ['required','in:standard,deluxe,suite'],
            'start_date' => ['required','date'],
            'end_date'   => ['required','date','after_or_equal:start_date'],
            'price'      => ['nullable','numeric','min:0'], // null => blackout
            'notes'      => ['nullable','string','max:255'],
        ]);

        Rate::create($data);

        return back()->with('success', 'Seasonal rate saved.');
    }

    // Upsert per-room override for a single day (price or blackout)
    public function storeOverride(Request $request)
    {
        $this->authorize('create', RateOverride::class);

        $data = $request->validate([
            'room_id' => ['required','exists:rooms,id'],
            'date'    => ['required','date'],
            'price'   => ['nullable','numeric','min:0'], // null => blackout
            'notes'   => ['nullable','string','max:255'],
        ]);

        RateOverride::updateOrCreate(
            ['room_id' => $data['room_id'], 'date' => $data['date']],
            ['price' => $data['price'], 'notes' => $data['notes'] ?? null]
        );

        return back()->with('success', 'Override saved.');
    }

    public function destroyOverride(RateOverride $override)
    {
        $this->authorize('delete', $override);
        $override->delete();
        return back()->with('success', 'Override removed.');
    }
}
