<?php

/**
 * Pruebas automatizadas del sistema de autorización.
 *
 * Comprueba los permisos de administradores y usuarios normales
 * para acceder a las diferentes funcionalidades de EcoFerre.
 *
 * @package EcoFerre\Tests
 */

require_once __DIR__ . '/../app/core/Autorizacion.php';

use PHPUnit\Framework\TestCase;

/**
 * Verifica las reglas de acceso definidas en Autorizacion.
 */
class AutorizacionTest extends TestCase
{
    /**
     * Comprueba que el administrador pueda gestionar clientes.
     *
     * @return void
     */
    public function testAdministradorPuedeAccederAGestionDeClientes(): void
    {
        $this->assertTrue(
            Autorizacion::puedeAcceder('agregar_cliente', 'administrador')
        );
    }

    /**
     * Comprueba que un usuario normal no pueda agregar clientes.
     *
     * @return void
     */
    public function testUsuarioNormalNoPuedeAgregarClientes(): void
    {
        $this->assertFalse(
            Autorizacion::puedeAcceder('agregar_cliente', 'usuario')
        );
    }

    /**
     * Comprueba que un usuario normal pueda consultar clientes.
     *
     * @return void
     */
    public function testUsuarioNormalPuedeConsultarClientes(): void
    {
        $this->assertTrue(
            Autorizacion::puedeAcceder('clientes', 'usuario')
        );
    }

    /**
     * Comprueba que un usuario normal pueda consultar productos.
     *
     * @return void
     */
    public function testUsuarioNormalPuedeConsultarProductos(): void
    {
        $this->assertTrue(
            Autorizacion::puedeAcceder('productos', 'usuario')
        );
    }

    /**
     * Comprueba que un usuario normal no pueda eliminar productos.
     *
     * @return void
     */
    public function testUsuarioNormalNoPuedeEliminarProductos(): void
    {
        $this->assertFalse(
            Autorizacion::puedeAcceder('eliminar_producto', 'usuario')
        );
    }

    /**
     * Comprueba que el administrador pueda consultar facturas.
     *
     * @return void
     */
    public function testAdministradorPuedeConsultarFacturas(): void
    {
        $this->assertTrue(
            Autorizacion::puedeAcceder('facturas', 'administrador')
        );
    }

    /**
     * Comprueba que un usuario normal no pueda consultar facturas.
     *
     * @return void
     */
    public function testUsuarioNormalNoPuedeConsultarFacturas(): void
    {
        $this->assertFalse(
            Autorizacion::puedeAcceder('facturas', 'usuario')
        );
    }

    /**
     * Comprueba que la tienda pública no requiera permisos de administrador.
     *
     * @return void
     */
    public function testRutaPublicaNoRequiereAdministrador(): void
    {
        $this->assertFalse(
            Autorizacion::requiereAdministrador('tienda')
        );
    }
}