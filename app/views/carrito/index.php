
<?php

/** @var array $productosCarrito */
/** @var float|int $total */

require_once 'app/views/layouts/headerTienda.php';

?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="eco-title">Mi carrito de compras</h2>
            <p class="text-muted">
                Revisa los productos que deseas comprar.
            </p>
        </div>

        <a href="index.php?page=catalogo" class="btn btn-outline-primary">
            Seguir comprando
        </a>
    </div>

    <?php if (empty($productosCarrito)): ?>

        <div class="alert alert-info text-center p-5">

            <h4>Tu carrito esta vacio</h4>

            <p>No has agregado productos todavia.</p>

            <a href="index.php?page=catalogo" class="btn btn-primary">
                Explorar catalogo
            </a>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Codigo</th>
                        <th>Precio</th>
                        <th class="columna-cantidad">Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($productosCarrito as $producto): ?>

                        <tr>

                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <?php if (!empty($producto['imagen'])): ?>

                                       <img
                                            src="<?php echo htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                                            class="imagen-carrito"
                                        >

                                    <?php else: ?>

                                        <div class="bg-light text-muted p-3">
                                            Sin imagen
                                        </div>

                                    <?php endif; ?>

                                    <div>
                                        <strong>
                                            <?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($producto['categoria'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                        </small>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($producto['codigo'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>
                                Q <?php echo number_format($producto['precio_venta'], 2); ?>
                            </td>

                            <td>

                                <form method="POST" action="index.php?page=actualizarCarrito">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                                    >

                                    <input
                                        type="number"
                                        name="cantidades[<?php echo (int) $producto['id']; ?>]"
                                        value="<?php echo htmlspecialchars((string) $producto['cantidad'], ENT_QUOTES, 'UTF-8'); ?>"
                                        min="0"
                                        max="<?php echo htmlspecialchars((string) $producto['stock'], ENT_QUOTES, 'UTF-8'); ?>"
                                        step="0.01"
                                        class="form-control mb-2"
                                        required
                                    >

                                    <button type="submit" class="btn btn-sm btn-primary">
                                        Actualizar
                                    </button>

                                </form>

                                <small class="text-muted">
                                    Disponible: <?php echo htmlspecialchars((string) $producto['stock'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php echo htmlspecialchars($producto['unidad_medida'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </small>

                            </td>

                            <td class="fw-bold">
                                Q <?php echo number_format($producto['subtotal'], 2); ?>
                            </td>

                            <td>

                                <form method="POST" action="index.php?page=eliminarCarrito">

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

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="row justify-content-end mt-4">

            <div class="col-md-5 col-lg-4">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <h4 class="card-title">Resumen de compra</h4>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <span>Total:</span>

                            <strong class="fs-4 text-success">
                                Q <?php echo number_format($total, 2); ?>
                            </strong>

                        </div>

                        <hr>

                        <div class="d-grid gap-2">

                         <a
                            href="index.php?page=facturacion"
                            class="btn btn-success btn-lg"
                            >
                        Finalizar compra
                        </a>

                            <form method="POST" action="index.php?page=vaciarCarrito">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                                >

                                <button type="submit" class="btn btn-outline-danger w-100">
                                    Vaciar carrito
                                </button>

                            </form>

                        </div>

                        <small class="text-muted d-block mt-3">
                            La opcion de finalizar compra se habilitara
                            cuando implementemos el proceso de facturacion.
                        </small>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

<?php

require_once 'app/views/layouts/footerTienda.php';

?>
