
<?php

/** @var string $busqueda */
/** @var array $categorias */
/** @var array $productosFiltrados */


require_once 'app/views/layouts/headerTienda.php';

?>

<!-- ==========================================
     ENCABEZADO DEL CATALOGO
========================================== -->

<section class="text-center mb-4">

    <h1 class="eco-title">
        Nuestro catalogo
    </h1>

    <p class="text-muted">
        Encuentra los productos que necesitas para tus proyectos.
    </p>

</section>


<!-- ==========================================
     BUSQUEDA Y FILTROS
========================================== -->

<section class="card shadow-sm p-3 mb-4">

    <form method="GET" action="index.php">

        <input type="hidden" name="page" value="catalogo">

        <div class="row g-3 align-items-end">

            <div class="col-md-6">

                <label for="buscar" class="form-label fw-bold">
                    Buscar producto
                </label>

                <input
                    type="text"
                    name="buscar"
                    id="buscar"
                    class="form-control"
                    placeholder="Escribe el nombre o codigo..."
                    value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8'); ?>"
                >

            </div>


            <div class="col-md-4">

                <label for="categoria" class="form-label fw-bold">
                    Filtrar por categoria
                </label>

                <select name="categoria" id="categoria" class="form-select">

                    <option value="">
                        Todas las categorias
                    </option>

                    <?php foreach ($categorias as $categoria): ?>

                        <option
                            value="<?php echo $categoria['id']; ?>"
                            <?php echo ((string) $categoriaSeleccionada === (string) $categoria['id']) ? 'selected' : ''; ?>
                        >

                            <?php echo htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8'); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="col-md-2">

                <button type="submit" class="btn btn-tienda w-100">
                    Buscar
                </button>

            </div>

        </div>

    </form>

    <div class="mt-3">

        <a href="index.php?page=catalogo"
           class="text-decoration-none">

            Limpiar filtros

        </a>

    </div>

</section>


<!-- ==========================================
     RESULTADOS DEL CATALOGO
========================================== -->

<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="fw-bold mb-0">
            Productos disponibles
        </h4>

        <span class="badge bg-secondary">

            <?php echo count($productosFiltrados); ?> productos

        </span>

    </div>


    <?php if (!empty($productosFiltrados)): ?>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

            <?php foreach ($productosFiltrados as $producto): ?>

                <div class="col">

                    <div class="card tienda-producto h-100 shadow-sm">

                        <?php if (!empty($producto['imagen'])): ?>

                            <img
                                src="<?php echo htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="card-img-top"
                                alt="<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="card-img-top imagen-catalogo"
                            >

                        <?php else: ?>

                            <div class="bg-light d-flex align-items-center justify-content-center espacio-sin-imagen">

                                <span class="text-muted">
                                    Imagen no disponible
                                </span>

                            </div>

                        <?php endif; ?>


                        <div class="card-body d-flex flex-column">

                            <small class="text-muted">
                                Codigo:
                                <?php echo htmlspecialchars($producto['codigo'], ENT_QUOTES, 'UTF-8'); ?>
                            </small>


                            <h5 class="card-title fw-bold mt-2">

                                <?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?>

                            </h5>


                            <p class="small text-muted mb-2">

                                <?php echo htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8'); ?>

                            </p>


                            <p class="card-text small">

                                <?php

                                $descripcion = $producto['descripcion'] ?? '';

                                echo htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8');

                                ?>

                            </p>


                            <div class="mt-auto">

                                <h5 class="tienda-precio fw-bold">

                                    Q <?php echo number_format((float) $producto['precio_venta'], 2); ?>

                                </h5>


                                <?php if ((float) $producto['stock'] > 0): ?>

                                    <p class="tienda-stock small">

                                        Existencias:
                                        <?php echo htmlspecialchars((string) $producto['stock'], ENT_QUOTES, 'UTF-8'); ?>

                                        <?php echo htmlspecialchars($producto['unidad_medida'], ENT_QUOTES, 'UTF-8'); ?>

                                    </p>

                                    
                                    <?php if ($producto['stock'] > 0): ?>

                                    <form method="POST" action="index.php?page=agregarCarrito">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                                        >

                                        <input
                                        type="hidden"
                                        name="producto_id"
                                        value="<?php echo (int) $producto['id']; ?>"
                                        >

                                        <div class="input-group mb-2">

                                            <span class="input-group-text">Cantidad</span>

                                            <input
                                                type="number"
                                                name="cantidad"
                                                value="1"
                                                min="0.01"
                                                max="<?php echo htmlspecialchars((string) $producto['stock'], ENT_QUOTES, 'UTF-8'); ?>"
                                                step="0.01"
                                                class="form-control"
                                                required
                                            >

                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">
                                            Agregar al carrito
                                        </button>

                                    </form>

<?php else: ?>

    <button type="button" class="btn btn-secondary w-100" disabled>
        Producto agotado
    </button>

<?php endif; ?>


                                <?php else: ?>

                                    <p class="text-danger small fw-bold">
                                        Producto agotado
                                    </p>

                                    <button class="btn btn-secondary w-100" disabled>

                                        No disponible

                                    </button>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-warning text-center">

            No se encontraron productos con los criterios seleccionados.

        </div>

    <?php endif; ?>

</section>


<?php

require_once 'app/views/layouts/footerTienda.php';

?>
