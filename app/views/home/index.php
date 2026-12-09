<?php 

/** @var array $totalUsuarios */
/** @var array $totalClientes */
/** @var array $totalProductos */

require_once 'app/views/layouts/header.php'; ?>

<div class="eco-card">

    <div class="row align-items-center">

        <div class="col-md-4 text-center">

            <img src="/ecoferre/assets/images/ferreteria.png" alt="Ferretería EcoFerre" class="img-fluid">

        </div>

        <div class="col-md-8">

            <h1 class="eco-title">Bienvenido a EcoFerre</h1>

            <hr>

            <h3 class="eco-subtitle">Ferretería y Energía Sustentable</h3>

            <ul>
                <li>Herramientas Manuales</li>
                <li>Herramientas Eléctricas</li>
                <li>Materiales de Construcción</li>
                <li>Paneles Solares</li>
                <li>Lámparas Solares LED</li>
                <li>Accesorios Industriales</li>
            </ul>

        </div>

    </div>

</div>


<div class="row mt-4">

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h2>
                    <?php echo $totalUsuarios['total']; ?>
                </h2>
                <h5>Usuarios</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h2>
                    <?php echo $totalClientes['total']; ?>
                </h2>
                <h5>Clientes</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h2>
                    <?php echo $totalProductos['total']; ?>
                </h2>
                <h5>Productos</h5>
            </div>
        </div>
    </div>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>