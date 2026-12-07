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
<title>Reportes · Dulce Nube</title>
<link rel="stylesheet" href="./css/global.css">
<link rel="stylesheet" href="./css/reportes.css">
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
                    <li class="active">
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

            <h3>Reportes · Dulce Nube</h3>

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
                    <h1>Tus números, más claros.</h1>
                    <p>Descubre qué impulsa tu tienda y toma decisiones con un toque dulce.</p>
                </div>

                <button class="btn-pink">
                    ⬇ Exportar reporte
                </button>

            </div>

            <!-- Filtros de período y sucursal -->
            <div class="filters-bar">
                <div class="filters-left">
                    <select class="filter-select">
                        <option>Este mes · 1–20 oct 2026</option>
                        <option>Mes anterior · Septiembre 2026</option>
                        <option>Últimos 7 días</option>
                    </select>
                    <select class="filter-select">
                        <option>Sucursal Centro</option>
                        <option>Todas las sucursales</option>
                    </select>
                </div>
                <small class="compare-note">Comparado con el 1–20 de septiembre</small>
            </div>

            <!-- 3 Tarjetas superiores -->
            <div class="cards cards-3">

                <div class="card card-metric">
                    <div>
                        <small>Ingresos del período</small>
                        <div class="card-value">$68,400.00</div>
                        <span class="card-delta delta-up">+12.5% frente al periodo anterior</span>
                    </div>
                    <div class="metric-icon icon-pink">📈</div>
                </div>

                <div class="card card-metric">
                    <div>
                        <small>Ventas completadas</small>
                        <div class="card-value">420</div>
                        <span class="card-delta delta-up">+40 ventas frente al periodo anterior</span>
                    </div>
                    <div class="metric-icon icon-blue">🧾</div>
                </div>

                <div class="card card-metric">
                    <div>
                        <small>Ticket promedio</small>
                        <div class="card-value">$162.86</div>
                        <span class="card-delta delta-up">+1.8% frente al periodo anterior</span>
                    </div>
                    <div class="metric-icon icon-beige">$</div>
                </div>

            </div>

            <!-- Sección inferior en dos columnas -->
            <div class="grid-main bottom-grid">

                <!-- Productos más vendidos -->
                <div class="panel">

                    <div class="panel-header split-header">
                        <span>Productos más vendidos</span>
                        <small class="header-note">Por ingresos</small>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>PRODUCTO</th>
                                <th class="text-right">UDS.</th>
                                <th class="text-right">INGRESOS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="prod-info">
                                        <span class="prod-icon icon-pink">🍬</span>
                                        <div>
                                            <strong>Gomitas ositos</strong>
                                            <small>DN-001</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">360</td>
                                <td class="text-right"><strong>$16,200.00</strong></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="prod-info">
                                        <span class="prod-icon icon-beige">🍭</span>
                                        <div>
                                            <strong>Paleta arcoíris</strong>
                                            <small>DN-002</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">405</td>
                                <td class="text-right"><strong>$12,960.00</strong></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="prod-info">
                                        <span class="prod-icon icon-pink">🍫</span>
                                        <div>
                                            <strong>Trufas de chocolate</strong>
                                            <small>DN-003</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">300</td>
                                <td class="text-right"><strong>$11,400.00</strong></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="prod-info">
                                        <span class="prod-icon icon-blue">🥜</span>
                                        <div>
                                            <strong>Chocolate con almendras</strong>
                                            <small>DN-005</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">120</td>
                                <td class="text-right"><strong>$7,800.00</strong></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="table-footer-note">
                        8 productos en catálogo · 1,867 unidades vendidas
                    </div>

                </div>

                <!-- Ingresos por categoría -->
                <div class="panel category-panel">

                    <div class="category-header">
                        <h3>Ingresos por categoría</h3>
                        <small>Participación en las ventas del período</small>
                    </div>

                    <div class="category-list">

                        <div class="cat-item">
                            <div class="cat-top">
                                <span>Gomitas</span>
                                <strong>$22,920.00 · 33.5%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill bar-pink" style="width: 33.5%;"></div>
                            </div>
                        </div>

                        <div class="cat-item">
                            <div class="cat-top">
                                <span>Chocolates</span>
                                <strong>$19,200.00 · 28.1%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill bar-blue" style="width: 28.1%;"></div>
                            </div>
                        </div>

                        <div class="cat-item">
                            <div class="cat-top">
                                <span>Paletas</span>
                                <strong>$15,480.00 · 22.6%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill bar-yellow" style="width: 22.6%;"></div>
                            </div>
                        </div>

                        <div class="cat-item">
                            <div class="cat-top">
                                <span>Malvaviscos</span>
                                <strong>$7,560.00 · 11.1%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill bar-pink-soft" style="width: 11.1%;"></div>
                            </div>
                        </div>

                        <div class="cat-item">
                            <div class="cat-top">
                                <span>Caramelos</span>
                                <strong>$3,240.00 · 4.7%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill bar-beige" style="width: 4.7%;"></div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>