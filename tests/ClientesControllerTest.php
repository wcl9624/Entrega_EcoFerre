<?php

/**
 * Pruebas automatizadas del controlador de clientes.
 *
 * Comprueba la validación de los campos obligatorios,
 * incluyendo valores vacíos, espacios y tipos de datos incorrectos.
 *
 * @package EcoFerre\Tests
 */

require_once dirname(__DIR__) . '/app/controllers/ClientesController.php';

use PHPUnit\Framework\TestCase;

/**
 * Verifica las validaciones del controlador de clientes.
 */
class ClientesControllerTest extends TestCase
{
    /**
     * Ejecuta la validación de los campos obligatorios.
     *
     * @param array $campos Valores que se desean validar.
     *
     * @return bool Resultado de la validación.
     */
    private function ejecutarValidacion(array $campos): bool
    {
        $controlador = new ClientesController();

        $metodo = new ReflectionMethod(
            ClientesController::class,
            'camposObligatoriosCompletos'
        );

        return $metodo->invoke($controlador, $campos);
    }

    /**
     * Comprueba que se acepten todos los campos completos.
     *
     * @return void
     */
    public function testAceptaTodosLosCamposCompletos(): void
    {
        $resultado = $this->ejecutarValidacion([
            '1234567-8',
            'Juan',
            'Perez',
            '55551234'
        ]);

        $this->assertTrue($resultado);
    }

    /**
     * Comprueba que se rechace un campo vacío.
     *
     * @return void
     */
    public function testRechazaCampoVacio(): void
    {
        $resultado = $this->ejecutarValidacion([
            '1234567-8',
            '',
            'Perez',
            '55551234'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen campos que contienen solo espacios.
     *
     * @return void
     */
    public function testRechazaCampoConEspacios(): void
    {
        $resultado = $this->ejecutarValidacion([
            '1234567-8',
            '   ',
            'Perez',
            '55551234'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace un NIT vacío.
     *
     * @return void
     */
    public function testRechazaNitVacio(): void
    {
        $resultado = $this->ejecutarValidacion([
            '',
            'Juan',
            'Perez',
            '55551234'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los apellidos vacíos.
     *
     * @return void
     */
    public function testRechazaApellidosVacios(): void
    {
        $resultado = $this->ejecutarValidacion([
            '1234567-8',
            'Juan',
            '',
            '55551234'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechace un teléfono vacío.
     *
     * @return void
     */
    public function testRechazaTelefonoVacio(): void
    {
        $resultado = $this->ejecutarValidacion([
            '1234567-8',
            'Juan',
            'Perez',
            ''
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen valores que no sean texto.
     *
     * @return void
     */
    public function testRechazaValoresQueNoSeanTexto(): void
    {
        $resultado = $this->ejecutarValidacion([
            '1234567-8',
            123,
            'Perez',
            '55551234'
        ]);

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se acepten valores con espacios alrededor.
     *
     * @return void
     */
    public function testAceptaValoresConEspaciosAlrededor(): void
    {
        $resultado = $this->ejecutarValidacion([
            ' 1234567-8 ',
            ' Juan ',
            ' Perez ',
            ' 55551234 '
        ]);

        $this->assertTrue($resultado);
    }
}