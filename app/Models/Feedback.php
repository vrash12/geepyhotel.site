<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'reservation_id',
        'rating',
        'recommend',
        'cleanliness',
        'staff',
        'comfort',
        'comments',
    ];

    protected $casts = [
        'rating'      => 'integer',
        'recommend'   => 'boolean',
        'cleanliness' => 'integer',
        'staff'       => 'integer',
        'comfort'     => 'integer',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    // Convenience if you ever need it
    public function user()
    {
        return $this->reservation?->user();
    }
}
