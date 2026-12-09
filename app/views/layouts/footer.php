<footer class="footer-eco">
    <div class="container text-center">
        <p class="mb-0">
            EcoFerre © <?php echo date('Y'); ?>
        </p>

        <small>
            Sistema con arquitectura MVC desarrollado en PHP,
            MySQL y Bootstrap.
        </small>
    </div>
</footer>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<?php if (isset($_SESSION['usuario'])): ?>

<script nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
(() => {

    // Confirmar acciones de formularios mediante la política CSP.
    document.addEventListener('submit', function (evento) {

        const formulario = evento.target;

        if (!(formulario instanceof HTMLFormElement)) {
            return;
        }

        const mensaje = formulario.dataset.confirm;

        if (mensaje && !window.confirm(mensaje)) {
            evento.preventDefault();
        }

    });
    
    const tiempoMaximo = 15 * 60 * 1000;
    const intervaloLatido = 60 * 1000;

    const tokenCSRF = <?= json_encode(
        $_SESSION['csrf_token'] ?? '',
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;

    let ultimaActividad = Date.now();
    let ultimoLatido = Date.now();
    let huboActividad = false;
    let cerrandoSesion = false;

    // Crear aviso visual de un minuto antes del cierre.
    const aviso = document.createElement('div');
        aviso.className =
            'alert position-fixed top-0 start-50 translate-middle-x mt-3 shadow z-3 d-none';

        aviso.style.backgroundColor = '#FFE0B2';
        aviso.style.borderColor = '#F59E0B';
        aviso.style.color = '#7C2D12';
    aviso.setAttribute('role', 'alert');

    const mensajeAviso = document.createElement('span');
    const botonContinuar = document.createElement('button');

    botonContinuar.type = 'button';
    botonContinuar.className = 'btn btn-sm btn-dark ms-2';
    botonContinuar.textContent = 'Continuar sesión';

   botonContinuar.addEventListener('click', continuarSesion);

    aviso.appendChild(mensajeAviso);
    aviso.appendChild(botonContinuar);

    document.body.appendChild(aviso);

    function cerrarSesion() {
        if (cerrandoSesion) return;

        cerrandoSesion = true;
        window.location.replace('index.php?page=logout');
    }

    function revisarInactividad() {

    const tiempoTranscurrido = Date.now() - ultimaActividad;
    const tiempoRestante = tiempoMaximo - tiempoTranscurrido;

    // Si se agotaron los 15 minutos, cerrar la sesión.
    if (tiempoRestante <= 0) {
        aviso.classList.add('d-none');
        cerrarSesion();
        return;
    }

    // Mostrar advertencia durante el último minuto.
    if (tiempoRestante <= 60000) {

        const segundos = Math.ceil(tiempoRestante / 1000);

        mensajeAviso.textContent =
            'Tu sesión se cerrará en ' +
            segundos +
            ' segundos por inactividad.';

        aviso.classList.remove('d-none');

    } else {

        aviso.classList.add('d-none');
    }
}

    function enviarLatido() {
        if (!huboActividad || cerrandoSesion) return;

        huboActividad = false;
        ultimoLatido = Date.now();

        fetch('index.php?page=actividad_sesion', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                csrf_token: tokenCSRF
            })
        })
        .then(respuesta => {
            if (respuesta.status === 401) {
                cerrarSesion();
                return;
            }

            if (!respuesta.ok) {
                console.error('No se pudo verificar la sesión.');
            }
        })
        .catch(error => {
            console.error('Error al comprobar la sesión:', error);
        });
    }

    function continuarSesion() {

        if (cerrandoSesion) return;

        // Reiniciar el contador local.
        ultimaActividad = Date.now();

        // Registrar actividad.
        huboActividad = true;

        // Ocultar el aviso.
        aviso.classList.add('d-none');

        // Confirmar inmediatamente la actividad al servidor.
        enviarLatido();
    }
        
    function registrarActividad(event) {

        if (cerrandoSesion) return;

        // Si el aviso está visible, ignorar el movimiento del ratón.
        if (
            !aviso.classList.contains('d-none') &&
            event.type === 'mousemove'
        ) {
            return;
        }

        // No contar eventos originados dentro del aviso.
        if (aviso.contains(event.target)) {
            return;
        }

        ultimaActividad = Date.now();
        huboActividad = true;

        if (Date.now() - ultimoLatido >= intervaloLatido) {
            enviarLatido();
        }
    }

    document.addEventListener('mousemove', registrarActividad, {
        passive: true
    });

    document.addEventListener('keydown', registrarActividad);
    document.addEventListener('click', registrarActividad);
    document.addEventListener('scroll', registrarActividad, {
        passive: true
    });
    document.addEventListener('touchstart', registrarActividad, {
        passive: true
    });
    document.addEventListener('pointerdown', registrarActividad, {
        passive: true
    });

    // Revisar la inactividad del navegador cada segundo.
    setInterval(revisarInactividad, 1000);

    // Enviar actividad al servidor cada minuto.
    setInterval(enviarLatido, intervaloLatido);

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            revisarInactividad();
        }
    });

    window.addEventListener('pageshow', revisarInactividad);
})();
</script>
<?php endif; ?>

</body>
</html>