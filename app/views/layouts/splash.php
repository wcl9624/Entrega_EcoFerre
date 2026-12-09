
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bienvenido a EcoFerre</title>

    <link rel="stylesheet" href="assets/css/estilos.css">

    <style nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

        .splash-options {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .splash-button {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .splash-store {
            background: #FBC531;
            color: #0A3D62;
        }

        .splash-admin {
            background: #0A3D62;
            color: white;
            border: 1px solid white;
        }

        .splash-button:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

    </style>

</head>

<body class="splash-page">

    <main class="splash-container">

        <div class="logo" aria-hidden="true"></div>

        <h1>EcoFerre</h1>

        <p class="splash-subtitle">
            Ferretería y Energía Sustentable
        </p>

        <div class="splash-message">

            Bienvenido a EcoFerre.

            <br>

            Encuentra nuestros productos y servicios
            de ferretería y energía sustentable.

        </div>

        <div class="splash-options">

            <a href="index.php?page=tienda"
               class="splash-button splash-store">

                Ingresar a la tienda

            </a>

            <a href="index.php?page=login"
               class="splash-button splash-admin">

                Acceso administrativo

            </a>

        </div>

    </main>

</body>

</html>
