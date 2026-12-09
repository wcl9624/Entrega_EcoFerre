
<?php

// Cargar la cabecera de la tienda publica.
require_once 'app/views/layouts/headerTienda.php';

?>

<!-- ==========================================
     PRESENTACION PRINCIPAL DE ECOFERRE
========================================== -->

<section class="tienda-hero rounded-3 p-4 p-md-5 mb-5 text-center">

    <div class="row align-items-center justify-content-center">

        <div class="col-lg-10">


            <h1 class="display-5 fw-bold">
                Bienvenido a EcoFerre
            </h1>

            <p class="lead">
                Ferreteria y Energia Sustentable.
                Encuentra herramientas, materiales y soluciones
                para tus proyectos.
            </p>

            <a href="index.php?page=catalogo"
               class="btn btn-tienda btn-lg">

                Explorar productos

            </a>

        </div>

    </div>

</section>


<!-- ==========================================
     CATEGORIAS DE PRODUCTOS
========================================== -->

<section class="mb-5">

    <div class="text-center mb-4">

        <h2 class="eco-title">
            Nuestras categorias
        </h2>

        <p class="text-muted">
            Explora nuestras categorias y encuentra
            lo que necesitas para tus proyectos.
        </p>

    </div>


    <?php if (!empty($categorias)): ?>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-4">

            <?php foreach ($categorias as $categoria): ?>

                <div class="col">

                    <div class="card tienda-categoria h-100 shadow-sm">

                        <?php if (!empty($categoria['imagen'])): ?>

                            <img
                                src="<?php echo htmlspecialchars($categoria['imagen'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="card-img-top imagen-categoria"
                                alt="<?php echo htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                            >

                        <?php else: ?>

                           <div class="bg-light d-flex align-items-center justify-content-center espacio-categoria">

                                <span class="text-muted">
                                    Imagen no disponible
                                </span>

                            </div>

                        <?php endif; ?>


                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-bold">

                                <?php echo htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8'); ?>

                            </h5>


                            <p class="card-text text-muted small">

                                <?php

                                $descripcion = $categoria['descripcion'] ?? '';

                                echo htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8');

                                ?>

                            </p>


                            <div class="mt-auto">

                                <a
                                    href="index.php?page=catalogo&categoria=<?php echo urlencode($categoria['id']); ?>"
                                    class="btn btn-tienda w-100">

                                    Ver productos

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info text-center">

            No hay categorias disponibles en este momento.

        </div>

    <?php endif; ?>

</section>


<!-- ==========================================
     ACCESO AL CATALOGO COMPLETO
========================================== -->

<section class="text-center py-4 mb-4">

    <h3 class="fw-bold">
        ¿Buscas algo especifico?
    </h3>

    <p class="text-muted">
        Consulta todos nuestros productos disponibles.
    </p>

    <a href="index.php?page=catalogo"
       class="btn btn-tienda btn-lg">

        Ver catalogo completo

    </a>

</section>


<?php

// Cargar el pie de pagina de la tienda publica.
require_once 'app/views/layouts/footerTienda.php';

?>
