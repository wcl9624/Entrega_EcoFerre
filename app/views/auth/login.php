<?php

$error = $_GET['error'] ?? '';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión - EcoFerre</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
      href="assets/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Estilos generales y del inicio de sesión -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body class="login-page">

    <div class="login-card">

        <h2 class="text-center login-title">EcoFerre</h2>

        <p class="text-center text-muted">
            Ferretería y Energía Sustentable
        </p>

        <hr>

        <h5 class="text-center mb-4">Iniciar sesión</h5>

        <?php if ($error === 'campos'): ?>

            <div class="alert alert-warning" role="alert">
                Debes ingresar el usuario y la contraseña.
            </div>

        <?php elseif ($error === 'credenciales'): ?>

            <div class="alert alert-danger" role="alert">
                Usuario o contraseña incorrectos, o cuenta no activa.
            </div>

        <?php endif; ?>

        <form action="index.php?page=autenticar" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

            <div class="mb-3">

                <label for="nombre_usuario" class="form-label">
                    Nombre de usuario
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="nombre_usuario"
                    name="nombre_usuario"
                    maxlength="50"
                    autocomplete="username"
                    required
                >

            </div>

            <div class="mb-4">

                <label for="contrasena" class="form-label">
                    Contraseña
                </label>

                <input
                    type="password"
                    class="form-control"
                    id="contrasena"
                    name="contrasena"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit" class="btn btn-ecoferre">
                Ingresar
            </button>

        </form>

        <p class="text-center text-muted mt-4 mb-0">
            Sistema de gestión EcoFerre
        </p>

    </div>

</body>
</html>