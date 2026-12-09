<?php

require_once 'Conexion.php';

/**
 * Gestiona las operaciones de consulta de las categorías.
 *
 * Permite obtener todas las categorías, consultar una
 * categoría por su identificador y contar los registros.
 *
 * @package EcoFerre
 */
class Categoria
{
    /**
     * Conexión a la base de datos.
     *
     * @var PDO
     */
    private $conexion;

    /**
     * Nombre de la tabla de categorías.
     *
     * @var string
     */
    private $tabla = 'categorias';

    /**
     * Inicializa el modelo de categorías.
     *
     * Obtiene la conexión mediante la clase Conexion.
     *
     * @throws PDOException Si ocurre un error al ejecutar consultas.
     */
    public function __construct()
    {
        $this->conexion = Conexion::conectar();
    }

    /**
     * Obtiene todas las categorías registradas con sus imágenes.
     *
     * Los resultados se ordenan alfabéticamente por nombre.
     *
     * @return array<int, array<string, mixed>> Lista de categorías.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerTodos()
    {
        $sql = "SELECT
                    id,
                    nombre,
                    descripcion,
                    porcentaje_recargo,
                    imagen
                FROM {$this->tabla}
                ORDER BY nombre";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene una categoría mediante su identificador.
     *
     * @param int $id Identificador de la categoría.
     *
     * @return array<string, mixed>|false Datos de la categoría
     *                                     o false si no existe.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT
                    id,
                    nombre,
                    descripcion,
                    porcentaje_recargo,
                    imagen
                FROM {$this->tabla}
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Cuenta el total de categorías registradas.
     *
     * @return array<string, mixed>|false Resultado con el total
     *                                     de categorías registradas.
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
}

?>