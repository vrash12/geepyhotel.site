<?php
// app/Support/RateEngine.php
namespace App\Support;

use App\Models\Rate;
use App\Models\RateOverride;
use App\Models\Room;
use Carbon\CarbonPeriod;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use RuntimeException;

class RateEngine
{
    /**
     * Return nightly price (float) or null if blacked out.
     * Precedence: override(room+date) → seasonal(room_type in range) → room base.
     */
    public static function nightly(Room $room, string $date): ?float
    {
        $d = Carbon::parse($date)->toDateString();

        // 1) Per-room override
        $ovr = RateOverride::where('room_id', $room->id)->whereDate('date', $d)->first();
        if ($ovr) {
            return is_null($ovr->price) ? null : (float)$ovr->price;
        }

        // 2) Seasonal for room_type; prefer "most recent starting" range that covers the date
        $season = Rate::where('room_type', $room->type)
            ->whereDate('start_date', '<=', $d)
            ->whereDate('end_date', '>=', $d)
            ->orderByDesc('start_date')   // most specific recent season wins
            ->first();

        if ($season) {
            return is_null($season->price) ? null : (float)$season->price;
        }

        // 3) Base (BAR) from room
        $base = $room->nightly_rate ?? $room->price_per_night ?? null;
        return is_null($base) ? null : (float)$base;
    }

    /**
     * Quote a stay: sum of nightly rates; returns breakdown and total.
     * Throws if any night is blacked out.
     */
    public static function quote(Room $room, string $checkIn, string $checkOut): array
    {
        $in  = Carbon::parse($checkIn)->startOfDay();
        $out = Carbon::parse($checkOut)->startOfDay();

        if ($out->lte($in)) {
            throw new RuntimeException('Invalid date range.');
        }

        $period = CarbonPeriod::create($in, $out->copy()->subDay());
        $breakdown = [];
        $total = 0.0;

        foreach ($period as $night) {
            $d = $night->toDateString();
            $p = self::nightly($room, $d);
            if ($p === null) {
                throw new RuntimeException("Blackout on {$d} for the selected room.");
            }
            $breakdown[$d] = $p;
            $total += $p;
        }

        return [
            'nights'    => count($breakdown),
            'total'     => round($total, 2),
            'breakdown' => $breakdown,
        ];
    }
}
