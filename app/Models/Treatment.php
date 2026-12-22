<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    protected $fillable = ['treatment_name', 'description', 'duration', 'price'];
    public function bookings() { return $this->hasMany(Booking::class); }
}
