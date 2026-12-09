
<?php 

/** @var array $categorias */


require_once 'app/views/layouts/header.php'; ?>

<?php

$idProducto = (int) ($producto['id'] ?? 0);

$codigoProducto = htmlspecialchars(
    $producto['codigo'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$nombreProducto = htmlspecialchars(
    $producto['nombre'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$descripcionProducto = htmlspecialchars(
    $producto['descripcion'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$precioCompra = (float) ($producto['precio_compra'] ?? 0);

$precioVenta = (float) ($producto['precio_venta'] ?? 0);

$stockProducto = (float) ($producto['stock'] ?? 0);

$unidadProducto = $producto['unidad_medida'] ?? '';

$categoriaSeleccionada = (int) ($producto['categoria_id'] ?? 0);

$tokenCSRF = htmlspecialchars(
    $_SESSION['csrf_token'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

?>

<div class="eco-card">

    <h2 class="eco-title mb-2">
        Editar Producto
    </h2>

    <p class="text-muted mb-4">
        Modifique la información comercial y de inventario del producto.
    </p>


    <form method="POST"
          action="index.php?page=actualizar_producto">

        <!-- Identificador del producto -->

        <input type="hidden"
               name="id"
               value="<?= $idProducto; ?>">


        <!-- Token de seguridad CSRF -->

        <input type="hidden"
               name="csrf_token"
               value="<?= $tokenCSRF; ?>">


        <div class="row">

            <!-- Código -->

            <div class="col-md-6 mb-3">

                <label for="codigo" class="form-label">
                    Código del producto
                </label>

                <input type="text"
                       id="codigo"
                       name="codigo"
                       class="form-control"
                       value="<?= $codigoProducto; ?>"
                       maxlength="30"
                       required>

            </div>


            <!-- Nombre -->

            <div class="col-md-6 mb-3">

                <label for="nombre" class="form-label">
                    Nombre del producto
                </label>

                <input type="text"
                       id="nombre"
                       name="nombre"
                       class="form-control"
                       value="<?= $nombreProducto; ?>"
                       maxlength="150"
                       required>

            </div>

        </div>


        <!-- Descripción -->

        <div class="mb-3">

            <label for="descripcion" class="form-label">
                Descripción
            </label>

            <textarea id="descripcion"
                      name="descripcion"
                      class="form-control"
                      rows="3"><?= $descripcionProducto; ?></textarea>

        </div>


        <div class="row">

            <!-- Categoría -->

            <div class="col-md-6 mb-3">

                <label for="categoria_id" class="form-label">
                    Categoría
                </label>

                <select id="categoria_id"
                        name="categoria_id"
                        class="form-select"
                        required>

                    <option value="">
                        Seleccione una categoría
                    </option>

                    <?php foreach ($categorias as $categoria): ?>

                        <option value="<?= (int) $categoria['id']; ?>"
                                data-recargo="<?= htmlspecialchars(
                                    (string) $categoria['porcentaje_recargo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                            <?= ((int) $categoria['id'] === $categoriaSeleccionada)
                                ? 'selected'
                                : ''; ?>>

                            <?= htmlspecialchars(
                                $categoria['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                            (Recargo:
                            <?= number_format(
                                (float) $categoria['porcentaje_recargo'],
                                2
                            ); ?>%)

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Unidad de medida -->

            <div class="col-md-6 mb-3">

                <label for="unidad_medida" class="form-label">
                    Unidad de medida
                </label>

                <select id="unidad_medida"
                        name="unidad_medida"
                        class="form-select"
                        required>

                    <option value="">
                        Seleccione una unidad
                    </option>

                    <?php

                    $unidades = [
                        'unidad' => 'Unidad',
                        'metro' => 'Metro',
                        'galón' => 'Galón',
                        'litro' => 'Litro',
                        'caja' => 'Caja',
                        'paquete' => 'Paquete',
                        'juego' => 'Juego',
                        'rollo' => 'Rollo',
                        'par' => 'Par'
                    ];

                    if ($unidadProducto !== '' &&
                        !isset($unidades[$unidadProducto])) {

                        $unidades[$unidadProducto] = $unidadProducto;

                    }

                    ?>

                    <?php foreach ($unidades as $valor => $etiqueta): ?>

                        <option value="<?= htmlspecialchars(
                            $valor,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                            <?= ($unidadProducto === $valor)
                                ? 'selected'
                                : ''; ?>>

                            <?= htmlspecialchars(
                                $etiqueta,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>


        <div class="row">

            <!-- Precio de compra -->

            <div class="col-md-4 mb-3">

                <label for="precio_compra" class="form-label">
                    Precio de compra (Q)
                </label>

                <input type="number"
                       id="precio_compra"
                       name="precio_compra"
                       class="form-control"
                       min="0"
                       step="0.01"
                       value="<?= number_format($precioCompra, 2, '.', ''); ?>"
                       required>

            </div>


            <!-- Recargo -->

            <div class="col-md-4 mb-3">

                <label for="porcentaje_recargo" class="form-label">
                    Recargo de categoría
                </label>

                <input type="text"
                       id="porcentaje_recargo"
                       class="form-control"
                       value="0.00%"
                       readonly>

            </div>


            <!-- Precio de venta -->

            <div class="col-md-4 mb-3">

                <label for="precio_venta" class="form-label">
                    Precio de venta estimado (Q)
                </label>

                <input type="text"
                       id="precio_venta"
                       class="form-control fw-bold"
                       value="<?= number_format($precioVenta, 2, '.', ''); ?>"
                       readonly>

                <small class="text-muted">
                    Se recalcula según el precio de compra y la categoría.
                </small>

            </div>

        </div>


        <!-- Existencias -->

        <div class="mb-4">

            <label for="stock" class="form-label">
                Existencias actuales
            </label>

            <input type="number"
                   id="stock"
                   name="stock"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="<?= number_format($stockProducto, 2, '.', ''); ?>"
                   required>

        </div>


        <!-- Botones -->

        <button type="submit"
                class="btn btn-primary">

            Actualizar producto

        </button>

        <a href="index.php?page=productos"
           class="btn btn-secondary">

            Regresar

        </a>

    </form>

</div>


<!-- Cálculo visual del precio de venta -->

<script nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

document.addEventListener('DOMContentLoaded', function () {

    const categoria = document.getElementById('categoria_id');

    const precioCompra = document.getElementById('precio_compra');

    const porcentajeRecargo = document.getElementById('porcentaje_recargo');

    const precioVenta = document.getElementById('precio_venta');


    function calcularPrecioVenta() {

        const opcion = categoria.options[categoria.selectedIndex];

        const recargo = parseFloat(opcion.dataset.recargo) || 0;

        const compra = parseFloat(precioCompra.value) || 0;

        const venta = compra * (1 + recargo / 100);


        porcentajeRecargo.value = recargo.toFixed(2) + '%';

        precioVenta.value = venta.toFixed(2);

    }


    categoria.addEventListener('change', calcularPrecioVenta);

    precioCompra.addEventListener('input', calcularPrecioVenta);


    // Mostrar el recargo y precio de venta iniciales.

    calcularPrecioVenta();

});

</script>


<?php require_once 'app/views/layouts/footer.php'; ?>
