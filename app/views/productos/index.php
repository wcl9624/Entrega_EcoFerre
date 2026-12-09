
<?php

/** @var array $productos */
/** @var float|int $totalExistencias */

// Identificar si el usuario tiene permisos de administrador.
$esAdministrador = (
    ($_SESSION['usuario']['rol'] ?? '') === 'administrador'
);

require_once 'app/views/layouts/header.php';

$mensaje = $_GET['mensaje'] ?? '';

if (!is_string($mensaje)) {
    $mensaje = '';
}

$mensajes = [

    'ok' => [
        'tipo' => 'success',
        'texto' => 'Producto agregado correctamente.'
    ],

    'actualizado' => [
        'tipo' => 'success',
        'texto' => 'Producto actualizado correctamente.'
    ],

    'eliminado' => [
        'tipo' => 'success',
        'texto' => 'Producto eliminado correctamente.'
    ],

    'error' => [
        'tipo' => 'danger',
        'texto' => 'No se pudo completar la operación con el producto.'
    ],

    'campos_invalidos' => [
        'tipo' => 'warning',
        'texto' => 'Verifique los datos ingresados. Algunos campos son incorrectos.'
    ],

    'codigo_duplicado' => [
        'tipo' => 'warning',
        'texto' => 'El código ingresado ya pertenece a otro producto.'
    ],

    'producto_facturado' => [
        'tipo' => 'warning',
        'texto' => 'No se puede eliminar este producto porque está relacionado con una factura.'
    ]

];

?>

<?php if (isset($mensajes[$mensaje])): ?>

    <div class="alert alert-<?= $mensajes[$mensaje]['tipo']; ?> alert-dismissible fade show"
         role="alert">

        <?= htmlspecialchars($mensajes[$mensaje]['texto'], ENT_QUOTES, 'UTF-8'); ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar">
        </button>

    </div>

<?php endif; ?>


<div class="eco-card">

    <!-- Encabezado -->

    <div class="row align-items-center mb-4">

        <div class="col-auto">

            <img src="assets/images/productos.png"
                 alt="Productos"
                 class="img-fluid imagen-producto">

        </div>

        <div class="col">

            <h1 class="eco-title fw-bold mb-0">
                Listado de Productos
            </h1>

            <p class="text-muted mb-0">
                Administración del catálogo e inventario de EcoFerre.
            </p>

        </div>

    </div>


    <!-- Buscador y contadores -->

    <div class="row mb-4 align-items-center g-3">

        <div class="col-lg-6 col-md-12">

            <input type="text"
                   id="buscarProducto"
                   class="form-control"
                   placeholder="Buscar por código, nombre, descripción o categoría">

        </div>

        <div class="col-lg-6 col-md-12">

            <div class="d-flex justify-content-lg-end justify-content-start align-items-center flex-wrap gap-2">

                <span id="contadorProductos"
                      class="badge bg-success fs-6 px-3 py-2">

                    Total registros: <?= count($productos); ?>

                </span>

                <span class="badge bg-primary fs-6 px-3 py-2">

                    Existencias: <?= number_format($totalExistencias, 2); ?>

                </span>

            </div>

        </div>

    </div>


    <!-- Tabla de productos -->

    <div class="table-responsive">

        <table id="tablaProductos"
               class="table table-striped table-bordered table-hover align-middle">

            <thead class="table-dark">

                <tr>

                    <th>Código</th>

                    <th>Producto</th>

                    <th>Categoría</th>

                    <th>Precio compra</th>

                    <th>Precio venta</th>

                    <th>Existencias</th>

                    <?php if ($esAdministrador): ?>

                        <th>Editar</th>

                        <th>Eliminar</th>

                    <?php endif; ?>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($productos as $producto): ?>

                    <?php

                    $id = (int) $producto['id'];

                    $codigo = htmlspecialchars(
                        $producto['codigo'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $nombre = htmlspecialchars(
                        $producto['nombre'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $descripcion = htmlspecialchars(
                        $producto['descripcion'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $categoria = htmlspecialchars(
                        $producto['categoria'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $unidad = htmlspecialchars(
                        $producto['unidad_medida'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $precioCompra = (float) $producto['precio_compra'];

                    $precioVenta = (float) $producto['precio_venta'];

                    $stock = (float) $producto['stock'];

                    ?>

                    <tr>

                        <!-- Código -->

                        <td>
                            <?= $codigo; ?>
                        </td>


                        <!-- Producto y descripción -->

                        <td>

                            <strong>
                                <?= $nombre; ?>
                            </strong>

                            <br>

                            <small class="text-muted">
                                <?= $descripcion; ?>
                            </small>

                        </td>


                        <!-- Categoría -->

                        <td>
                            <?= $categoria; ?>
                        </td>


                        <!-- Precio de compra -->

                        <td class="text-end text-nowrap">

                            Q <?= number_format($precioCompra, 2); ?>

                        </td>


                        <!-- Precio de venta -->

                        <td class="text-end text-nowrap">

                            <strong>
                                Q <?= number_format($precioVenta, 2); ?>
                            </strong>

                        </td>


                        <!-- Existencias -->

                        <td class="text-end text-nowrap">

                            <?= number_format($stock, 2); ?>

                            <small class="text-muted">
                                <?= $unidad; ?>
                            </small>

                        </td>


                        <?php if ($esAdministrador): ?>

                            <!-- Editar -->

                            <td class="text-center">

                                <a href="index.php?page=editar_producto&amp;id=<?= $id; ?>"
                                   class="btn btn-warning btn-sm">

                                    Editar

                                </a>

                            </td>


                            <!-- Eliminar -->

                            <td class="text-center">

                                <form method="POST"
                                      action="index.php?page=eliminar_producto">
                                      
                                    <input type="hidden"
                                           name="id"
                                           value="<?= $id; ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars(
                                               $_SESSION['csrf_token'] ?? '',
                                               ENT_QUOTES,
                                               'UTF-8'
                                           ); ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">

                                        Eliminar

                                    </button>

                                </form>

                            </td>

                        <?php endif; ?>

                    </tr>

                <?php endforeach; ?>


                <!-- Cuando no existen productos -->

                <?php if (empty($productos)): ?>

                    <tr>

                        <td colspan="<?= $esAdministrador ? 8 : 6; ?>"
                            class="text-center">

                            No hay productos registrados.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- Buscador dinamico -->

<script nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('buscarProducto');
    const contador = document.getElementById('contadorProductos');
    const filas = document.querySelectorAll('#tablaProductos tbody tr');
    const totalRegistros = <?= count($productos); ?>;

    input.addEventListener('input', function () {

        const filtro = this.value.trim().toLowerCase();
        let visibles = 0;

        filas.forEach(function (fila) {

            const texto = fila.innerText.toLowerCase();

            if (texto.includes(filtro)) {

                fila.style.display = '';
                visibles++;

            } else {

                fila.style.display = 'none';

            }

        });

        if (filtro === '') {

            contador.textContent = 'Total registros: ' + totalRegistros;

        } else {

            contador.textContent = 'Registros visibles: ' + visibles;

        }

    });

    // Confirmar antes de eliminar un producto.
    const formulariosEliminar = document.querySelectorAll(
        'form[action="index.php?page=eliminar_producto"]'
    );

    formulariosEliminar.forEach(function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            if (!window.confirm('¿Está seguro de que desea eliminar este producto?')) {
                evento.preventDefault();
            }
        });
    });

});

</script>


<?php require_once 'app/views/layouts/footer.php'; ?>
