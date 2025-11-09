<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Reservation extends Model
{
    use HasFactory;

    public const STATUSES = ['pending','confirmed','checked_in','checked_out','cancelled'];
    public const SOURCES  = ['online','walk_in'];

    protected $fillable = [
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'status',
        'source',
        'guests_count',
        'notes',
        'total_price',
    ];

    protected $casts = [
        'check_in'     => 'date',
        'check_out'    => 'date',
        'guests_count' => 'integer',
        'total_price'  => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Derived values
    public function getNightsAttribute(): int
    {
        $in  = $this->check_in instanceof Carbon ? $this->check_in : Carbon::parse($this->check_in);
        $out = $this->check_out instanceof Carbon ? $this->check_out : Carbon::parse($this->check_out);
        return max(0, $in->diffInDays($out));
    }

    public function calculateTotal(): ?string
    {
        if (!$this->relationLoaded('room')) {
            $this->load('room');
        }
        if (!$this->room) return null;

        return number_format($this->nights * (float) $this->room->price_per_night, 2, '.', '');
    }

    // Scopes (for receptionist/admin views later)
    public function scopeStatus($q, $status)      { return $status ? $q->where('status', $status) : $q; }
    public function scopeBetween($q, $from, $to)  {
        if ($from) $q->whereDate('check_in', '>=', $from);
        if ($to)   $q->whereDate('check_out','<=', $to);
        return $q;
    }

    public function payments()
{
    return $this->hasMany(\App\Models\Payment::class);
}

public function getPaidAmountAttribute(): float
{
    if ($this->relationLoaded('payments')) {
        return (float) $this->payments->sum('amount');
    }
    return (float) $this->payments()->sum('amount');
}

public function getBalanceAttribute(): ?float
{
    if (is_null($this->total_price)) return null;
    $balance = (float) $this->total_price - $this->paid_amount;
    return max(0, round($balance, 2));
}

public function feedback()
{
    return $this->hasOne(\App\Models\Feedback::class);
}
}