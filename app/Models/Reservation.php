<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    // ESTA ES LA LÍNEA QUE DEBES AGREGAR:
    protected $fillable = ['tour_name', 'pax_count', 'total_price'];
}
