<?php require_once 'app/views/layouts/header.php'; ?>

<div class="eco-card">

    <h2 class="eco-title mb-4">
        Agregar Cliente
    </h2>

    <form action="index.php?page=guardar_cliente" method="POST">
        <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

        <div class="mb-3">

            <label for="nit" class="form-label">
                NIT
            </label>

            <input
                type="text"
                id="nit"
                name="nit"
                class="form-control"
                required>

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
                title="Ingrese exactamente 8 dígitos numéricos"
                required>

        </div>

        <button
            type="submit"
            class="btn btn-success">
            Guardar
        </button>

        <a href="index.php?page=clientes"
           class="btn btn-secondary">
            Regresar
        </a>

    </form>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
