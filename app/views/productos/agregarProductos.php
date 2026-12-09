<?php 
/** @var array $categorias */

require_once 'app/views/layouts/header.php'; ?>

<div class="eco-card">

    <h2 class="eco-title mb-2">
        Agregar Producto
    </h2>

    <p class="text-muted mb-4">
        Ingrese la información comercial y de inventario del producto.
    </p>

    <form method="POST"
          action="index.php?page=guardar_producto">

        <!-- Token de seguridad CSRF -->

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(
                   $_SESSION['csrf_token'] ?? '',
                   ENT_QUOTES,
                   'UTF-8'
               ); ?>">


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
                       maxlength="30"
                       placeholder="Ejemplo: ECO-0054"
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
                      rows="3"></textarea>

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
                                ); ?>">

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

                    <option value="unidad">Unidad</option>
                    <option value="metro">Metro</option>
                    <option value="galón">Galón</option>
                    <option value="litro">Litro</option>
                    <option value="caja">Caja</option>
                    <option value="paquete">Paquete</option>
                    <option value="juego">Juego</option>
                    <option value="rollo">Rollo</option>
                    <option value="par">Par</option>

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
                       placeholder="0.00"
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
                       value="0.00"
                       readonly>

                <small class="text-muted">
                    Calculado automáticamente.
                </small>

            </div>

        </div>


        <!-- Existencias -->

        <div class="mb-4">

            <label for="stock" class="form-label">
                Existencias iniciales
            </label>

            <input type="number"
                   id="stock"
                   name="stock"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="0.00"
                   required>

            <small class="text-muted">
                Puede ingresar cantidades enteras o decimales.
            </small>

        </div>


        <!-- Botones -->

        <button type="submit"
                class="btn btn-success">

            Guardar producto

        </button>

        <a href="index.php?page=productos"
           class="btn btn-secondary">

            Regresar

        </a>

    </form>

</div>


<!-- Calculo visual del precio de venta -->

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

});

</script>

<?php require_once 'app/views/layouts/footer.php'; ?>