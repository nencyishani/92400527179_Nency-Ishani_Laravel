<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Therapist extends Model
{
    protected $fillable = ['therapist_name', 'contact', 'specialization'];
    public function bookings() { return $this->hasMany(Booking::class); }
}
