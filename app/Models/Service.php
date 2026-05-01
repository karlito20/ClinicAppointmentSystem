<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $fillable = ['service_name', 'description', 'price', 'duration_minutes'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
