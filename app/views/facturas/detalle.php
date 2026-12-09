
<?php

/** @var array $factura */
/** @var array $detalles */

require_once 'app/views/layouts/header.php';

?>

<div class="container mt-4 mb-5">

    <!-- Encabezado -->


<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <div>
        <h2 class="eco-title">Detalle de factura</h2>
        <p class="text-muted mb-0">
            Informacion de la compra realizada.
        </p>
    </div>

  
    <div class="d-flex gap-2 flex-wrap">

        <a href="index.php?page=imprimir_factura&id=<?= (int)$factura['id'] ?>"
        class="btn btn-primary">

            Imprimir factura

        </a>

        <a href="index.php?page=facturas" class="btn btn-secondary">
            Volver a facturas
        </a>

    </div>

    </div>

</div>


    <!-- Informacion de la factura -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <strong>Datos de facturacion</strong>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">

                    <strong>Numero de factura:</strong><br>

                    <?= htmlspecialchars($factura['numero_factura'], ENT_QUOTES, 'UTF-8') ?>

                </div>

                <div class="col-md-6">

                    <strong>Fecha:</strong><br>

                    <?= date('d/m/Y H:i', strtotime($factura['fecha'])) ?>

                </div>

                <div class="col-md-6">

                    <strong>NIT:</strong><br>

                    <?= htmlspecialchars($factura['nit_facturacion'] ?? 'CF', ENT_QUOTES, 'UTF-8') ?>

                </div>

                <div class="col-md-6">

                    <strong>Nombre del comprador:</strong><br>

                    <?= htmlspecialchars($factura['nombre_facturacion'], ENT_QUOTES, 'UTF-8') ?>

                </div>

                <div class="col-md-6">

                    <strong>Telefono:</strong><br>

                    <?= htmlspecialchars($factura['telefono_facturacion'] ?? 'No registrado', ENT_QUOTES, 'UTF-8') ?>

                </div>

                <div class="col-md-6">

                    <strong>Estado:</strong><br>

                    <?php if ($factura['estado'] === 'EMITIDA'): ?>

                        <span class="badge bg-success">EMITIDA</span>

                    <?php else: ?>

                        <span class="badge bg-secondary">ANULADA</span>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <!-- Productos facturados -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <strong>Productos de la factura</strong>
        </div>

        <div class="card-body">

            <?php if (count($detalles) > 0): ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Codigo</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Subtotal</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($detalles as $detalle): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($detalle['codigo'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($detalle['nombre'] ?? 'Producto no disponible', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= number_format((float)$detalle['cantidad'], 2) ?>
                                        <?= htmlspecialchars($detalle['unidad_medida'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="text-end">
                                        Q <?= number_format((float)$detalle['precio_unitario'], 2) ?>
                                    </td>

                                    <td class="text-end">
                                        Q <?= number_format((float)$detalle['subtotal'], 2) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="alert alert-warning mb-0">
                    Esta factura no tiene productos registrados.
                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- Total de la factura -->

    <div class="row justify-content-end">

        <div class="col-md-5 col-lg-4">

            <div class="card shadow-sm">

                <div class="card-body text-end">

                    <h5 class="text-muted">Total de la compra</h5>

                    <h2 class="text-success fw-bold">
                        Q <?= number_format((float)$factura['total'], 2) ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
