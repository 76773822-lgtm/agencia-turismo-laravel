<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Función lógica para la PRUEBA UNITARIA (Descuento del 15%)
    public function calcularPrecioFinal($cantidad, $precioBase)
    {
        $total = $cantidad * $precioBase;

        if ($cantidad > 5) {
            $total = $total * 0.85; // 15% de descuento
        }

        return $total;
    }
}
