<?php

/**
 * Pruebas automatizadas del controlador de productos.
 *
 * Comprueba la validación de los datos obligatorios,
 * precios, existencias y categorías de los productos.
 *
 * @package EcoFerre\Tests
 */

require_once dirname(__DIR__) . '/app/controllers/ProductosController.php';

use PHPUnit\Framework\TestCase;

/**
 * Verifica las validaciones del controlador de productos.
 */
class ProductosControllerTest extends TestCase
{
    private array $postOriginal;

    /**
     * Guarda los datos POST originales antes de cada prueba.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $this->postOriginal = $_POST;
    }

    /**
     * Restaura los datos POST originales después de cada prueba.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        $_POST = $this->postOriginal;
    }

    /**
     * Ejecuta la validación de los datos de un producto.
     *
     * @param array $datos Datos que se desean validar.
     *
     * @return mixed Resultado de la validación.
     */
    private function ejecutarValidacion(array $datos): mixed
    {
        $_POST = array_merge([
            'codigo' => 'ECO-TEST-001',
            'nombre' => 'Producto de prueba',
            'descripcion' => 'Descripcion de prueba',
            'precio_compra' => '100',
            'stock' => '10',
            'unidad_medida' => 'Unidad',
            'categoria_id' => '1'
        ], $datos);

        $controlador = new ProductosController();

        $metodo = new ReflectionMethod(
            ProductosController::class,
            'validarDatosProducto'
        );

        return $metodo->invoke($controlador);
    }

    /**
     * Comprueba que se rechace un código vacío.
     *
     * @return void
     */
    public function testRechazaCodigoVacio(): void
    {
        $resultado = $this->ejecutarValidacion([
            'codigo' => ''
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace un nombre vacío.
     *
     * @return void
     */
    public function testRechazaNombreVacio(): void
    {
        $resultado = $this->ejecutarValidacion([
            'nombre' => ''
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace una unidad de medida vacía.
     *
     * @return void
     */
    public function testRechazaUnidadMedidaVacia(): void
    {
        $resultado = $this->ejecutarValidacion([
            'unidad_medida' => ''
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace una categoría inválida.
     *
     * @return void
     */
    public function testRechazaCategoriaInvalida(): void
    {
        $resultado = $this->ejecutarValidacion([
            'categoria_id' => '0'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace un precio que no sea numérico.
     *
     * @return void
     */
    public function testRechazaPrecioNoNumerico(): void
    {
        $resultado = $this->ejecutarValidacion([
            'precio_compra' => 'abc'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace un stock que no sea numérico.
     *
     * @return void
     */
    public function testRechazaStockNoNumerico(): void
    {
        $resultado = $this->ejecutarValidacion([
            'stock' => 'abc'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los precios negativos.
     *
     * @return void
     */
    public function testRechazaPrecioNegativo(): void
    {
        $resultado = $this->ejecutarValidacion([
            'precio_compra' => '-10'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen las existencias negativas.
     *
     * @return void
     */
    public function testRechazaStockNegativo(): void
    {
        $resultado = $this->ejecutarValidacion([
            'stock' => '-5'
        ]);

        $this->assertFalse($resultado);
    }
}