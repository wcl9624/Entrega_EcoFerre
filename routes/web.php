<?php

// Iniciar la sesion antes de procesar las rutas.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Generar un token CSRF para proteger los formularios.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Controlar el tiempo de inactividad de la sesion autenticada.
$tiempoMaximoInactividad = 900; // 15 minutos.

if (isset($_SESSION['usuario'])) {

    // Obtener la hora de la ultima actividad.
    $ultimaActividad = $_SESSION['ultima_actividad'] ?? 0;

    // Si no existe el registro, iniciar el contador.
    if (!is_numeric($ultimaActividad) || $ultimaActividad <= 0) {
        $_SESSION['ultima_actividad'] = time();
    }

    // Comprobar si la sesion supero los 15 minutos.
    elseif ((time() - $ultimaActividad) >= $tiempoMaximoInactividad) {

        // Cerrar solamente la autenticacion.
        unset($_SESSION['usuario']);
        unset($_SESSION['ultima_actividad']);

        // Renovar el identificador de sesion.
        session_regenerate_id(true);
    }

    // Actualizar la hora de actividad.
    else {
        $_SESSION['ultima_actividad'] = time();
    }
}
// Verificar el token CSRF enviado por los formularios.
/**
 * Verifica que la solicitud sea POST y que el token CSRF
 * enviado coincida con el almacenado en la sesión.
 *
 * @return void
 */
function verificarTokenCSRF(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método de solicitud no permitido.');
    }

    $tokenEnviado = $_POST['csrf_token'] ?? '';
    $tokenSesion = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($tokenEnviado) ||
        !is_string($tokenSesion) ||
        $tokenEnviado === '' ||
        $tokenSesion === '' ||
        !hash_equals($tokenSesion, $tokenEnviado)
    ) {
        http_response_code(403);
        exit('Error de seguridad: token CSRF inválido.');
    }
}

// Obtener y validar el nombre de la ruta solicitada.
$page = $_GET['page'] ?? 'home';

if (!is_string($page) || !preg_match('/^[a-zA-Z0-9_]+$/', $page)) {
    http_response_code(400);
    exit('Solicitud no válida.');
}

// Recibir la señal de actividad enviada por el navegador.
if ($page === 'actividad_sesion') {

    header('Content-Type: application/json; charset=utf-8');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['ok' => false]);
        exit;
    }

    // Verificar la proteccion CSRF.
    verificarTokenCSRF();

    // Comprobar que la sesion siga autenticada.
    if (!isset($_SESSION['usuario'])) {
        http_response_code(401);
        echo json_encode(['ok' => false]);
        exit;
    }

    // Registrar la actividad reciente.
    $_SESSION['ultima_actividad'] = time();

    echo json_encode(['ok' => true]);
    exit;
}

// Rutas disponibles sin haber iniciado sesion.
$rutasPublicas = [
    'tienda',
    'catalogo',
    'carrito',
    'agregarCarrito',
    'actualizarCarrito',
    'eliminarCarrito',
    'vaciarCarrito',
    'facturacion',
    'buscarClienteNit',
    'confirmarCompra',
    'compraExitosa',
    'login',
    'autenticar',
    'logout'
];

// Proteger las paginas internas.
if (
    !in_array($page, $rutasPublicas, true) &&
    !isset($_SESSION['usuario'])
) {
    header('Location: index.php?page=login');
    exit;
}

// Cargar la clase central de autorizacion.
require_once __DIR__ . '/../app/core/Autorizacion.php';

// Obtener el rol del usuario autenticado.
$rolUsuario = $_SESSION['usuario']['rol'] ?? '';

// Verificar los permisos de acceso.
if (!Autorizacion::puedeAcceder($page, $rolUsuario)) {
    http_response_code(403);

    echo '<h1>Acceso denegado</h1>';
    echo '<p>No tienes permisos para realizar esta operacion.</p>';
    echo '<a href="index.php?page=home">Volver al inicio</a>';

    exit;
}
switch ($page) {

    // ==========================================
    // TIENDA PUBLICA
    // ==========================================

    case 'tienda':

        require_once 'app/controllers/TiendaController.php';

        $controller = new TiendaController();

        $controller->index();

        break;

    case 'catalogo':

        require_once 'app/controllers/TiendaController.php';

        $controller = new TiendaController();

        $controller->catalogo();

        break;


    // ==========================================
    // AUTENTICACION
    // ==========================================

    case 'login':
        require_once 'app/controllers/AutenticacionController.php';
        $controller = new AutenticacionController();
        $controller->login();
        break;

    case 'autenticar':
        require_once 'app/controllers/AutenticacionController.php';
        $controller = new AutenticacionController();
        $controller->autenticar();
        break;

    case 'logout':
        require_once 'app/controllers/AutenticacionController.php';
        $controller = new AutenticacionController();
        $controller->logout();
        break;

    // ==========================================
    // INICIO
    // ==========================================

    case 'home':
        require_once 'app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    // ==========================================
    // USUARIOS: SOLO ADMINISTRADOR
    // ==========================================

    case 'usuarios':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->index();
        break;

    case 'agregar_usuario':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->agregar();
        break;

    case 'editar_usuario':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->editar();
        break;

    case 'actualizar_usuario':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->actualizar();
        break;

    case 'eliminar_usuario':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->eliminar();
        break;

    case 'guardar_usuario':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->guardar();
        break;

    // ==========================================
    // CREDENCIALES: SOLO ADMINISTRADOR
    // ==========================================

    case 'asignar_acceso':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->asignarAcceso();
        break;

    case 'guardar_acceso':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->guardarAcceso();
        break;


    case 'desactivar_cuenta':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->desactivarCuenta();
        break;

    case 'reactivar_cuenta':
        require_once 'app/controllers/UsuariosController.php';
        $controller = new UsuariosController();
        $controller->reactivarCuenta();
        break;


    // ==========================================
    // CLIENTES
    // ==========================================

    case 'clientes':
        require_once 'app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->index();
        break;

    case 'agregar_cliente':
        require_once 'app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->agregar();
        break;

    case 'guardar_cliente':
        require_once 'app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->guardar();
        break;

    case 'editar_cliente':
        require_once 'app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->editar();
        break;

    case 'actualizar_cliente':
        require_once 'app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->actualizar();
        break;

    case 'eliminar_cliente':
        require_once 'app/controllers/ClientesController.php';
        $controller = new ClientesController();
        $controller->eliminar();
        break;

    // ==========================================
    // PRODUCTOS
    // ==========================================

    case 'productos':
        require_once 'app/controllers/ProductosController.php';
        $controller = new ProductosController();
        $controller->index();
        break;

    case 'agregar_producto':
        require_once 'app/controllers/ProductosController.php';
        $controller = new ProductosController();
        $controller->agregar();
        break;

    case 'guardar_producto':
        require_once 'app/controllers/ProductosController.php';
        $controller = new ProductosController();
        $controller->guardar();
        break;

    case 'editar_producto':
        require_once 'app/controllers/ProductosController.php';
        $controller = new ProductosController();
        $controller->editar();
        break;

    case 'actualizar_producto':
        require_once 'app/controllers/ProductosController.php';
        $controller = new ProductosController();
        $controller->actualizar();
        break;

    case 'eliminar_producto':
        require_once 'app/controllers/ProductosController.php';
        $controller = new ProductosController();
        $controller->eliminar();
        break;

    // ==========================================
    // FACTURAS: SOLO ADMINISTRADOR
    // ==========================================

    // Mostrar el listado de facturas.
    case 'facturas':

    require_once 'app/controllers/FacturasController.php';

    $controller = new FacturasController();

    $controller->index();

    break;


// Mostrar el detalle de una factura.
case 'detalle_factura':

    require_once 'app/controllers/FacturasController.php';

    $controller = new FacturasController();

    $controller->detalle();

    break;

case 'imprimir_factura':
    require_once 'app/controllers/FacturasController.php';
    $controller = new FacturasController();
    $controller->imprimir();
    break;

    // Mostrar el carrito de compras.
    case 'carrito':
        require_once 'app/controllers/CarritoController.php';
        $controlador = new CarritoController();
        $controlador->index();
        break;

    // Agregar productos al carrito.
    case 'agregarCarrito':
        require_once 'app/controllers/CarritoController.php';
        $controlador = new CarritoController();
        $controlador->agregar();
        break;

    // Actualizar cantidades del carrito.
    case 'actualizarCarrito':
        require_once 'app/controllers/CarritoController.php';
        $controlador = new CarritoController();
        $controlador->actualizar();
        break;

    // Eliminar un producto del carrito.
    case 'eliminarCarrito':
        require_once 'app/controllers/CarritoController.php';
        $controlador = new CarritoController();
        $controlador->eliminar();
        break;

    // Vaciar el carrito.
    case 'vaciarCarrito':
        require_once 'app/controllers/CarritoController.php';
        $controlador = new CarritoController();
        $controlador->vaciar();
        break;

    // Buscar un cliente por su NIT.
    case 'buscarClienteNit':
        require_once 'app/controllers/FacturacionController.php';
        $controlador = new FacturacionController();
        $controlador->buscarClienteNit();
        break;

    // Mostrar el formulario de facturacion.
    case 'facturacion':
        require_once 'app/controllers/FacturacionController.php';
        $controlador = new FacturacionController();
        $controlador->index();
        break;

    // Confirmar y registrar la compra.
    case 'confirmarCompra':
        require_once 'app/controllers/FacturacionController.php';
        $controlador = new FacturacionController();
        $controlador->confirmar();
        break;

    // Mostrar la confirmacion de compra.
    case 'compraExitosa':
        require_once 'app/controllers/FacturacionController.php';
        $controlador = new FacturacionController();
        $controlador->exitosa();
        break;

    // ==========================================
    // RUTA NO RECONOCIDA
    // ==========================================

    default:
        require_once 'app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
}