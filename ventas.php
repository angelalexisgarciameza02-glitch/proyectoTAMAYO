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

    <title>Ventas - Dulce Nube</title>

    <link rel="stylesheet" href="./css/ventas.css">
    <link rel="stylesheet" href="./css/global.css">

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
                    <li class="active">
                        <form class="menu-form" method="GET" action="ventas.php">
                            <input type="submit" class="btn-nav" value="Ventas">
                        </form>
                    </li>
                    <li>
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

            <h3>Ventas · Dulce Nube</h3>

            <div>
                <?php echo $_SESSION["correo"]; ?>
            </div>

            <form method="POST" action="services/usuario.php">
                <input type="submit" value="logout" name="req">
            </form>

        </div>

        <div class="contenido">

            <h1>Cada venta, una sonrisa.</h1>

            <p>
                Registra tus ventas y lleva el control de cada dulce.
            </p>

            <br><br>
            
            <button class="btn-pink">
                Registrar venta
            </button>

            <div class="cards">

                <div class="card">
                    <span>Ventas del día</span>
                    <h2>32</h2>
                </div>

                <div class="card">
                    <span>Ingreso del día</span>
                    <h2>$4,860</h2>
                </div>

                <div class="card">
                    <span>Ticket promedio</span>
                    <h2>$162</h2>
                </div>

            </div>

            <div class="tabla">

                <table>

                    <thead>

                        <tr>
                            <th>ID Venta</th>
                            <th>Cliente</th>
                            <th>Hora</th>
                            <th>Método</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td>V1022</td>
                            <td>Lucía Martínez</td>
                            <td>13:42</td>
                            <td>Efectivo</td>
                            <td>$135</td>
                            <td>Completada</td>
                        </tr>

                        <tr>
                            <td>V1021</td>
                            <td>Carlos Hernández</td>
                            <td>13:35</td>
                            <td>Tarjeta</td>
                            <td>$190</td>
                            <td>Completada</td>
                        </tr>

                        <tr>
                            <td>V1020</td>
                            <td>Ana López</td>
                            <td>13:18</td>
                            <td>Transferencia</td>
                            <td>$76</td>
                            <td>Pendiente</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>