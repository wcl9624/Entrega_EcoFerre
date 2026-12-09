<?php

/**
 * Pruebas automatizadas del controlador de usuarios.
 *
 * Comprueba la validación de datos personales, identificadores,
 * nombres de usuario y contraseñas.
 *
 * @package EcoFerre\Tests
 */

require_once dirname(__DIR__) . '/app/controllers/UsuariosController.php';

use PHPUnit\Framework\TestCase;

/**
 * Verifica las validaciones del controlador de usuarios.
 */
class UsuariosControllerTest extends TestCase
{
    /**
     * Ejecuta un método de validación del controlador mediante reflexión.
     *
     * @param string $metodo Nombre del método que se desea ejecutar.
     * @param array $argumentos Argumentos que recibirá el método.
     *
     * @return mixed Resultado de la validación.
     */
    private function ejecutarValidacion(
        string $metodo,
        array $argumentos
    ) {
        $controlador = new UsuariosController();

        $reflexion = new ReflectionMethod(
            UsuariosController::class,
            $metodo
        );

        return $reflexion->invokeArgs($controlador, $argumentos);
    }

    /**
     * Comprueba que se acepten los datos personales válidos.
     *
     * @return void
     */
    public function testAceptaDatosPersonalesValidos(): void
    {
        $resultado = $this->ejecutarValidacion(
            'datosPersonalesValidos',
            ['Juan', 'Perez', '55551234']
        );

        $this->assertTrue($resultado);
    }

    /**
     * Comprueba que se rechacen los nombres vacíos.
     *
     * @return void
     */
    public function testRechazaNombresVacios(): void
    {
        $resultado = $this->ejecutarValidacion(
            'datosPersonalesValidos',
            ['', 'Perez', '55551234']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los apellidos vacíos.
     *
     * @return void
     */
    public function testRechazaApellidosVacios(): void
    {
        $resultado = $this->ejecutarValidacion(
            'datosPersonalesValidos',
            ['Juan', '', '55551234']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los teléfonos con formato incorrecto.
     *
     * @return void
     */
    public function testRechazaTelefonoConFormatoIncorrecto(): void
    {
        $resultado = $this->ejecutarValidacion(
            'datosPersonalesValidos',
            ['Juan', 'Perez', '12345']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se acepte un identificador positivo.
     *
     * @return void
     */
    public function testAceptaIdentificadorPositivo(): void
    {
        $resultado = $this->ejecutarValidacion(
            'identificadorValido',
            ['15']
        );

        $this->assertTrue($resultado);
    }

    /**
     * Comprueba que se rechace un identificador igual a cero.
     *
     * @return void
     */
    public function testRechazaIdentificadorCero(): void
    {
        $resultado = $this->ejecutarValidacion(
            'identificadorValido',
            ['0']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los identificadores negativos.
     *
     * @return void
     */
    public function testRechazaIdentificadorNegativo(): void
    {
        $resultado = $this->ejecutarValidacion(
            'identificadorValido',
            ['-5']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los identificadores no enteros.
     *
     * @return void
     */
    public function testRechazaIdentificadorNoEntero(): void
    {
        $resultado = $this->ejecutarValidacion(
            'identificadorValido',
            ['abc']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se acepte un nombre de usuario válido.
     *
     * @return void
     */
    public function testAceptaNombreUsuarioValido(): void
    {
        $resultado = $this->ejecutarValidacion(
            'nombreUsuarioValido',
            ['usuario_01']
        );

        $this->assertTrue($resultado);
    }

    /**
     * Comprueba que se rechacen los nombres de usuario demasiado cortos.
     *
     * @return void
     */
    public function testRechazaNombreUsuarioDemasiadoCorto(): void
    {
        $resultado = $this->ejecutarValidacion(
            'nombreUsuarioValido',
            ['abc']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen los caracteres no permitidos en el usuario.
     *
     * @return void
     */
    public function testRechazaCaracteresNoPermitidosEnUsuario(): void
    {
        $resultado = $this->ejecutarValidacion(
            'nombreUsuarioValido',
            ['usuario@01']
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se acepten las contraseñas válidas.
     *
     * @return void
     */
    public function testAceptaContrasenasValidas(): void
    {
        $resultado = $this->ejecutarValidacion(
            'validarContrasenas',
            ['Clave1234', 'Clave1234']
        );

        $this->assertSame('', $resultado);
    }

    /**
     * Comprueba que se rechacen las contraseñas demasiado cortas.
     *
     * @return void
     */
    public function testRechazaContrasenaDemasiadoCorta(): void
    {
        $resultado = $this->ejecutarValidacion(
            'validarContrasenas',
            ['abc123', 'abc123']
        );

        $this->assertSame('password_corto', $resultado);
    }

    /**
     * Comprueba que se rechacen las contraseñas diferentes.
     *
     * @return void
     */
    public function testRechazaContrasenasDiferentes(): void
    {
        $resultado = $this->ejecutarValidacion(
            'validarContrasenas',
            ['Clave1234', 'Clave5678']
        );

        $this->assertSame('password_no_coincide', $resultado);
    }
}