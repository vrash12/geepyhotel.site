<?php
// app/Models/Rate.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    protected $fillable = ['room_type','start_date','end_date','price','notes'];
    protected $casts = ['start_date'=>'date', 'end_date'=>'date', 'price'=>'decimal:2'];
}
