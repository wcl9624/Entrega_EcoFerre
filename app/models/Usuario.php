
<?php

require_once __DIR__ . '/Conexion.php';

/**
 * Gestiona los usuarios y sus credenciales de acceso en EcoFerre.
 *
 * Permite consultar, registrar, actualizar y eliminar usuarios,
 * así como asignar credenciales y administrar el estado de sus cuentas.
 *
 * @package EcoFerre
 */
class Usuario
{
    /**
     * Conexión a la base de datos.
     *
     * @var PDO
     */
    private $conexion;

    /**
     * Nombre de la tabla de usuarios.
     *
     * @var string
     */
    private $tabla = 'usuarios';

    /**
     * Inicializa el modelo de usuarios.
     *
     * Obtiene la conexión mediante la clase Conexion.
     *
     * @throws PDOException Si ocurre un error al establecer la conexión.
     */
    public function __construct()
    {
        $this->conexion = Conexion::conectar();
    }

    /**
     * Obtiene todos los usuarios junto con el estado de sus credenciales.
     *
     * Combina los datos de usuarios y credenciales mediante
     * una unión que también permite mostrar usuarios sin cuenta asignada.
     *
     * @return array<int, array<string, mixed>> Lista de usuarios.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerTodos()
    {
        $sql = "SELECT
                    u.*,
                    c.nombre_usuario,
                    c.rol,
                    c.estado AS estado_cuenta
                FROM {$this->tabla} u
                LEFT JOIN credenciales c
                    ON c.usuario_id = u.id
                ORDER BY u.id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene los datos de un usuario mediante su identificador.
     *
     * @param int $id Identificador del usuario.
     *
     * @return array<string, mixed>|false Datos del usuario o false si no existe.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT *
                FROM {$this->tabla}
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Cuenta el total de usuarios registrados.
     *
     * @return array<string, mixed>|false Resultado que contiene el total.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function contar()
    {
        $sql = "SELECT COUNT(*) AS total
                FROM {$this->tabla}";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Registra los datos personales de un nuevo usuario.
     *
     * @param string $nombres Nombres del usuario.
     * @param string $apellidos Apellidos del usuario.
     * @param string $telefono Número de teléfono del usuario.
     *
     * @return bool True si el registro se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al insertar el usuario.
     */
    public function insertar($nombres, $apellidos, $telefono)
    {
        $sql = "INSERT INTO usuarios
                    (nombres, apellidos, telefono)
                VALUES
                    (:nombres, :apellidos, :telefono)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ':nombres' => $nombres,
            ':apellidos' => $apellidos,
            ':telefono' => $telefono
        ]);
    }

    /**
     * Actualiza los datos personales de un usuario existente.
     *
     * @param int $id Identificador del usuario.
     * @param string $nombres Nuevos nombres del usuario.
     * @param string $apellidos Nuevos apellidos del usuario.
     * @param string $telefono Nuevo número de teléfono.
     *
     * @return bool True si la actualización se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al actualizar el usuario.
     */
    public function actualizar($id, $nombres, $apellidos, $telefono)
    {
        $sql = "UPDATE usuarios
                SET nombres = :nombres,
                    apellidos = :apellidos,
                    telefono = :telefono
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nombres' => $nombres,
            ':apellidos' => $apellidos,
            ':telefono' => $telefono
        ]);
    }

    /**
     * Elimina un usuario y sus credenciales asociadas.
     *
     * Ejecuta ambas eliminaciones dentro de una transacción.
     * Primero elimina las credenciales y después los datos personales.
     * Si ocurre un error de base de datos, revierte los cambios.
     *
     * @param int $id Identificador del usuario que se desea eliminar.
     *
     * @return bool True si se eliminó el usuario; false si no se eliminó
     *              o si ocurrió un error de base de datos.
     */
    public function eliminar($id)
    {
        try {
            // Iniciar una transacción.
            $this->conexion->beginTransaction();

            // Eliminar primero las credenciales del usuario.
            $sqlCredenciales = "DELETE FROM credenciales
                                WHERE usuario_id = :id";

            $stmtCredenciales = $this->conexion->prepare(
                $sqlCredenciales
            );

            $stmtCredenciales->bindValue(
                ':id',
                $id,
                PDO::PARAM_INT
            );

            $stmtCredenciales->execute();

            // Eliminar los datos personales del usuario.
            $sqlUsuario = "DELETE FROM usuarios
                           WHERE id = :id";

            $stmtUsuario = $this->conexion->prepare($sqlUsuario);

            $stmtUsuario->bindValue(
                ':id',
                $id,
                PDO::PARAM_INT
            );

            $stmtUsuario->execute();

            // Confirmar ambas operaciones.
            $this->conexion->commit();

            return $stmtUsuario->rowCount() > 0;

        } catch (PDOException $e) {

            // Revertir los cambios si ocurre un error.
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            return false;
        }
    }

    /**
     * Consulta las credenciales asociadas a un usuario.
     *
     * No incluye el hash de la contraseña en los resultados.
     *
     * @param int $usuarioId Identificador del usuario.
     *
     * @return array<string, mixed>|false Datos de las credenciales
     *                                     o false si no existen.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerCredenciales($usuarioId)
    {
        $sql = "SELECT
                    id,
                    usuario_id,
                    nombre_usuario,
                    rol,
                    estado
                FROM credenciales
                WHERE usuario_id = :usuario_id
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(
            ':usuario_id',
            $usuarioId,
            PDO::PARAM_INT
        );
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Comprueba si un nombre de usuario ya está registrado.
     *
     * @param string $nombreUsuario Nombre de usuario que se desea comprobar.
     *
     * @return bool True si el nombre ya existe; false en caso contrario.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function existeNombreUsuario($nombreUsuario)
    {
        $sql = "SELECT COUNT(*)
                FROM credenciales
                WHERE nombre_usuario = :nombre_usuario";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([
            ':nombre_usuario' => $nombreUsuario
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Asigna credenciales de acceso a un usuario existente.
     *
     * Verifica que el usuario exista y que no tenga otra cuenta
     * asignada. La contraseña se almacena mediante password_hash()
     * y la cuenta se crea con rol usuario y estado activo.
     *
     * La operación se ejecuta dentro de una transacción.
     *
     * @param int $usuarioId Identificador del usuario.
     * @param string $nombreUsuario Nombre de usuario para iniciar sesión.
     * @param string $contrasena Contraseña que se almacenará mediante hash.
     *
     * @return bool True si las credenciales se asignan correctamente;
     *              false si el usuario no existe, ya tiene credenciales
     *              o ocurre un error de base de datos.
     */
    public function asignarCredenciales(
        $usuarioId,
        $nombreUsuario,
        $contrasena
    ) {
        try {
            $this->conexion->beginTransaction();

            // Verificar que el usuario exista.
            $usuario = $this->obtenerPorId($usuarioId);

            if (!$usuario) {
                $this->conexion->rollBack();
                return false;
            }

            // Evitar asignar una segunda cuenta a la misma persona.
            $credenciales = $this->obtenerCredenciales($usuarioId);

            if ($credenciales) {
                $this->conexion->rollBack();
                return false;
            }

            // Cifrar la contraseña antes de guardarla.
            $passwordHash = password_hash(
                $contrasena,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO credenciales
                        (
                            usuario_id,
                            nombre_usuario,
                            password_hash,
                            rol,
                            estado
                        )
                    VALUES
                        (
                            :usuario_id,
                            :nombre_usuario,
                            :password_hash,
                            'usuario',
                            'activo'
                        )";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':nombre_usuario' => $nombreUsuario,
                ':password_hash' => $passwordHash
            ]);

            $this->conexion->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            // Un nombre de usuario duplicado también será rechazado.
            return false;
        }
    }

    /**
     * Cambia el estado de las credenciales de un usuario.
     *
     * Solo permite los estados activo y rechazado.
     *
     * @param int $usuarioId Identificador del usuario.
     * @param string $nuevoEstado Nuevo estado de la cuenta.
     *
     * @return bool True si la consulta se ejecuta correctamente;
     *              false si el estado no está permitido.
     *
     * @throws PDOException Si ocurre un error en la actualización.
     */
    public function cambiarEstadoCuenta($usuarioId, $nuevoEstado)
    {
        // Solo se permiten estos dos estados en esta operación.
        if (!in_array($nuevoEstado, ['activo', 'rechazado'], true)) {
            return false;
        }

        $sql = "UPDATE credenciales
                SET estado = :estado
                WHERE usuario_id = :usuario_id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ':estado' => $nuevoEstado,
            ':usuario_id' => $usuarioId
        ]);
    }
}
?>
