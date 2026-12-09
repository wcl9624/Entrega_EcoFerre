
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$usuarioSesion = $_SESSION['usuario'] ?? null;

$esAdministrador = (
    $usuarioSesion &&
    ($usuarioSesion['rol'] ?? '') === 'administrador'
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EcoFerre</title>

    <link rel="stylesheet"
          href="assets/vendor/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="assets/css/estilos.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark eco-navbar">

    <div class="container">

        <a class="navbar-brand" href="index.php?page=home">
            EcoFerre
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Mostrar u ocultar menu">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <!-- Inicio -->

                <li class="nav-item">

                    <a class="nav-link" href="index.php?page=home">
                        Inicio
                    </a>

                </li>


                <?php if ($esAdministrador): ?>

                    <!-- Menu de gestion de usuarios -->

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="menuUsuarios"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            Usuarios

                        </a>

                        <ul class="dropdown-menu"
                            aria-labelledby="menuUsuarios">

                            <li>
                                <a class="dropdown-item"
                                   href="index.php?page=usuarios">
                                    Listado de Usuarios
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="index.php?page=agregar_usuario">
                                    Agregar Usuarios
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="index.php?page=usuarios">
                                    Editar Usuarios
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="index.php?page=usuarios">
                                    Eliminar Usuarios
                                </a>
                            </li>

                        </ul>

                    </li>


                    <!-- Consulta de facturas -->

                    <li class="nav-item">

                        <a class="nav-link"
                           href="index.php?page=facturas">

                            Facturas

                        </a>

                    </li>

                <?php endif; ?>


                <!-- Menu de clientes -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="menuClientes"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        Clientes

                    </a>

                    <ul class="dropdown-menu"
                        aria-labelledby="menuClientes">

                        <li>

                            <a class="dropdown-item"
                               href="index.php?page=clientes">

                                Listado de Clientes

                            </a>

                        </li>


                        <?php if ($esAdministrador): ?>

                            <li>

                                <a class="dropdown-item"
                                   href="index.php?page=agregar_cliente">

                                    Agregar Clientes

                                </a>

                            </li>

                            <li>

                                <a class="dropdown-item"
                                   href="index.php?page=clientes">

                                    Editar Clientes

                                </a>

                            </li>

                            <li>

                                <a class="dropdown-item"
                                   href="index.php?page=clientes">

                                    Eliminar Clientes

                                </a>

                            </li>

                        <?php endif; ?>

                    </ul>

                </li>


                <!-- Menu de productos -->

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="menuProductos"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        Productos

                    </a>

                    <ul class="dropdown-menu"
                        aria-labelledby="menuProductos">

                        <li>

                            <a class="dropdown-item"
                               href="index.php?page=productos">

                                Listado de Productos

                            </a>

                        </li>


                        <?php if ($esAdministrador): ?>

                            <li>

                                <a class="dropdown-item"
                                   href="index.php?page=agregar_producto">

                                    Agregar Productos

                                </a>

                            </li>

                            <li>

                                <a class="dropdown-item"
                                   href="index.php?page=productos">

                                    Editar Productos

                                </a>

                            </li>

                            <li>

                                <a class="dropdown-item"
                                   href="index.php?page=productos">

                                    Eliminar Productos

                                </a>

                            </li>

                        <?php endif; ?>

                    </ul>

                </li>


                <!-- Usuario conectado -->

                <li class="nav-item">

                    <span class="nav-link">

                        Sesion:

                        <?= htmlspecialchars(
                            $usuarioSesion['nombre_usuario'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>

                    </span>

                </li>


                <!-- Cierre de sesion -->

                <li class="nav-item">

                    <a class="nav-link"
                       href="index.php?page=logout">

                        Cerrar sesion

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>


<div class="container mt-4">
