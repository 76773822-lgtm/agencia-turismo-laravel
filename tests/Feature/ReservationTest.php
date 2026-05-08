<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Reservation;

class ReservationTest extends TestCase
{
    use RefreshDatabase; // Importante para limpiar la BD de XAMPP en cada test

    /** @test */
    public function una_reserva_se_puede_crear_en_el_modelo()
    {
        // Creamos una reserva de prueba
        Reservation::create([
            'tour_name' => 'Tour Cusco Premium',
            'pax_count' => 3,
            'total_price' => 300.00
        ]);

        // Verificamos que se guardó en la base de datos
        $this->assertDatabaseHas('reservations', [
            'tour_name' => 'Tour Cusco Premium'
        ]);
    }
}