
<?php

require_once __DIR__ . '/Conexion.php';

/**
 * Gestiona la autenticación de los usuarios de EcoFerre.
 *
 * Permite buscar cuentas por nombre de usuario y verificar
 * las credenciales almacenadas en la base de datos.
 *
 * @package EcoFerre
 */
class Autenticacion
{
    /**
     * Conexión a la base de datos.
     *
     * @var PDO
     */
    private $conexion;

    /**
     * Inicializa el modelo de autenticación.
     *
     * Recibe una conexión existente o establece una nueva.
     *
     * @param PDO|null $conexion Conexión opcional a la base de datos.
     *
     * @throws PDOException Si no es posible establecer la conexión.
     */
    public function __construct(?PDO $conexion = null)
    {
        $this->conexion = $conexion ?? Conexion::conectar();
    }

    /**
     * Busca una cuenta mediante su nombre de usuario.
     *
     * @param string $nombreUsuario Nombre de usuario que se desea buscar.
     *
     * @return array<string, mixed>|false Datos de la cuenta o false si no existe.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function buscarPorNombreUsuario($nombreUsuario)
    {
        $sql = "SELECT
                    id,
                    usuario_id,
                    nombre_usuario,
                    password_hash,
                    rol,
                    estado
                FROM credenciales
                WHERE nombre_usuario = :nombre_usuario
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            ':nombre_usuario' => $nombreUsuario
        ]);

        return $stmt->fetch();
    }

    /**
     * Verifica las credenciales de acceso de un usuario.
     *
     * Comprueba que la cuenta exista, esté activa y que la
     * contraseña coincida con el hash almacenado.
     *
     * @param string $nombreUsuario Nombre de usuario.
     * @param string $contrasena Contraseña proporcionada para iniciar sesión.
     *
     * @return array<string, mixed>|false Datos de la cuenta sin el hash,
     *                                     o false si las credenciales no son válidas.
     *
     * @throws PDOException Si ocurre un error al consultar la cuenta.
     */
    public function verificarCredenciales($nombreUsuario, $contrasena)
    {
        $cuenta = $this->buscarPorNombreUsuario($nombreUsuario);

        // Comprobar que la cuenta exista y esté activa.
        if (!$cuenta || $cuenta['estado'] !== 'activo') {
            return false;
        }

        // Verificar la contraseña utilizando el hash almacenado.
        if (!password_verify($contrasena, $cuenta['password_hash'])) {
            return false;
        }

        // No devolver el hash de la contraseña.
        unset($cuenta['password_hash']);

        return $cuenta;
    }
}
