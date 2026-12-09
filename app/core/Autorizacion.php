
<?php

/**
 * Centraliza y administra las reglas de autorización de EcoFerre.
 *
 * Determina qué rutas pueden ser utilizadas según el rol
 * del usuario autenticado.
 *
 * @package EcoFerre
 */
class Autorizacion
{
    /**
     * Lista de rutas que requieren permisos de administrador.
     *
     * @var string[]
     */
    private const RUTAS_SOLO_ADMINISTRADOR = [
        'usuarios',
        'agregar_usuario',
        'editar_usuario',
        'actualizar_usuario',
        'eliminar_usuario',
        'guardar_usuario',
        'asignar_acceso',
        'guardar_acceso',
        'desactivar_cuenta',
        'reactivar_cuenta',
        'agregar_cliente',
        'guardar_cliente',
        'editar_cliente',
        'actualizar_cliente',
        'eliminar_cliente',
        'agregar_producto',
        'guardar_producto',
        'editar_producto',
        'actualizar_producto',
        'eliminar_producto',
        'facturas',
        'detalle_factura',
        'imprimir_factura'
    ];

    /**
     * Comprueba si un usuario puede acceder a una ruta
     * según su rol.
     *
     * @param string $ruta Nombre de la ruta solicitada.
     * @param string $rol Rol del usuario autenticado.
     *
     * @return bool True si tiene permiso; false en caso contrario.
     */
    public static function puedeAcceder(string $ruta, string $rol): bool
    {
        if (in_array($ruta, self::RUTAS_SOLO_ADMINISTRADOR, true)) {
            return $rol === 'administrador';
        }

        return true;
    }

    /**
     * Comprueba si una ruta está restringida exclusivamente
     * a usuarios con rol de administrador.
     *
     * @param string $ruta Nombre de la ruta que se desea comprobar.
     *
     * @return bool True si requiere administrador; false en caso contrario.
     */
    public static function requiereAdministrador(string $ruta): bool
    {
        return in_array($ruta, self::RUTAS_SOLO_ADMINISTRADOR, true);
    }
}
