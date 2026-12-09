<?php require_once 'app/views/layouts/header.php'; ?>

<?php
// Preparar los datos para mostrarlos de forma segura.
$nitOriginal = htmlspecialchars(
    (string) ($cliente['nit'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$nombres = htmlspecialchars(
    (string) ($cliente['nombres'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$apellidos = htmlspecialchars(
    (string) ($cliente['apellidos'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$telefono = htmlspecialchars(
    (string) ($cliente['telefono'] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);
?>

<div class="eco-card">

    <h2 class="eco-title mb-4">
        Editar Cliente
    </h2>

    <form
        action="index.php?page=actualizar_cliente"
        method="POST">

        <!-- Token de seguridad CSRF -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION['csrf_token'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            ); ?>">

        <!-- Identificador original del cliente -->
        <input
            type="hidden"
            name="nit_original"
            value="<?= $nitOriginal; ?>">

        <div class="mb-3">

            <label for="nit" class="form-label">
                NIT
            </label>

            <input
                type="text"
                id="nit"
                name="nit"
                class="form-control"
                value="<?= $nitOriginal; ?>"
                required
                maxlength="15">

        </div>

        <div class="mb-3">

            <label for="nombres" class="form-label">
                Nombres
            </label>

            <input
                type="text"
                id="nombres"
                name="nombres"
                class="form-control"
                value="<?= $nombres; ?>"
                maxlength="100"
                required>

        </div>

        <div class="mb-3">

            <label for="apellidos" class="form-label">
                Apellidos
            </label>

            <input
                type="text"
                id="apellidos"
                name="apellidos"
                class="form-control"
                value="<?= $apellidos; ?>"
                maxlength="100"
                required>

        </div>

        <div class="mb-3">

            <label for="telefono" class="form-label">
                Teléfono
            </label>

            <input
                type="tel"
                id="telefono"
                name="telefono"
                maxlength="8"
                pattern="[0-9]{8}"
                inputmode="numeric"
                class="form-control"
                value="<?= $telefono; ?>"
                title="Ingrese exactamente 8 dígitos numéricos"
                required>

        </div>

        <button
            type="submit"
            class="btn btn-primary">
            Actualizar
        </button>

        <a
            href="index.php?page=clientes"
            class="btn btn-secondary">
            Regresar
        </a>

    </form>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
