<?php

/**
 * Pruebas automatizadas del proceso de autenticación.
 *
 * Comprueba la validación de credenciales, los estados de las cuentas
 * y la protección de la información de las contraseñas.
 *
 * @package EcoFerre\Tests
 */

require_once dirname(__DIR__) . '/app/models/Autenticacion.php';
require_once dirname(__DIR__) . '/config/database.php';

use PHPUnit\Framework\TestCase;

/**
 * Verifica el comportamiento del modelo Autenticacion.
 */
class AutenticacionTest extends TestCase
{
    private PDO $conexion;
    private Autenticacion $autenticacion;
    private int $usuarioId;
    private string $nombreUsuario = 'phpunit_auth_test';

    /**
     * Prepara la conexión y crea los datos necesarios para cada prueba.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $this->conexion = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=ecoferre_test_db;charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $this->conexion->prepare(
            "DELETE FROM credenciales WHERE nombre_usuario = :nombre"
        )->execute([':nombre' => $this->nombreUsuario]);

        $this->conexion->exec("
            INSERT INTO usuarios (nombres, apellidos, telefono)
            VALUES ('Usuario', 'Prueba', '55551234')
        ");

        $this->usuarioId = (int) $this->conexion->lastInsertId();

        $hash = password_hash('ClavePrueba123', PASSWORD_DEFAULT);

        $stmt = $this->conexion->prepare("
            INSERT INTO credenciales
                (usuario_id, nombre_usuario, password_hash, rol, estado)
            VALUES
                (:usuario_id, :nombre, :hash, 'usuario', 'activo')
        ");

        $stmt->execute([
            ':usuario_id' => $this->usuarioId,
            ':nombre' => $this->nombreUsuario,
            ':hash' => $hash
        ]);

        $this->autenticacion = new Autenticacion($this->conexion);
    }

    /**
     * Elimina los datos de prueba después de cada ejecución.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        $stmt = $this->conexion->prepare(
            "DELETE FROM credenciales WHERE nombre_usuario = :nombre"
        );

        $stmt->execute([':nombre' => $this->nombreUsuario]);

        $stmt = $this->conexion->prepare(
            "DELETE FROM usuarios WHERE id = :id"
        );

        $stmt->execute([':id' => $this->usuarioId]);
    }

    /**
     * Comprueba que se acepten las credenciales correctas.
     *
     * @return void
     */
    public function testAceptaCredencialesCorrectas(): void
    {
        $resultado = $this->autenticacion->verificarCredenciales(
            $this->nombreUsuario,
            'ClavePrueba123'
        );

        $this->assertIsArray($resultado);
        $this->assertSame($this->nombreUsuario, $resultado['nombre_usuario']);
    }

    /**
     * Comprueba que se rechace una contraseña incorrecta.
     *
     * @return void
     */
    public function testRechazaContrasenaIncorrecta(): void
    {
        $resultado = $this->autenticacion->verificarCredenciales(
            $this->nombreUsuario,
            'ContrasenaIncorrecta'
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen usuarios inexistentes.
     *
     * @return void
     */
    public function testRechazaUsuarioInexistente(): void
    {
        $resultado = $this->autenticacion->verificarCredenciales(
            'usuario_inexistente',
            'ClavePrueba123'
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen las cuentas pendientes.
     *
     * @return void
     */
    public function testRechazaCuentaPendiente(): void
    {
        $this->cambiarEstado('pendiente');

        $resultado = $this->autenticacion->verificarCredenciales(
            $this->nombreUsuario,
            'ClavePrueba123'
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que se rechacen las cuentas rechazadas.
     *
     * @return void
     */
    public function testRechazaCuentaRechazada(): void
    {
        $this->cambiarEstado('rechazado');

        $resultado = $this->autenticacion->verificarCredenciales(
            $this->nombreUsuario,
            'ClavePrueba123'
        );

        $this->assertFalse($resultado);
    }

    /**
     * Comprueba que el resultado no exponga el hash de la contraseña.
     *
     * @return void
     */
    public function testNoDevuelveElHashDeLaContrasena(): void
    {
        $resultado = $this->autenticacion->verificarCredenciales(
            $this->nombreUsuario,
            'ClavePrueba123'
        );

        $this->assertIsArray($resultado);
        $this->assertArrayNotHasKey('password_hash', $resultado);
    }

    /**
     * Cambia el estado de la cuenta utilizada en las pruebas.
     *
     * @param string $estado Nuevo estado de la cuenta.
     *
     * @return void
     */
    private function cambiarEstado(string $estado): void
    {
        $stmt = $this->conexion->prepare("
            UPDATE credenciales
            SET estado = :estado
            WHERE nombre_usuario = :nombre
        ");

        $stmt->execute([
            ':estado' => $estado,
            ':nombre' => $this->nombreUsuario
        ]);
    }
}