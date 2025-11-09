<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousekeepingTask extends Model
{
    public const TYPES    = ['cleaning','inspection','maintenance','laundry','other'];
    public const PRIORITY = ['low','normal','high'];
    public const STATUS   = ['pending','in_progress','done','cancelled'];

    protected $fillable = [
        'room_id','reservation_id','assignee_id',
        'type','priority','status',
        'scheduled_for','started_at','completed_at',
        'title','notes',
    ];

    protected $casts = [
        'scheduled_for' => 'datetime',
        'started_at'    => 'datetime',
        'completed_at'  => 'datetime',
    ];

    public function room()        { return $this->belongsTo(Room::class); }
    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function assignee()    { return $this->belongsTo(User::class, 'assignee_id'); }

    // Simple filtering scope for index list
    public function scopeFilter($q, array $f)
    {
        return $q
            ->when($f['status'] ?? null, fn($x,$v)=>$x->where('status',$v))
            ->when($f['room_id'] ?? null, fn($x,$v)=>$x->where('room_id',$v))
            ->when($f['assignee_id'] ?? null, fn($x,$v)=>$x->where('assignee_id',$v))
            ->when($f['date'] ?? null, fn($x,$v)=>$x->whereDate('scheduled_for',$v));
    }
}
