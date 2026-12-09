
<?php

/** @var array $factura */
/** @var array $detalles */


// Preparar los datos para mostrarlos de forma segura.
$numeroFactura = htmlspecialchars($factura['numero_factura'], ENT_QUOTES, 'UTF-8');
$nit = htmlspecialchars($factura['nit_facturacion'] ?? 'CF', ENT_QUOTES, 'UTF-8');
$nombre = htmlspecialchars($factura['nombre_facturacion'] ?? '', ENT_QUOTES, 'UTF-8');
$telefono = htmlspecialchars($factura['telefono_facturacion'] ?? 'No registrado', ENT_QUOTES, 'UTF-8');
$fecha = date('d/m/Y H:i', strtotime($factura['fecha']));
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Factura <?= $numeroFactura ?> - EcoFerre</title>

    <style nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
            background: #fff;
            margin: 0;
            padding: 25px;
        }

        .factura {
            max-width: 850px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 35px;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid #0A3D62;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .logo {
            color: #0A3D62;
            font-size: 30px;
            font-weight: bold;
        }

        .subtitulo {
            color: #666;
            font-size: 14px;
        }

        .titulo-factura {
            text-align: right;
        }

        .titulo-factura h2 {
            color: #0A3D62;
            margin: 0;
        }

        .numero {
            color: #666;
            margin-top: 8px;
        }

        .seccion {
            margin-bottom: 25px;
        }

        .seccion h3 {
            background: #0A3D62;
            color: white;
            padding: 10px;
            font-size: 16px;
        }

        .datos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .dato {
            padding: 5px;
        }

        .dato strong {
            color: #0A3D62;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #0A3D62;
            color: white;
            padding: 11px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .derecha {
            text-align: right;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            padding: 15px;
            background: #f4f6f8;
            border-right: 5px solid #FBC531;
        }

        .total h2 {
            color: #0A3D62;
            margin: 5px 0;
        }

        .pie {
            text-align: center;
            border-top: 2px solid #ddd;
            margin-top: 35px;
            padding-top: 20px;
            color: #666;
            font-size: 13px;
        }

        .botones {
            text-align: center;
            margin: 20px auto;
        }

        .boton {
            display: inline-block;
            padding: 12px 25px;
            background: #0A3D62;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            font-size: 15px;
        }

        .boton-volver {
            background: #6c757d;
        }

        @media print {

            body {
                padding: 0;
            }

            .factura {
                border: none;
                padding: 15px;
                max-width: none;
            }

            .botones {
                display: none;
            }

            th {
                background: #0A3D62 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .seccion h3 {
                background: #0A3D62 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

        }

    </style>

</head>

<body>

    <div class="botones">

       <button type="button" class="boton" id="btnImprimir">
            Imprimir factura
        </button>

        <a href="index.php?page=detalle_factura&id=<?= (int)$factura['id'] ?>"
           class="boton boton-volver">
            Volver al detalle
        </a>

    </div>

    <div class="factura">

        <!-- Encabezado -->

        <div class="encabezado">

            <div>

                <div class="logo">
                    EcoFerre
                </div>

                <div class="subtitulo">
                    Ferretería y Energía Sustentable
                </div>

            </div>

            <div class="titulo-factura">

                <h2>FACTURA</h2>

                <div class="numero">
                    No. <?= $numeroFactura ?>
                </div>

                <div class="numero">
                    Fecha: <?= $fecha ?>
                </div>

            </div>

        </div>

        <!-- Datos del comprador -->

        <div class="seccion">

            <h3>Datos del comprador</h3>

            <div class="datos">

                <div class="dato">
                    <strong>NIT:</strong> <?= $nit ?>
                </div>

                <div class="dato">
                    <strong>Teléfono:</strong> <?= $telefono ?>
                </div>

                <div class="dato">
                    <strong>Nombre:</strong> <?= $nombre ?>
                </div>

                <div class="dato">
                    <strong>Estado:</strong>
                    <?= htmlspecialchars($factura['estado'], ENT_QUOTES, 'UTF-8') ?>
                </div>

            </div>

        </div>

        <!-- Detalle de productos -->

        <div class="seccion">

            <h3>Detalle de productos</h3>

            <table>

                <thead>

                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th class="derecha">Cantidad</th>
                        <th class="derecha">Precio unitario</th>
                        <th class="derecha">Subtotal</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($detalles as $detalle): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($detalle['codigo'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($detalle['nombre'] ?? 'Producto no disponible', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="derecha">
                                <?= number_format((float)$detalle['cantidad'], 2) ?>
                                <?= htmlspecialchars($detalle['unidad_medida'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="derecha">
                                Q <?= number_format((float)$detalle['precio_unitario'], 2) ?>
                            </td>

                            <td class="derecha">
                                Q <?= number_format((float)$detalle['subtotal'], 2) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Total -->

        <div class="total">

            <strong>TOTAL DE LA COMPRA</strong>

            <h2>
                Q <?= number_format((float)$factura['total'], 2) ?>
            </h2>

        </div>

        <!-- Pie de factura -->

        <div class="pie">

            <strong>EcoFerre - Ferretería y Energía Sustentable</strong>

            <p>Gracias por su compra.</p>

            <p>Comprobante interno de compra. No constituye factura electrónica FEL.</p>

        </div>

    </div>

    <script nonce="<?= htmlspecialchars($_SERVER['CSP_NONCE'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        document.getElementById('btnImprimir').addEventListener('click', function () {
            window.print();
        });
</script>

</body>

</html>
