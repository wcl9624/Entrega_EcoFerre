<?php

require_once 'app/models/Factura.php';

/**
 * Controlador encargado de consultar y mostrar las facturas.
 *
 * Administra el listado de facturas, la consulta de sus detalles
 * y la presentación de las facturas en formato de impresión.
 * Todas estas funciones están restringidas al administrador.
 *
 * @package EcoFerre
 */
class FacturasController
{
    /**
     * Verifica que el usuario tenga acceso de administrador.
     *
     * Si no existe una sesión iniciada o el usuario no tiene
     * el rol de administrador, rechaza el acceso.
     *
     * @return void
     */
    private function verificarAcceso()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['usuario']) ||
            ($_SESSION['usuario']['rol'] ?? '') !== 'administrador'
        ) {
            http_response_code(403);
            exit('Acceso denegado. Esta sección es exclusiva del administrador.');
        }
    }

    /**
     * Muestra el listado de facturas registradas.
     *
     * Verifica los permisos del usuario y obtiene las facturas
     * mediante el modelo Factura. Permite filtrar los resultados
     * utilizando el parámetro de búsqueda.
     *
     * @return void
     */
    public function index()
    {
        $this->verificarAcceso();

        $busqueda = trim($_GET['buscar'] ?? '');

        $modelo = new Factura();

        $facturas = $modelo->obtenerTodas($busqueda);

        require_once 'app/views/facturas/index.php';
    }

    /**
     * Muestra el detalle de una factura.
     *
     * Valida el identificador recibido, recupera los datos
     * de la factura y consulta los productos asociados.
     *
     * @return void
     */
    public function detalle()
    {
        $this->verificarAcceso();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            header('Location: index.php?page=facturas');
            exit;
        }

        $modelo = new Factura();

        $factura = $modelo->obtenerPorId($id);

        if (!$factura) {
            header('Location: index.php?page=facturas');
            exit;
        }

        $detalles = $modelo->obtenerDetalles($id);

        require_once 'app/views/facturas/detalle.php';
    }

    /**
     * Muestra una factura en formato de impresión.
     *
     * Verifica los permisos del usuario, valida el identificador
     * y recupera la información de la factura y sus detalles
     * para presentar la vista correspondiente.
     *
     * @return void
     */
    public function imprimir()
    {
        $this->verificarAcceso();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            header('Location: index.php?page=facturas');
            exit;
        }

        $modelo = new Factura();

        $factura = $modelo->obtenerPorId($id);

        if (!$factura) {
            header('Location: index.php?page=facturas');
            exit;
        }

        $detalles = $modelo->obtenerDetalles($id);

        require_once 'app/views/facturas/imprimir.php';
    }
}