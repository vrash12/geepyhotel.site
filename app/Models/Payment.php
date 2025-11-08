<?php
// app/Models/Payment.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public const METHODS = ['cash','card','bank','gcash','online','other'];

    protected $fillable = [
        'reservation_id',
        'amount',
        'method',
        'reference',
        'notes',
        'posted_at',
    ];

    protected $casts = [
        'posted_at' => 'datetime',
        'amount'    => 'decimal:2',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
