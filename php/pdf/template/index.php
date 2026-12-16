<?php
    $content = (array)json_decode(json_encode($content));
    // content invoice
    $invoice = $content['invoice'];

    $invoice_number = $invoice->number;
    $invoice_date = $invoice->date;

    // content client
    $client = $content['client'];

    $client_name = $client->client_name;
    $client_email = $client->client_email;
    $client_address = $client->client_address;

    // content product
    $product = $content['product'];

    $product_name = $product->name;
    $product_price = $product->price;
    $product_iva = $product->iva;
    $product_total = $product->total;
    $product_quantity = $product->quantity;


?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, system-ui, -apple-system, sans-serif;
    }

    body {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    main {
        padding: 50px 15px;
        max-width: 1000px;
        width: 100%;
        height: 100%;
    }

    header {
        padding-bottom: 20px;
        margin-bottom: 50px;
        border-bottom: 3px solid #791FD2;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    header div:first-child {
        display: flex;
        align-items: center;
    }

    img {
        margin-right: 10px;
    }

    header div:last-child {
        display: flex;
        flex-direction: column;
    }
</style>

<body style="display: flex;flex-direction: column; justify-content: space-between;">
    <main>
        <header>
            <div style="gap: 10px;">
                <svg width="36" height="36" viewBox="0 0 48 48" fill="none" style="margin-right: 10px;">
                    <rect width="48" height="48" rx="12" fill="#791FD2"/>
                    <path d="M12 31L20 23L26 28L36 16" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M29 16H36V23" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h1>MiProyectoSEO</h1>
            </div>
            <div>
                <h1>FACTURA</h1>
                </br>
                <span>Número de factura FACT-<?= $invoice_number ?></span>
                </br>
                <span>Fecha emisión <?= $invoice_date ?></span>
            </div>
        </header>
        <div style=" margin-bottom: 80px; display: flex; justify-content: space-between; ">
            <div>
                <h2>Para</h2>
                </br>
                <span style="font-size: 15px; font-weight: 600;"><?= $client_name ?> </span>
                </br>
                <span><?= $client_email ?></span>
                </br>
                <span><?= $client_address ?></span>
            </div>
            <div>
                <h2>DE</h2>
                </br>
                <span style="font-size: 15px; font-weight: 600;">MiProyectoSEO</span>
                </br>
                <span>soporte@miproyectoseo.com</span>
                </br>  
                <span>Madrid, España</span>
            </div>
        </div>

        <style>
            table {
                width: 100%;
                border-collapse: collapse;
            }

            th {
                height: 50px;
                text-align: center;
                border: 1px solid #9f9f9f;
            }

            td {
                text-align: center;
                height: 50px;
                border-bottom: 1px solid #9f9f9f;
            }
        </style>

        <table>
            <tr>
                <th>N</th>
                <th>DESCRIPCION </th>
                <th>CANTIDAD</th>
                <th>PRECIO</th>
                <th>IMPORTE</th>
            </tr>
            <tr>
                <td>01</td>
                <td><?= $product_name ?></td>
                <td><?= $product_quantity?> </td>
                <td><?= $product_price ?> €</td>
                <td><?= $product_price ?> €</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: 600;">SubTotal</td>
                <td><?=$product_price ?> €</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: 600;">Impuesto</td>
                <td><?=$product_iva ?> €</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td style="font-weight: 600;">Gran total</td>
                <td><?= $product_total ?> €</td>
            </tr>
        </table>
        <footer style="padding: 50px 15px; display:flex;justify-content:space-between;">
            <div>
                <h4>Términos de pago</h4>
                <span>Transferencia</span>
            </div>
            <div>
                <h4>Notas</h4>
                <span>- El servicio tiene garantía y validez de 30 días.</span>
                </br>
                <span>- Email de contacto: soporte@miproyectoseo.com</span>
            </div>
        </footer>
    </main>
</body>
