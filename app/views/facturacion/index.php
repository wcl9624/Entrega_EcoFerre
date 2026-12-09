
<?php

require_once 'app/views/layouts/headerTienda.php';

?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header text-white encabezado-factura">
                    <h3 class="mb-0">Datos de facturacion</h3>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted">
                        Ingresa los datos que apareceran en tu comprobante de compra.
                    </p>

                    <?php if (!empty($_SESSION['error_facturacion'])): ?>

                        <div class="alert alert-danger">
                            <?php
                            echo htmlspecialchars(
                                $_SESSION['error_facturacion'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                            unset($_SESSION['error_facturacion']);
                            ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="index.php?page=confirmarCompra">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                        >

                        <div class="mb-3">

                            <label for="nit" class="form-label">
                                NIT o CF
                            </label>

                            <input
                                type="text"
                                name="nit"
                                id="nit"
                                class="form-control"
                                maxlength="15"
                                placeholder="Ejemplo: 1234567-8 o CF"
                                required
                            >

                            <div class="form-text">
                                Puedes utilizar tu NIT o solicitar factura como consumidor final (CF).
                            </div>
                            <div id="resultadoNit" class="form-text mt-2" aria-live="polite"></div>

                        </div>

                        <div class="mb-3">

                            <label for="nombre" class="form-label">
                                Nombre o razon social
                            </label>

                            <input
                                type="text"
                                name="nombre"
                                id="nombre"
                                class="form-control"
                                maxlength="210"
                                placeholder="Nombre completo o empresa"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label for="telefono" class="form-label">
                                Telefono (opcional)
                            </label>

                            <input
                                type="tel"
                                name="telefono"
                                id="telefono"
                                class="form-control"
                                maxlength="8"
                                pattern="[0-9]{8}"
                                placeholder="Ejemplo: 55551234"
                            >

                            <div class="form-text">
                                Ingresa 8 digitos si deseas proporcionar tu telefono.
                            </div>

                        </div>

                        <hr>

                        <h5 class="mb-3">Resumen de compra</h5>

                        <div class="table-responsive">

                            <table class="table table-sm">

                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>

                                        <?php
                                        // Consultar los datos actuales del producto.
                                        $productoModel = new Producto();
                                        $producto = $productoModel->obtenerPorId($id);

                                        if (!$producto) {
                                            continue;
                                        }

                                        $subtotal = $producto['precio_venta'] * $cantidad;
                                        ?>

                                        <tr>

                                            <td>
                                                <?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars((string) $cantidad, ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <td class="text-end">
                                                Q <?php echo number_format($subtotal, 2); ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                        <?php
                        $totalCompra = 0;

                        foreach ($_SESSION['carrito'] as $id => $cantidad) {

                            $productoModel = new Producto();
                            $producto = $productoModel->obtenerPorId($id);

                            if ($producto) {
                                $totalCompra += $producto['precio_venta'] * $cantidad;
                            }
                        }
                        ?>

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <span class="fw-bold">Total de compra:</span>

                            <span class="fs-3 fw-bold text-success">
                                Q <?php echo number_format($totalCompra, 2); ?>
                            </span>

                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2">

                            <a href="index.php?page=carrito" class="btn btn-outline-secondary">
                                Regresar al carrito
                            </a>

                            <button type="submit" class="btn btn-success">
                                Confirmar compra
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="assets/js/buscar_cliente.js"></script>
<?php

require_once 'app/views/layouts/footerTienda.php';

?>
