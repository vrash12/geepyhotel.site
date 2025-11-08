<?php
// app/Http/Controllers/DashboardController.php
/** Role-based dashboard with receptionist KPIs and admin charts (Asia/Manila). */

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user  = Auth::user();
        $tz    = 'Asia/Manila';
        $today = Carbon::now($tz)->toDateString();

        switch ($user->role) {
            /*
            |--------------------------------------------------------------------------
            | ADMIN: KPIs + Charts + Latest Pending
            |--------------------------------------------------------------------------
            */
            case 'admin':
                $totalRooms = Room::count();

                // In-house = overlaps "today" and not cancelled
                $inHouse = Reservation::query()
                    ->where('status', '!=', 'cancelled')
                    ->whereDate('check_in', '<=', $today)
                    ->whereDate('check_out', '>', $today)
                    ->count();

                $arrivalsToday = Reservation::query()
                    ->where('status', '!=', 'cancelled')
                    ->whereDate('check_in', $today)
                    ->count();

                $departuresToday = Reservation::query()
                    ->where('status', '!=', 'cancelled')
                    ->whereDate('check_out', $today)
                    ->count();

                $pending = Reservation::where('status', 'pending')->count();

                $occupancyRate = $totalRooms > 0
                    ? round(($inHouse / $totalRooms) * 100)
                    : 0;

                // Latest pending queue
                $latestPending = Reservation::query()
                    ->with([
                        'user:id,name,email',
                        'room:id,number,type,name',
                    ])
                    ->where('status', 'pending')
                    ->latest()
                    ->limit(5)
                    ->get();

                // --------- Charts (last 14 days) ----------
                $end    = Carbon::now($tz)->startOfDay();
                $start  = (clone $end)->subDays(13);
                $period = CarbonPeriod::create($start, $end);

                $labels     = [];
                $arrivals   = [];
                $departures = [];
                $inHouses   = [];
                $revenues   = [];

                foreach ($period as $day) {
                    $d = $day->toDateString();
                    $labels[] = $day->isoFormat('MMM D');

                    // arrivals: check_in that day (not cancelled)
                    $arrivals[] = (int) Reservation::where('status', '!=', 'cancelled')
                        ->whereDate('check_in', $d)->count();

                    // departures: check_out that day (not cancelled)
                    $departures[] = (int) Reservation::where('status', '!=', 'cancelled')
                        ->whereDate('check_out', $d)->count();

                    // in-house for that day (not cancelled)
                    $inHouses[] = (int) Reservation::where('status', '!=', 'cancelled')
                        ->whereDate('check_in', '<=', $d)
                        ->whereDate('check_out', '>', $d)
                        ->count();

                    // revenue recognized on checkout day of checked-out reservations
                    $revenues[] = (float) Reservation::where('status', 'checked_out')
                        ->whereDate('check_out', $d)
                        ->sum('total_price');
                }

                // Status distribution (for donut)
                $statusCounts = Reservation::selectRaw('status, COUNT(*) as cnt')
                    ->groupBy('status')
                    ->pluck('cnt', 'status')
                    ->toArray();

                $chart = [
                    'labels'     => $labels,
                    'arrivals'   => $arrivals,
                    'departures' => $departures,
                    'in_house'   => $inHouses,
                    'revenue'    => $revenues,
                    'status'     => $statusCounts,
                ];

                $metrics = [
                    'total_rooms'      => $totalRooms,
                    'in_house'         => $inHouse,
                    'arrivals_today'   => $arrivalsToday,
                    'departures_today' => $departuresToday,
                    'pending'          => $pending,
                    'occupancy_rate'   => $occupancyRate,
                    'today'            => Carbon::now($tz)->isoFormat('MMM D, YYYY'),
                ];

                return view('dashboard.admin', compact('metrics', 'latestPending', 'chart'));

            /*
            |--------------------------------------------------------------------------
            | RECEPTIONIST: Front-desk KPIs + Today Arrivals/Departures
            |--------------------------------------------------------------------------
            */
            case 'receptionist':
                $totalRooms = Room::count();

                // In-house = actually checked in and overlapping today
                $inHouse = Reservation::query()
                    ->where('status', 'checked_in')
                    ->whereDate('check_in', '<=', $today)
                    ->whereDate('check_out', '>', $today)
                    ->count();

                // Arrivals that matter to front desk today:
                // pending/confirmed (to arrive) + already checked-in today
                $arrivals = Reservation::query()
                    ->with(['user:id,name', 'room:id,number,type,name'])
                    ->whereDate('check_in', $today)
                    ->whereIn('status', ['pending','confirmed','checked_in'])
                    ->orderBy('check_in')
                    ->get();

                // Departures due today = currently in-house whose checkout is today
                $departures = Reservation::query()
                    ->with(['user:id,name', 'room:id,number,type,name'])
                    ->where('status', 'checked_in')
                    ->whereDate('check_out', $today)
                    ->orderBy('check_out')
                    ->get();

                // (Optional) already checked-out today (for badge in the view)
                $departuresDone = Reservation::query()
                    ->with(['user:id,name', 'room:id,number,type,name'])
                    ->where('status', 'checked_out')
                    ->whereDate('check_out', $today)
                    ->orderBy('check_out')
                    ->get();

                $pendingArrivals   = $arrivals->where('status', 'pending')->count();
                $confirmedArrivals = $arrivals->where('status', 'confirmed')->count();
                $checkedInArrivals = $arrivals->where('status', 'checked_in')->count();

                $occupancyRate = $totalRooms > 0 ? round(($inHouse / $totalRooms) * 100) : 0;

                $metrics = [
                    'today'               => Carbon::now($tz)->isoFormat('MMM D, YYYY'),
                    'arrivals_today'      => $arrivals->count(),       // pending|confirmed|checked_in
                    'departures_today'    => $departures->count(),     // due to check out
                    'in_house'            => $inHouse,
                    'occupancy_rate'      => $occupancyRate,
                    'pending_arrivals'    => $pendingArrivals,
                    'confirmed_arrivals'  => $confirmedArrivals,
                    'checkedin_arrivals'  => $checkedInArrivals,
                ];

                return view('dashboard.receptionist', compact(
                    'metrics',
                    'arrivals',
                    'departures',
                    'departuresDone'
                ));

            /*
            |--------------------------------------------------------------------------
            | GUEST: Simple dashboard
            |--------------------------------------------------------------------------
            */
            default:
                return view('dashboard.guest');
        }
    }
}
