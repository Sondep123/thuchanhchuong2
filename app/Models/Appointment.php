<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = ['customer_name', 'appointment_date', 'appointment_time', 'notes'];

    // Kiểm tra lịch chưa xảy ra
    public function isUpcoming()
    {
        $now = now();
        $appointment = \Carbon\Carbon::parse($this->appointment_date . ' ' . $this->appointment_time);
        return $appointment->isAfter($now);
    }
}