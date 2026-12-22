<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const STATUSES = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];

    protected $fillable = ['user_id', 'treatment_id', 'therapist_id', 'booking_date',
                           'booking_time', 'duration', 'price', 'status'];
    protected $casts = ['booking_date' => 'date', 'price' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function treatment() { return $this->belongsTo(Treatment::class); }
    public function therapist() { return $this->belongsTo(Therapist::class); }

    /** Customer may edit / cancel only upcoming Pending or Confirmed bookings. */
    public function isEditable(): bool
    {
        return in_array($this->status, ['Pending', 'Confirmed'])
            && $this->booking_date->gte(now()->startOfDay());
    }

    /** Is the therapist already booked at that date & time? */
    public static function therapistBusy($therapistId, $date, $time, $ignoreId = null): bool
    {
        return static::where('therapist_id', $therapistId)
            ->whereDate('booking_date', $date)
            ->where('booking_time', strlen($time) === 5 ? $time . ':00' : $time)
            ->where('status', '!=', 'Cancelled')
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }
}
