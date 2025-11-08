<?php
// app/Models/RateOverride.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateOverride extends Model
{
    protected $fillable = ['room_id','date','price','notes'];
    protected $casts = ['date'=>'date', 'price'=>'decimal:2'];

    public function room() { return $this->belongsTo(Room::class); }
}
