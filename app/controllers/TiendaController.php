<?php

require_once 'app/models/Categoria.php';
require_once 'app/models/Producto.php';

/**
 * Controlador encargado de mostrar la tienda y el catálogo de productos.
 *
 * Permite consultar las categorías, mostrar los productos disponibles
 * y filtrar el catálogo mediante búsquedas y categorías seleccionadas.
 */
class TiendaController
{
    /**
     * Muestra la página principal de la tienda.
     *
     * Obtiene todas las categorías registradas y carga la vista principal.
     *
     * @return void
     */
    public function index()
    {
        $categoriaModel = new Categoria();

        $categorias = $categoriaModel->obtenerTodos();

        require_once 'app/views/tienda/index.php';
    }

    /**
     * Muestra el catálogo de productos con opciones de filtrado.
     *
     * Obtiene los productos y las categorías, y permite filtrar los
     * resultados por código, nombre o categoría seleccionada.
     *
     * @return void
     */
    public function catalogo()
    {
        $productoModel = new Producto();
        $categoriaModel = new Categoria();

        // Obtener todos los productos.
        $productos = $productoModel->obtenerTodos();

        // Obtener todas las categorías.
        $categorias = $categoriaModel->obtenerTodos();

        // Obtener el texto de búsqueda.
        $busqueda = trim($_GET['buscar'] ?? '');

        // Obtener la categoría seleccionada.
        $categoriaSeleccionada = $_GET['categoria'] ?? '';

        // Filtrar los productos.
        $productosFiltrados = array_filter(
            $productos,
            function ($producto) use ($busqueda, $categoriaSeleccionada) {

                // Buscar por código o nombre.
                $coincideBusqueda = true;

                if ($busqueda !== '') {

                    $texto = mb_strtolower(
                        $producto['codigo'] . ' ' . $producto['nombre'],
                        'UTF-8'
                    );

                    $termino = mb_strtolower($busqueda, 'UTF-8');

                    $coincideBusqueda = mb_strpos($texto, $termino) !== false;
                }

                // Filtrar por categoría.
                $coincideCategoria = true;

                if ($categoriaSeleccionada !== '') {

                    $coincideCategoria =
                        (string) $producto['categoria_id'] ===
                        (string) $categoriaSeleccionada;
                }

                return $coincideBusqueda && $coincideCategoria;
            }
        );

        // Cargar la vista del catálogo.
        require_once 'app/views/tienda/catalogo.php';
    }
}
?>