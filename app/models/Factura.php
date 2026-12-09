
<?php

require_once 'Conexion.php';

/**
 * Gestiona el registro y las consultas de facturas de EcoFerre.
 *
 * Permite registrar compras completas, consultar facturas
 * y obtener los detalles de los productos vendidos.
 *
 * El registro de una compra utiliza transacciones para mantener
 * la consistencia entre facturas, detalles e inventario.
 *
 * @package EcoFerre
 */
class Factura
{
    /**
     * Conexión a la base de datos.
     *
     * @var PDO
     */
    private $conexion;

    /**
     * Nombre de la tabla principal de facturas.
     *
     * @var string
     */
    private $tabla = 'facturas';

    /**
     * Inicializa el modelo de facturación.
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
     * Registra una compra completa en el sistema.
     *
     * Valida los productos y sus existencias, registra la cabecera
     * de la factura y sus detalles, y descuenta las cantidades
     * correspondientes del inventario.
     *
     * Todas las operaciones se ejecutan dentro de una transacción.
     * Si ocurre un error, los cambios se revierten.
     *
     * @param array<string, mixed> $datos Datos de facturación del comprador.
     * @param array<int|string, mixed> $carrito Productos y cantidades de la compra.
     *
     * @return array{id: string, numero: string, total: float}
     *         Identificador, número y total de la factura registrada.
     *
     * @throws Exception Si el carrito está vacío, los datos son inválidos,
     *                   un producto no existe o no hay existencias suficientes.
     * @throws Throwable Si ocurre un error durante el registro de la compra.
     */
    public function registrarCompra($datos, $carrito)
    {
        if (empty($carrito) || !is_array($carrito)) {
            throw new Exception('El carrito esta vacio.');
        }

        $this->conexion->beginTransaction();

        try {

            $productos = [];
            $total = 0;

            // Consultar los productos y bloquear sus registros.
            foreach ($carrito as $id => $cantidad) {

                $id = filter_var($id, FILTER_VALIDATE_INT);

                if (!$id || !is_numeric($cantidad)) {
                    throw new Exception('Datos de producto invalidos.');
                }

                $cantidad = round((float) $cantidad, 2);

                if ($cantidad <= 0) {
                    throw new Exception('La cantidad debe ser mayor que cero.');
                }

                $sql = "SELECT id, nombre, precio_venta, stock
                        FROM productos
                        WHERE id = :id
                        FOR UPDATE";

                $stmt = $this->conexion->prepare($sql);
                $stmt->execute([':id' => $id]);

                $producto = $stmt->fetch();

                if (!$producto) {
                    throw new Exception('Uno de los productos ya no existe.');
                }

                if ($cantidad > (float) $producto['stock']) {
                    throw new Exception(
                        'Existencias insuficientes para: ' .
                        $producto['nombre']
                    );
                }

                $precio = round((float) $producto['precio_venta'], 2);
                $subtotal = round($precio * $cantidad, 2);

                $producto['cantidad'] = $cantidad;
                $producto['precio_unitario'] = $precio;
                $producto['subtotal'] = $subtotal;

                $productos[] = $producto;

                $total = round($total + $subtotal, 2);
            }

            // Buscar si el comprador ya esta registrado.
            $sqlCliente = "SELECT nit
                           FROM clientes
                           WHERE nit = :nit";

            $stmtCliente = $this->conexion->prepare($sqlCliente);

            $stmtCliente->execute([
                ':nit' => $datos['nit']
            ]);

            $clienteId = $stmtCliente->fetchColumn();

            // Si no existe, la factura no se vincula a un cliente registrado.
            if ($clienteId === false) {
                $clienteId = null;
            }

            // Generar un numero unico para la factura.
            $numeroFactura = 'ECO-' .
                date('YmdHis') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            // Registrar la cabecera de la factura.
            $sqlFactura = "INSERT INTO {$this->tabla}
                (
                    numero_factura,
                    cliente_id,
                    nit_facturacion,
                    nombre_facturacion,
                    telefono_facturacion,
                    total
                )
                VALUES
                (
                    :numero,
                    :cliente,
                    :nit,
                    :nombre,
                    :telefono,
                    :total
                )";

            $stmtFactura = $this->conexion->prepare($sqlFactura);

            $stmtFactura->execute([
                ':numero' => $numeroFactura,
                ':cliente' => $clienteId,
                ':nit' => $datos['nit'],
                ':nombre' => $datos['nombre'],
                ':telefono' => $datos['telefono'] ?: null,
                ':total' => number_format($total, 2, '.', '')
            ]);

            $facturaId = $this->conexion->lastInsertId();

            // Preparar el registro de los detalles.
            $sqlDetalle = "INSERT INTO detalle_factura
                (
                    factura_id,
                    producto_id,
                    cantidad,
                    precio_unitario,
                    subtotal
                )
                VALUES
                (
                    :factura,
                    :producto,
                    :cantidad,
                    :precio,
                    :subtotal
                )";

            $stmtDetalle = $this->conexion->prepare($sqlDetalle);

            // Preparar la actualizacion del inventario.

            $sqlStock = "UPDATE productos
                    SET stock = stock - :cantidad_restar
                    WHERE id = :id
                    AND stock >= :cantidad_validar";

            $stmtStock = $this->conexion->prepare($sqlStock);
            foreach ($productos as $producto) {

                $stmtDetalle->execute([
                    ':factura' => $facturaId,
                    ':producto' => $producto['id'],
                    ':cantidad' => $producto['cantidad'],
                    ':precio' => $producto['precio_unitario'],
                    ':subtotal' => $producto['subtotal']
                ]);

                $stmtStock->execute([
                    ':cantidad_restar' => $producto['cantidad'],
                    ':cantidad_validar' => $producto['cantidad'],
                    ':id' => $producto['id']
                ]);

                if ($stmtStock->rowCount() !== 1) {
                    throw new Exception(
                        'No fue posible actualizar el inventario.'
                    );
                }
            }

            // Confirmar todos los cambios.
            $this->conexion->commit();

            return [
                'id' => $facturaId,
                'numero' => $numeroFactura,
                'total' => $total
            ];

        } catch (Throwable $e) {

            // Deshacer todos los cambios si ocurre un error.
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Obtiene todas las facturas o filtra por número, NIT o nombre.
     *
     * Cuando se proporciona un término de búsqueda, consulta
     * las coincidencias en los campos correspondientes.
     *
     * @param string $busqueda Texto opcional para filtrar las facturas.
     *
     * @return array<int, array<string, mixed>> Lista de facturas.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerTodas($busqueda = '')
    {
        $sql = "SELECT id, numero_factura, fecha, nit_facturacion,
                       nombre_facturacion, telefono_facturacion,
                       total, estado
                FROM facturas";

        $parametros = [];

        $busqueda = trim($busqueda);

        if ($busqueda !== '') {
            $sql .= " WHERE numero_factura LIKE :numero
                      OR nit_facturacion LIKE :nit
                      OR nombre_facturacion LIKE :nombre";

            $valor = '%' . $busqueda . '%';

            $parametros = [
                ':numero' => $valor,
                ':nit' => $valor,
                ':nombre' => $valor
            ];
        }

        $sql .= " ORDER BY fecha DESC, id DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene los datos de una factura mediante su identificador.
     *
     * @param int $id Identificador de la factura.
     *
     * @return array<string, mixed>|false Datos de la factura o false si no existe.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerPorId($id)
    {
        $sql = "SELECT id, numero_factura, fecha, cliente_id,
                       nit_facturacion, nombre_facturacion,
                       telefono_facturacion, total, estado
                FROM facturas
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Obtiene los productos y cantidades asociados a una factura.
     *
     * Combina los registros de detalle_factura con los datos
     * correspondientes de la tabla productos.
     *
     * @param int $facturaId Identificador de la factura.
     *
     * @return array<int, array<string, mixed>> Lista de detalles de la factura.
     *
     * @throws PDOException Si ocurre un error en la consulta.
     */
    public function obtenerDetalles($facturaId)
    {
        $sql = "SELECT df.id, df.factura_id, df.producto_id,
                       df.cantidad, df.precio_unitario, df.subtotal,
                       p.codigo, p.nombre, p.unidad_medida
                FROM detalle_factura df
                INNER JOIN productos p ON p.id = df.producto_id
                WHERE df.factura_id = :factura_id
                ORDER BY df.id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([':factura_id' => $facturaId]);

        return $stmt->fetchAll();
    }
}
