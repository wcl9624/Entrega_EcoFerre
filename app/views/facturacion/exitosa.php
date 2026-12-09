
<?php

/** @var array $factura */


require_once 'app/views/layouts/headerTienda.php';

?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow text-center">

                <div class="card-body p-5">

                    <div class="mb-4">
                        <span class="text-success icono-exito">
                            &#10004;
                        </span>
                    </div>

                    <h2 class="text-success mb-3">
                        ¡Compra realizada exitosamente!
                    </h2>

                    <p class="text-muted">
                        Gracias por comprar en EcoFerre.
                        Tu compra ha sido registrada correctamente.
                    </p>

                    <hr>

                    <div class="bg-light rounded p-4 my-4">

                        <p class="mb-2">
                            <strong>Numero de factura:</strong>
                        </p>

                        <h4 class="text-primary">
                            <?php
                            echo htmlspecialchars(
                                $factura['numero'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </h4>

                        <p class="mb-1 mt-3">
                            <strong>Total de compra:</strong>
                        </p>

                        <h3 class="text-success">
                            Q <?php echo number_format($factura['total'], 2); ?>
                        </h3>

                    </div>

                    <p class="text-muted">
                        Conserva el numero de factura como referencia de tu compra.
                    </p>

                    <a
                        href="index.php?page=tienda"
                        class="btn btn-primary btn-lg mt-3"
                    >
                        Regresar a la tienda
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

require_once 'app/views/layouts/footerTienda.php';

?>
