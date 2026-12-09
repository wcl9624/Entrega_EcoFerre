
<?php

/** @var array $clientes */

// Identificar si el usuario tiene permisos de administrador.
$esAdministrador = (
    ($_SESSION['usuario']['rol'] ?? '') === 'administrador'
);

require_once 'app/views/layouts/header.php';

// Preparar mensajes segun el resultado de la operacion.
$mensajes = [
    'ok' => ['success', 'Cliente agregado correctamente.'],
    'actualizado' => ['success', 'Cliente actualizado correctamente.'],
    'eliminado' => ['success', 'Cliente eliminado correctamente.'],
    'error' => ['danger', 'No se pudo completar la operacion.'],
    'campos_vacios' => ['warning', 'Todos los campos son obligatorios.']
];

$mensajeActual = $_GET['mensaje'] ?? '';

if (!is_string($mensajeActual)) {
    $mensajeActual = '';
}

?>

<?php if (isset($mensajes[$mensajeActual])): ?>

    <div class="alert alert-<?= $mensajes[$mensajeActual][0]; ?> alert-dismissible fade show">

        <?= htmlspecialchars($mensajes[$mensajeActual][1], ENT_QUOTES, 'UTF-8'); ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar">
        </button>

    </div>

<?php endif; ?>


<div class="eco-card">

    <div class="row align-items-center mb-4">

        <div class="col-auto">

            <img src="assets/images/clientes.png"
                 alt="Clientes"
                 class="img-fluid imagen-cliente">

        </div>

        <div class="col">

            <h1 class="eco-title fw-bold mb-0">
                Listado de Clientes
            </h1>

        </div>

    </div>


    <!-- Buscador y contador -->

    <div class="row mb-4 align-items-center">

        <div class="col-md-8 mb-2 mb-md-0">

            <input
                type="text"
                id="buscarCliente"
                class="form-control"
                placeholder="Buscar por NIT, nombre, apellido o teléfono">

        </div>

        <div class="col-md-4 text-md-end">

            <span id="contadorClientes"
                  class="badge bg-warning text-dark fs-6">

                Total registros: <?= count($clientes); ?>

            </span>

        </div>

    </div>


    <!-- Tabla de clientes -->

    <div class="table-responsive">

        <table id="tablaClientes"
               class="table table-striped table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th width="16%">NIT</th>

                    <th width="24%">Nombres</th>

                    <th width="24%">Apellidos</th>

                    <th width="20%">Teléfono</th>

                    <?php if ($esAdministrador): ?>

                        <th width="8%">Editar</th>

                        <th width="8%">Eliminar</th>

                    <?php endif; ?>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($clientes as $cliente): ?>

                    <?php

                    $nitSeguro = htmlspecialchars(
                        (string) $cliente['nit'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    ?>

                    <tr>

                        <td>
                            <?= $nitSeguro; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                (string) $cliente['nombres'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                (string) $cliente['apellidos'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                (string) $cliente['telefono'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </td>


                        <?php if ($esAdministrador): ?>

                            <!-- Editar cliente -->

                            <td class="text-center">

                                <a href="index.php?page=editar_cliente&amp;nit=<?= rawurlencode((string) $cliente['nit']); ?>"
                                   class="btn btn-warning btn-sm">

                                    Editar

                                </a>

                            </td>


                            <!-- Eliminar cliente -->

                            <td class="text-center">

                                <form
                                    action="index.php?page=eliminar_cliente"
                                    method="POST">
                                    
                                    <input
                                        type="hidden"
                                        name="nit"
                                        value="<?= $nitSeguro; ?>">

                                    <input
                                        type="hidden"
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


                <?php if (empty($clientes)): ?>

                    <tr>

                        <td colspan="<?= $esAdministrador ? 6 : 4; ?>"
                            class="text-center">

                            No hay clientes registrados.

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

    const input = document.getElementById('buscarCliente');
    const contador = document.getElementById('contadorClientes');
    const filas = document.querySelectorAll('#tablaClientes tbody tr');
    const totalRegistros = <?= count($clientes); ?>;

    // Buscador dinámico de clientes.
    input.addEventListener('input', function () {

        const filtro = this.value.toLowerCase().trim();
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

    // Confirmar antes de eliminar un cliente.
    const formulariosEliminar = document.querySelectorAll(
        'form[action="index.php?page=eliminar_cliente"]'
    );

    formulariosEliminar.forEach(function (formulario) {

        formulario.addEventListener('submit', function (evento) {

            if (!window.confirm('¿Desea eliminar este cliente?')) {
                evento.preventDefault();
            }

        });

    });

});
</script>

<?php require_once 'app/views/layouts/footer.php'; ?>