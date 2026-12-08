<?php

    session_start();
    if(!isset($_SESSION["correo"])){
        header("refresh:0; url=inicio-sesion.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario · Dulce Nube</title>
    <link rel="stylesheet" href="./css/global.css">
    <link rel="stylesheet" href="./css/inventario.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">

        <div>

            <div class="logo">
                <h2>dulce nube</h2>
                <span>UN MUNDO DE DULCES</span>
            </div>

            <div class="menu">

                <ul>

                    <li>
                        <form class="menu-form" method="GET" action="panel-administracion.php">
                            <input type="submit" class="btn-nav" value="Resumen">
                        </form>
                    </li>
                    <li>
                        <form class="menu-form" method="GET" action="ventas.php">
                            <input type="submit" class="btn-nav" value="Ventas">
                        </form>
                    </li>
                    <li class="active">
                        <form class="menu-form" method="GET" action="inventario.php">
                            <input type="submit" class="btn-nav" value="Inventario">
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

        </div>

        <div class="footer-branch">
            <strong>Sucursal Centro</strong>
            <br>
            <small>Tu rincón más dulce</small>
        </div>

    </aside>

    <main class="main">

        <div class="topbar">
            <h3>Inventario · Dulce Nube</h3>

            <div>
                <?php echo $_SESSION["correo"]; ?>
            </div>

            <form method="POST" action="services/usuario.php">
                <input type="submit" value="logout" name="req">
            </form>
        </div>

        <div class="content">

            <div class="page-header">
                <div>
                    <h1>Cada dulce, en su lugar.</h1>
                    <p>Consulta tus existencias, actualiza precios y mantén tu tienda bien surtida.</p>
                </div>
            </div>

            <div class="panel form-panel">

                <div class="panel-header">
                    Agregar producto
                </div>

                <form class="inventario-form">
                    <div class="campo">
                        <label>Dulce / Producto:</label>
                        <input type="text" placeholder="Nombre del dulce">
                    </div>

                    <div class="campo">
                        <label>Cantidad:</label>
                        <input type="number" placeholder="0">
                    </div>

                    <div class="campo">
                        <label>Precio:</label>
                        <input type="number" step="0.01" placeholder="0.00">
                    </div>

                    <button type="button" class="btn-pink">Agregar</button>
                </form>

            </div>

            <div class="panel tabla-panel">

                <div class="panel-header">
                    Productos en inventario
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>