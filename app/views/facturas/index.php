
<?php 

/** @var array $facturas */
/** @var string $busqueda */

require_once 'app/views/layouts/header.php'; ?>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <h2 class="eco-title">Consulta de facturas</h2>
            <p class="text-muted mb-0">
                Historial de compras realizadas en EcoFerre.
            </p>
        </div>

        <a href="index.php?page=home" class="btn btn-secondary">
            Volver al inicio
        </a>

    </div>

    <!-- Formulario de busqueda -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="index.php" class="row g-2">

                <input type="hidden" name="page" value="facturas">

                <div class="col-md-9">

                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Buscar por numero de factura, NIT o nombre..."
                        value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>"
                    >

                </div>

                <div class="col-md-3 d-flex gap-2">

                    <button type="submit" class="btn btn-primary w-100">
                        Buscar
                    </button>

                    <a href="index.php?page=facturas" class="btn btn-outline-secondary">
                        Limpiar
                    </a>

                </div>

            </form>

        </div>

    </div>

    <!-- Tabla de facturas -->

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <strong>Facturas registradas</strong>
        </div>

        <div class="card-body">

            <?php if (count($facturas) > 0): ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Numero</th>
                                <th>Fecha</th>
                                <th>NIT</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Detalle</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($facturas as $factura): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($factura['numero_factura'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= date('d/m/Y H:i', strtotime($factura['fecha'])) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($factura['nit_facturacion'] ?? 'CF', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($factura['nombre_facturacion'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="text-end">
                                        Q <?= number_format((float)$factura['total'], 2) ?>
                                    </td>

                                    <td>

                                        <?php if ($factura['estado'] === 'EMITIDA'): ?>

                                            <span class="badge bg-success">
                                                EMITIDA
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                ANULADA
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="text-center">

                                        <a
                                            href="index.php?page=detalle_factura&id=<?= (int)$factura['id'] ?>"
                                            class="btn btn-sm btn-primary"
                                        >
                                            Ver detalle
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="alert alert-info mb-0">

                    <?php if ($busqueda !== ''): ?>

                        No se encontraron facturas que coincidan con la busqueda.

                    <?php else: ?>

                        Todavia no hay facturas registradas.

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
