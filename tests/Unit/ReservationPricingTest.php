<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Http\Controllers\ReservationController;
use Mockery; // Importante para usar Mocks

class ReservationPricingTest extends TestCase
{
    /** @test */
    public function valida_descuentos_con_diferentes_cantidades()
    {
        $controller = new ReservationController();
        
        // CASO 1: 11 personas (SÍ descuento)
        // 11 * 100 = 1100. Menos 15% (165) = 935
        $this->assertEquals(935, $controller->calcularPrecioFinal(11, 100));

        // CASO 2: 9 personas (SÍ descuento)
        // 9 * 100 = 900. Menos 15% (135) = 765
        $this->assertEquals(765, $controller->calcularPrecioFinal(9, 100));

        // CASO 3: 5 personas (NO descuento - es el límite)
        // 5 * 100 = 500. Se queda en 500
        $this->assertEquals(500, $controller->calcularPrecioFinal(5, 100));
    }

    /** @test */
    public function ejemplo_de_mock_para_el_controlador()
    {
        // Creamos un "Doble" (Mock) del controlador
        $mock = Mockery::mock(ReservationController::class);

        // Le decimos al Mock: "Espero que alguien te pida calcular para 11 personas
        // y quiero que respondas siempre 935"
        $mock->shouldReceive('calcularPrecioFinal')
             ->with(11, 100)
             ->once()
             ->andReturn(935);

        // Ejecutamos el mock para verificar que funciona
        $resultado = $mock->calcularPrecioFinal(11, 100);

        $this->assertEquals(935, $resultado);
        
        Mockery::close();
    }
}