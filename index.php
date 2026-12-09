<?php

// Configurar los atributos de seguridad de la cookie de sesion.
ini_set('session.use_strict_mode', '1');
$httpsActivo = (
    !empty($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $httpsActivo,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Generar un nonce aleatorio para los scripts y estilos internos.
$nonce = base64_encode(random_bytes(16));


// Guardar el nonce para utilizarlo en las vistas.
$_SERVER['CSP_NONCE'] = $nonce;

// Configurar la politica de seguridad de contenido.
$politicaCSP = "default-src 'self'; "
    . "script-src 'self' 'nonce-{$nonce}'; "
    . "style-src 'self' 'nonce-{$nonce}'; "
    . "style-src-attr 'none'; "
    . "img-src 'self' data:; "
    . "font-src 'self' data:; "
    . "connect-src 'self'; "
    . "object-src 'none'; "
    . "base-uri 'self'; "
    . "form-action 'self'; "
    . "frame-ancestors 'none';";

// Enviar la cabecera antes de mostrar contenido.
header("Content-Security-Policy: " . $politicaCSP);

// Continuar con el funcionamiento normal del sistema.
if (!isset($_GET['page'])) {
    require_once 'app/views/layouts/splash.php';
    exit;
}

require_once 'routes/web.php';

/**
 * Punto de entrada principal de EcoFerre.
 *
 * Configura la seguridad de las sesiones, genera el nonce
 * utilizado por la política de seguridad de contenido (CSP)
 * y carga las vistas o rutas correspondientes.
 *
 * @package EcoFerre
 */