<?php

/** @var array $usuarios */


require_once 'app/views/layouts/header.php';

$mensaje = $_GET['mensaje'] ?? '';

if (!is_string($mensaje)) {
    $mensaje = '';
}

$mensajes = [
    'ok' => 'Usuario agregado correctamente.',
    'actualizado' => 'Usuario actualizado correctamente.',
    'eliminado' => 'Usuario eliminado correctamente.',
    'error' => 'No se pudo completar la operacion solicitada.',
    'campos_vacios' => 'Debes completar todos los campos.',
    'acceso_creado' => 'Credenciales creadas correctamente. La cuenta ya esta activa.',
    'acceso_existente' => 'Este usuario ya tiene credenciales asignadas.',
    'cuenta_desactivada' => 'La cuenta se ha desactivado correctamente.',
    'cuenta_reactivada' => 'La cuenta se ha reactivado correctamente.'
];

$mensajesExito = [
    'ok',
    'actualizado',
    'eliminado',
    'acceso_creado',
    'cuenta_desactivada',
    'cuenta_reactivada'
];

$idSesion = (int) ($_SESSION['usuario']['usuario_id'] ?? 0);
?>

<div class="eco-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="eco-title mb-1">Listado de Usuarios</h2>
            <p class="text-muted mb-0">
                Administracion de usuarios y sus accesos al sistema.
            </p>
        </div>

        <img
            src="assets/images/usuarios.png"
            alt="Usuarios"
            class="imagen-usuario"
        >

    </div>

    <?php if (isset($mensajes[$mensaje])): ?>
        <div class="alert alert-<?=
            in_array($mensaje, $mensajesExito, true)
                ? 'success'
                : ($mensaje === 'acceso_existente' ? 'info' : 'warning')
        ?>">
            <?= htmlspecialchars($mensajes[$mensaje], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="row align-items-center mb-3">

        <div class="col-md-8 mb-2 mb-md-0">
            <label for="buscarUsuario" class="form-label">
                Buscar usuario
            </label>

            <input
                type="text"
                id="buscarUsuario"
                class="form-control"
                placeholder="Buscar por nombre, apellido, telefono o cuenta"
            >
        </div>

        <div class="col-md-4 text-md-end">
            <span class="badge bg-primary fs-6 mt-3">
                Registros:
                <span id="contadorUsuarios"><?= count($usuarios) ?></span>
            </span>
        </div>

    </div>

    <div class="table-responsive">

        <table
            class="table table-bordered table-striped table-hover align-middle"
            id="tablaUsuarios"
        >

            <thead class="table-dark">
                <tr>
                    <th width="6%">No.</th>
                    <th width="10%">Nombres</th>
                    <th width="10%">Apellidos</th>
                    <th width="10%">Telefono</th>
                    <th width="15%">Acceso al sistema</th>
                    <th width="15%">Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($usuarios)): ?>

                    <?php foreach ($usuarios as $usuario): ?>

                        <?php
                        $id = (int) $usuario['id'];
                        $nombreUsuario = $usuario['nombre_usuario'] ?? '';
                        $estadoCuenta = $usuario['estado_cuenta'] ?? '';
                        $rol = $usuario['rol'] ?? '';
                        $esPropiaCuenta = (
                            $idSesion > 0 &&
                            $id === $idSesion
                        );
                        ?>

                        <tr>

                            <td><?= $id ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $usuario['nombres'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $usuario['apellidos'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $usuario['telefono'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>

                                <?php if ($nombreUsuario !== ''): ?>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $nombreUsuario,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </strong>

                                    <br>

                                    <?php if ($estadoCuenta === 'activo'): ?>

                                        <span class="badge bg-success">
                                            Activo
                                        </span>

                                    <?php elseif ($estadoCuenta === 'pendiente'): ?>

                                        <span class="badge bg-warning text-dark">
                                            Pendiente
                                        </span>

                                    <?php elseif ($estadoCuenta === 'rechazado'): ?>

                                        <span class="badge bg-danger">
                                            Desactivado
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Estado desconocido
                                        </span>

                                    <?php endif; ?>

                                    <br>

                                    <small class="text-muted">
                                        Rol:
                                        <?= htmlspecialchars(
                                            $rol,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </small>

                                    <?php if ($esPropiaCuenta): ?>
                                        <br>
                                        <small class="text-muted">
                                            Tu cuenta actual
                                        </small>
                                    <?php endif; ?>

                                <?php else: ?>

                                    <span class="badge bg-secondary">
                                        Sin acceso
                                    </span>

                                    <br>

                                    <a
                                        href="index.php?page=asignar_acceso&id=<?= $id ?>"
                                        class="btn btn-sm btn-success mt-2"
                                    >
                                        Asignar acceso
                                    </a>

                                <?php endif; ?>

                            </td>

                            <td>

                                <a
                                    href="index.php?page=editar_usuario&id=<?= $id ?>"
                                    class="btn btn-sm btn-primary mb-1"
                                >
                                    Editar
                                </a>

                                <?php if ($nombreUsuario !== ''): ?>

                                    <?php if ($estadoCuenta === 'activo' && !$esPropiaCuenta): ?>

                                        <form
                                            method="POST"
                                            action="index.php?page=desactivar_cuenta"
                                            class="d-inline"
                                            data-confirm="¿Deseas desactivar esta cuenta? La persona ya no podra iniciar sesion."
                                        >

                                            <input
                                                type="hidden"
                                                name="usuario_id"
                                                value="<?= $id ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars(
                                                    $_SESSION['csrf_token'] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-warning mb-1"
                                            >
                                                Desactivar
                                            </button>

                                        </form>

                                    <?php elseif ($estadoCuenta === 'rechazado'): ?>

                                        <form
                                            method="POST"
                                            action="index.php?page=reactivar_cuenta"
                                            class="d-inline"
                                            data-confirm="¿Deseas reactivar esta cuenta? La persona podra volver a iniciar sesion."
                                        >

                                            <input
                                                type="hidden"
                                                name="usuario_id"
                                                value="<?= $id ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars(
                                                    $_SESSION['csrf_token'] ?? '',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-success mb-1"
                                            >
                                                Reactivar
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                <?php endif; ?>

                                <form
                                    method="POST"
                                    action="index.php?page=eliminar_usuario"
                                    class="d-inline"
                                    data-confirm="¿Estas seguro de eliminar este usuario?"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= $id ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars(
                                            $_SESSION['csrf_token'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger mb-1"
                                    >
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            No hay usuarios registrados.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<script nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    
document.addEventListener('DOMContentLoaded', function () {

    const campoBusqueda = document.getElementById('buscarUsuario');
    const tabla = document.getElementById('tablaUsuarios');
    const contador = document.getElementById('contadorUsuarios');

    campoBusqueda.addEventListener('input', function () {

        const texto = campoBusqueda.value.toLowerCase().trim();
        const filas = tabla.querySelectorAll('tbody tr');
        let registrosVisibles = 0;

        filas.forEach(function (fila) {

            const contenido = fila.innerText.toLowerCase();

            if (contenido.includes(texto)) {
                fila.style.display = '';
                registrosVisibles++;
            } else {
                fila.style.display = 'none';
            }

        });

        contador.textContent = registrosVisibles;

    });

});
</script>

<?php
require_once 'app/views/layouts/footer.php';
?>