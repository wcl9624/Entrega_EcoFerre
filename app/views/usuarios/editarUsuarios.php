<?php 

/** @var array $usuario */


require_once 'app/views/layouts/header.php'; ?>

<div class="eco-card">

    <h2 class="eco-title mb-4">
        Editar Usuario
    </h2>

    <form method="POST"
          action="index.php?page=actualizar_usuario">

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

            <label for="nombres" class="form-label">
                Nombres
            </label>

            <input
                type="text"
                id="nombres"
                name="nombres"
                class="form-control"
                maxlength="100"
                value="<?= htmlspecialchars(
                    $usuario['nombres'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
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
                maxlength="100"
                value="<?= htmlspecialchars(
                    $usuario['apellidos'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
                required>

        </div>

        <div class="mb-3">

            <label for="telefono" class="form-label">
                Teléfono
            </label>

            <input
                type="text"
                id="telefono"
                name="telefono"
                maxlength="8"
                pattern="[0-9]{8}"
                inputmode="numeric"
                class="form-control"
                value="<?= htmlspecialchars(
                    $usuario['telefono'],
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
                title="Ingresa exactamente 8 dígitos."
                required>

        </div>

        <button
            type="submit"
            class="btn btn-primary">

            Actualizar

        </button>

        <a
            href="index.php?page=usuarios"
            class="btn btn-secondary">

            Regresar

        </a>

    </form>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>