<?php

require_once 'Conexion.php';

/**
 * Gestiona las operaciones de consulta y mantenimiento de clientes.
 *
 * Permite listar, buscar, contar, registrar, actualizar y eliminar
 * clientes en la base de datos de EcoFerre.
 *
 * @package EcoFerre
 */
class Cliente
{
    /**
     * Conexión a la base de datos.
     *
     * @var PDO
     */
    private $conexion;

    /**
     * Nombre de la tabla de clientes.
     *
     * @var string
     */
    private $tabla = 'clientes';

    /**
     * Inicializa el modelo de clientes.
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
     * Obtiene todos los clientes registrados.
     *
     * Los resultados se ordenan por nombres.
     *
     * @return array<int, array<string, mixed>> Lista de clientes.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerTodos()
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY nombres";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Busca un cliente mediante su NIT.
     *
     * @param string $nit NIT del cliente que se desea consultar.
     *
     * @return array<string, mixed>|false Datos del cliente o false si no existe.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerPorNit($nit)
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE nit = :nit";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':nit', $nit);

        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Cuenta el total de clientes registrados.
     *
     * @return array<string, mixed>|false Resultado que contiene el total.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function contar()
    {
        $sql = "SELECT COUNT(*) total FROM {$this->tabla}";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Registra un nuevo cliente en la base de datos.
     *
     * @param string $nit NIT del cliente.
     * @param string $nombres Nombres del cliente.
     * @param string $apellidos Apellidos del cliente.
     * @param string $telefono Número de teléfono del cliente.
     *
     * @return bool True si el registro se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al insertar el registro.
     */
    public function insertar($nit, $nombres, $apellidos, $telefono)
    {
        $sql = "INSERT INTO clientes
                (nit, nombres, apellidos, telefono)
                VALUES
                (:nit, :nombres, :apellidos, :telefono)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(':nit', $nit);
        $stmt->bindParam(':nombres', $nombres);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':telefono', $telefono);

        return $stmt->execute();
    }

    /**
     * Actualiza los datos de un cliente existente.
     *
     * Identifica el registro mediante el NIT original.
     *
     * @param string $nitOriginal NIT actual del cliente.
     * @param string $nit Nuevo NIT del cliente.
     * @param string $nombres Nuevos nombres del cliente.
     * @param string $apellidos Nuevos apellidos del cliente.
     * @param string $telefono Nuevo número de teléfono.
     *
     * @return bool True si la actualización se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al actualizar el registro.
     */
    public function actualizar($nitOriginal, $nit, $nombres, $apellidos, $telefono)
    {
        $sql = "UPDATE clientes
                SET nit = :nit,
                    nombres = :nombres,
                    apellidos = :apellidos,
                    telefono = :telefono
                WHERE nit = :nitOriginal";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(':nitOriginal', $nitOriginal);
        $stmt->bindParam(':nit', $nit);
        $stmt->bindParam(':nombres', $nombres);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':telefono', $telefono);

        return $stmt->execute();
    }

    /**
     * Elimina un cliente mediante su NIT.
     *
     * @param string $nit NIT del cliente que se desea eliminar.
     *
     * @return bool True si la operación se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al eliminar el registro.
     */
    public function eliminar($nit)
    {
        $sql = "DELETE FROM clientes
                WHERE nit = :nit";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bindParam(':nit', $nit);

        return $stmt->execute();
    }
}