<?php

/** @var array $usuario */

require_once 'app/views/layouts/header.php';

?>

<?php

$mensaje = $_GET['mensaje'] ?? '';

if (!is_string($mensaje)) {
    $mensaje = '';
}

$mensajes = [
    'campos_vacios' => 'Debes completar todos los campos.',
    'usuario_invalido' => 'El nombre de usuario debe tener entre 4 y 50 caracteres y solo puede contener letras, numeros, punto, guion y guion bajo.',
    'password_corto' => 'La contrasena debe tener al menos 8 caracteres.',
    'password_no_coincide' => 'Las contrasenas no coinciden.',
    'usuario_existente' => 'Ese nombre de usuario ya esta registrado.'
];
?>

<div class="eco-card">

    <h2 class="eco-title mb-4">
        Asignar acceso al usuario
    </h2>

    <div class="alert alert-info">
        Estas asignando credenciales a una persona que ya esta
        registrada. No necesitas volver a ingresar sus datos personales.
    </div>

    <div class="mb-4">
        <p>
            <strong>Nombres:</strong>
            <?= htmlspecialchars(
                $usuario['nombres'],
                ENT_QUOTES,
                'UTF-8'
            ); ?>
        </p>

        <p>
            <strong>Apellidos:</strong>
            <?= htmlspecialchars(
                $usuario['apellidos'],
                ENT_QUOTES,
                'UTF-8'
            ); ?>
        </p>

        <p>
            <strong>Telefono:</strong>
            <?= htmlspecialchars(
                $usuario['telefono'],
                ENT_QUOTES,
                'UTF-8'
            ); ?>
        </p>
    </div>

    <?php if (isset($mensajes[$mensaje])): ?>
        <div class="alert alert-warning" role="alert">
            <?= htmlspecialchars(
                $mensajes[$mensaje],
                ENT_QUOTES,
                'UTF-8'
            ); ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="index.php?page=guardar_acceso">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION['csrf_token'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            ); ?>">

        <input
            type="hidden"
            name="id"
            value="<?= (int) $usuario['id']; ?>">

        <div class="mb-3">

            <label for="nombre_usuario" class="form-label">
                Nombre de usuario
            </label>

            <input
                type="text"
                id="nombre_usuario"
                name="nombre_usuario"
                class="form-control"
                minlength="4"
                maxlength="50"
                pattern="[A-Za-z0-9_.-]{4,50}"
                title="Usa entre 4 y 50 caracteres: letras sin tildes, numeros, punto, guion o guion bajo."
                autocomplete="username"
                required>

        </div>

        <div class="mb-3">

            <label for="contrasena" class="form-label">
                Contrasena
            </label>

            <input
                type="password"
                id="contrasena"
                name="contrasena"
                class="form-control"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                required>

            <small class="form-text text-muted">
                Utiliza al menos 8 caracteres.
            </small>

        </div>

        <div class="mb-3">

            <label for="confirmar_contrasena" class="form-label">
                Confirmar contrasena
            </label>

            <input
                type="password"
                id="confirmar_contrasena"
                name="confirmar_contrasena"
                class="form-control"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                required>

        </div>

        <div class="alert alert-secondary">
            <strong>Rol:</strong> Usuario normal<br>
            <strong>Estado:</strong> Activo al guardar
        </div>

        <button
            type="submit"
            class="btn btn-success">
            Crear acceso
        </button>

        <a
            href="index.php?page=usuarios"
            class="btn btn-secondary">
            Regresar
        </a>

    </form>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>