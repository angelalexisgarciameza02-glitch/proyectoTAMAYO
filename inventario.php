<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario</title>
    <link rel="stylesheet" href="css/inventario.css">
</head>
<body>

    <div class="container">
        <aside class="sidebar">
            <div>
                <h2>Dulcería</h2>
                <ul>
                    <li>
                        <form class="menu-form" method="GET" action="panel-administracion.php">
                            <input type="submit" class="btn-nav" value="Panel">
                        </form>
                    </li>
                    <li>
                        <form class="menu-form" method="GET" action="inventario.php">
                            <input type="submit" class="btn-nav" value="Inventario">
                        </form>
                    </li>
                    <li>
                        <form class="menu-form" method="GET" action="ventas.php">
                            <input type="submit" class="btn-nav" value="Ventas">
                        </form>
                    </li>
                    <li>
                        <form class="menu-form" method="GET" action="proveedores.php">
                            <input type="submit" class="btn-nav" value="Proveedores">
                        </form>
                    </li>
                    <li>
                        <form class="menu-form" method="GET" action="reportes.php">
                            <input type="submit" class="btn-nav" value="Reportes">
                        </form>
                    </li>
                    <li>
                        <form class="menu-form" method="GET" action="clientes.php">
                            <input type="submit" class="btn-nav" value="Clientes">
                        </form>
                    </li>
                </ul>
            </div>

            <div class="footer-branch">
                <strong>Sucursal Centro</strong>
                <br>
                <small>Tu rincón más dulce</small>
            </div>
        </aside>

        <main class="main-content">
            <h1>Inventario</h1>
            <br>

            <form>
                <label>Dulce / Producto:</label>
                <input type="text" placeholder="Nombre del dulce">

                <label>Cantidad:</label>
                <input type="number" placeholder="0">

                <label>Precio:</label>
                <input type="number" step="0.01" placeholder="0.00">

                <button type="button">Agregar</button>
            </form>

            <br><hr><br>

            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Mazapán</td>
                    <td>50</td>
                    <td>$8.00</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Pulparindo</td>
                    <td>35</td>
                    <td>$10.00</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Paleta Payaso</td>
                    <td>20</td>
                    <td>$18.00</td>
                </tr>
            </table>
        </main>
    </div>

</body>
</html>