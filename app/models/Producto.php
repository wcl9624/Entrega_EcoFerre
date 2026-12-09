<?php

require_once 'Conexion.php';

/**
 * Gestiona las operaciones de consulta y mantenimiento de productos.
 *
 * Permite listar, buscar, contar, verificar códigos, registrar,
 * actualizar y eliminar productos del inventario de EcoFerre.
 *
 * @package EcoFerre
 */
class Producto
{
    /**
     * Conexión a la base de datos.
     *
     * @var PDO
     */
    private $conexion;

    /**
     * Nombre de la tabla de productos.
     *
     * @var string
     */
    private $tabla = 'productos';

    /**
     * Inicializa el modelo de productos.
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
     * Obtiene todos los productos con su categoría e imagen.
     *
     * Combina los datos de productos y categorías y ordena
     * los resultados por identificador.
     *
     * @return array<int, array<string, mixed>> Lista de productos.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerTodos()
    {
        $sql = "SELECT
                    p.id,
                    p.codigo,
                    p.nombre,
                    p.descripcion,
                    p.precio_compra,
                    p.precio_venta,
                    p.stock,
                    p.unidad_medida,
                    p.categoria_id,
                    p.imagen,
                    c.nombre AS categoria,
                    c.porcentaje_recargo
                FROM {$this->tabla} p
                INNER JOIN categorias c ON p.categoria_id = c.id
                ORDER BY p.id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un producto mediante su identificador.
     *
     * Incluye información de la categoría correspondiente.
     *
     * @param int $id Identificador del producto.
     *
     * @return array<string, mixed>|false Datos del producto o false si no existe.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT
                    p.*,
                    c.nombre AS categoria,
                    c.porcentaje_recargo
                FROM {$this->tabla} p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Cuenta el total de productos registrados.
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
     * Comprueba si un código de producto ya está registrado.
     *
     * Permite excluir un producto mediante su identificador,
     * por ejemplo, durante la actualización de sus datos.
     *
     * @param string $codigo Código que se desea comprobar.
     * @param int|null $idExcluir Identificador del producto que se excluye,
     *                            si corresponde.
     *
     * @return bool True si el código ya existe; false en caso contrario.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function codigoExiste($codigo, $idExcluir = null)
    {
        $sql = "SELECT COUNT(*)
                FROM {$this->tabla}
                WHERE codigo = :codigo";

        if ($idExcluir !== null) {
            $sql .= " AND id != :id";
        }

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':codigo', $codigo);

        if ($idExcluir !== null) {
            $stmt->bindValue(':id', $idExcluir, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Registra un producto nuevo en la base de datos.
     *
     * @param array<string, mixed> $datos Datos del producto que se desea registrar.
     *
     * @return bool True si el registro se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al insertar el producto.
     */
    public function insertar($datos)
    {
        $sql = "INSERT INTO {$this->tabla}
                (
                    codigo,
                    nombre,
                    descripcion,
                    precio_compra,
                    precio_venta,
                    stock,
                    unidad_medida,
                    categoria_id
                )
                VALUES
                (
                    :codigo,
                    :nombre,
                    :descripcion,
                    :precio_compra,
                    :precio_venta,
                    :stock,
                    :unidad_medida,
                    :categoria_id
                )";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ':codigo' => $datos['codigo'],
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio_compra' => $datos['precio_compra'],
            ':precio_venta' => $datos['precio_venta'],
            ':stock' => $datos['stock'],
            ':unidad_medida' => $datos['unidad_medida'],
            ':categoria_id' => $datos['categoria_id']
        ]);
    }

    /**
     * Actualiza los datos de un producto existente.
     *
     * @param int $id Identificador del producto que se actualizará.
     * @param array<string, mixed> $datos Nuevos datos del producto.
     *
     * @return bool True si la actualización se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al actualizar el producto.
     */
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE {$this->tabla}
                SET
                    codigo = :codigo,
                    nombre = :nombre,
                    descripcion = :descripcion,
                    precio_compra = :precio_compra,
                    precio_venta = :precio_venta,
                    stock = :stock,
                    unidad_medida = :unidad_medida,
                    categoria_id = :categoria_id
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':codigo' => $datos['codigo'],
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio_compra' => $datos['precio_compra'],
            ':precio_venta' => $datos['precio_venta'],
            ':stock' => $datos['stock'],
            ':unidad_medida' => $datos['unidad_medida'],
            ':categoria_id' => $datos['categoria_id']
        ]);
    }

    /**
     * Elimina un producto mediante su identificador.
     *
     * @param int $id Identificador del producto que se desea eliminar.
     *
     * @return bool True si la operación se ejecuta correctamente.
     *
     * @throws PDOException Si ocurre un error al eliminar el producto.
     */
    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->tabla}
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}

?>