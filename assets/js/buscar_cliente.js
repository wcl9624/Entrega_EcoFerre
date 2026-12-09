
document.addEventListener('DOMContentLoaded', function () {

    const campoNit = document.getElementById('nit');
    const campoNombre = document.getElementById('nombre');
    const campoTelefono = document.getElementById('telefono');
    const campoToken = document.querySelector('input[name="csrf_token"]');
    const mensaje = document.getElementById('resultadoNit');
    const formulario = campoNit ? campoNit.closest('form') : null;

    if (!campoNit || !campoNombre || !campoTelefono || !campoToken || !mensaje || !formulario) {
        return;
    }

    let nitConsultado = '';
    let busquedaEnCurso = null;
    let permitirEnvio = false;

    async function buscarCliente() {

        const nit = campoNit.value.trim().toUpperCase();
        campoNit.value = nit;

        if (nit === '') {
            mensaje.textContent = '';
            nitConsultado = '';
            return;
        }

        if (nit === 'CF') {
            nitConsultado = 'CF';
            mensaje.textContent = 'Consumidor final. Ingresa tus datos manualmente.';
            return;
        }

        if (nitConsultado === nit) {
            return;
        }

        if (busquedaEnCurso) {
            await busquedaEnCurso;

            if (nitConsultado === nit) {
                return;
            }
        }

        mensaje.textContent = 'Buscando cliente...';

        const datos = new URLSearchParams();
        datos.append('nit', nit);
        datos.append('csrf_token', campoToken.value);

        busquedaEnCurso = (async function () {

            try {
                const respuesta = await fetch('index.php?page=buscarClienteNit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: datos.toString()
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(resultado.mensaje || 'Error al consultar el NIT.');
                }

                if (campoNit.value.trim().toUpperCase() !== nit) {
                    return;
                }

               if (resultado.encontrado) {
                    campoNombre.value = resultado.nombre;
                    campoTelefono.value = resultado.telefono || '';

                    mensaje.className = 'alert alert-success py-2 mt-2 mb-0 text-dark';
                    mensaje.textContent = 'Cliente encontrado. Datos completados.';
                
                } else {
                    campoNombre.value = '';
                    campoTelefono.value = '';
                    mensaje.textContent = 'NIT no registrado. Ingresa tus datos manualmente.';
                }

                nitConsultado = nit;

            } catch (error) {
                nitConsultado = '';
                mensaje.textContent = 'No fue posible realizar la búsqueda. Puedes ingresar los datos manualmente.';
                console.error('Error al buscar cliente:', error);

            } finally {
                busquedaEnCurso = null;
            }

        })();

        await busquedaEnCurso;
    }

    campoNit.addEventListener('blur', buscarCliente);

    campoNit.addEventListener('input', function () {
        nitConsultado = '';
    });

    formulario.addEventListener('submit', async function (evento) {

        if (permitirEnvio) {
            permitirEnvio = false;
            return;
        }

        const nit = campoNit.value.trim().toUpperCase();

        if (nit === 'CF' || nitConsultado === nit) {
            return;
        }

        evento.preventDefault();

        await buscarCliente();

        permitirEnvio = true;
        formulario.requestSubmit();

    });

});
