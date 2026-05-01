<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $table = 'appointments';
    protected $fillable = ['patient_id', 'doctor_id', 'service_id', 'appointment_start_time', 'appointment_date', 'status'];
    protected $casts = [
        'appointment_date' => 'date',
        'appointment_start_time' => 'datetime:H:i',
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
