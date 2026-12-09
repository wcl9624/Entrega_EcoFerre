<?php

require_once __DIR__ . '/../../config/database.php';

/**
 * Gestiona la conexión con la base de datos de EcoFerre.
 *
 * Utiliza el patrón Singleton para reutilizar una única
 * conexión PDO durante la ejecución de la aplicación.
 *
 * @package EcoFerre
 */
class Conexion
{
    /**
     * Almacena la instancia de conexión PDO.
     *
     * @var PDO|null
     */
    private static $conexion = null;

    /**
     * Establece o recupera la conexión con la base de datos.
     *
     * Configura el modo de manejo de errores y el formato
     * de recuperación de resultados.
     *
     * @return PDO Instancia de conexión a la base de datos.
     *
     * @throws PDOException Si ocurre un error al establecer la conexión.
     */
    public static function conectar()
    {
        if (self::$conexion === null)
        {
            try
            {
                self::$conexion = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                    DB_USER,
                    DB_PASS
                );

                self::$conexion->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                self::$conexion->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );
            }
            catch(PDOException $e)
            {
                die(
                    "Error de conexión: " .
                    $e->getMessage()
                );
            }
        }

        return self::$conexion;
    }
}