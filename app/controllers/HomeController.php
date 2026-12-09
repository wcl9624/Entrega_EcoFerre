<?php

require_once 'app/models/Usuario.php';
require_once 'app/models/Cliente.php';
require_once 'app/models/Producto.php';

/**
 * Controlador encargado de gestionar la página principal.
 *
 * Obtiene los totales de usuarios, clientes y productos
 * para mostrarlos en el panel principal de EcoFerre.
 *
 * @package EcoFerre
 */
class HomeController
{
    /**
     * Muestra el panel principal del sistema.
     *
     * Consulta la cantidad de usuarios, clientes y productos
     * registrados y carga la vista correspondiente.
     *
     * @return void
     */
    public function index()
    {
        $usuarioModel = new Usuario();
        $clienteModel = new Cliente();
        $productoModel = new Producto();

        $totalUsuarios = $usuarioModel->contar();
        $totalClientes = $clienteModel->contar();
        $totalProductos = $productoModel->contar();

        require_once 'app/views/home/index.php';
    }
}