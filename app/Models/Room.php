<?php
// app/Models/Room.php
/** Room model with images & amenities support. */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    public const TYPES    = ['standard','deluxe','suite'];
    public const STATUSES = ['available','occupied','maintenance'];

    protected $fillable = [
        'number',
        'name',
        'type',
        'capacity',
        'price_per_night',
        'status',
        'description',
        'amenities',
        'photos',
        'main_photo',
    ];

    protected $casts = [
        'capacity'        => 'integer',
        'price_per_night' => 'decimal:2',
        'amenities'       => 'array',
        'photos'          => 'array',
    ];

    // Relationships
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Helpful accessors
    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: $this->number ?: 'Room';
    }

    public function getRateAttribute(): ?string
    {
        // keep compatibility with older column name if present
        return $this->price_per_night ?? $this->attributes['nightly_rate'] ?? null;
    }

    public function getMainPhotoUrlAttribute(): ?string
    {
        return $this->main_photo ? asset('storage/'.$this->main_photo) : null;
    }

    public function getPhotoUrlsAttribute(): array
    {
        return collect($this->photos ?? [])
            ->map(fn($p) => asset('storage/'.$p))
            ->all();
    }

    // Scopes
    public function scopeAvailable($q)   { return $q->where('status', 'available'); }
    public function scopeType($q, $t)    { return $t ? $q->where('type', $t) : $q; }
}
