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
    <title>Clientes · Dulce Nube</title>
    <link rel="stylesheet" href="./css/clientes.css">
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
                    <li>
                        <form class="menu-form" method="GET" action="reportes.php">
                            <input type="submit" class="btn-nav" value="Reportes">
                        </form>
                    </li>
                    <li class="active">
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
            <h3>Clientes · Dulce Nube</h3>

            <div>
                <?php echo $_SESSION["correo"]; ?>
            </div>

            <form method="POST" action="services/usuario.php">
                <input type="submit" value="logout" name="req">
            </form>

        </div>

        <div class="contenido">

            <div class="page-header">
                <div>
                    <h1>Quienes hacen tu día más dulce.</h1>
                    <p>Conoce a tus clientes, consulta sus compras y cuida cada relación.</p>
                    <br><br>

                    <button class="btn-pink">
                        + Registrar cliente
                    </button>

                </div>
                <span class="muted-note">Encargada: María García</span>
            </div>

            <!-- TARJETAS DE MÉTRICAS -->
            <div class="cards cards-3">

                <div class="card">
                    <div class="card-top">
                        <div>
                            <span>Clientes registrados</span>
                            <h2>128</h2>
                        </div>
                        <div class="metric-icon icon-pink">👥</div>
                    </div>
                    <small>Tu comunidad sigue creciendo</small>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <span>Nuevos este mes</span>
                            <h2>16</h2>
                        </div>
                        <div class="metric-icon icon-blue">👤+</div>
                    </div>
                    <small>Del 1 al 20 de octubre</small>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <span>Clientes frecuentes</span>
                            <h2>42</h2>
                        </div>
                        <div class="metric-icon icon-beige">♡</div>
                    </div>
                    <small>Con 10 o más compras completadas</small>
                </div>

            </div>

            <div class="panel-clientes">

                <div class="panel-tabs">
                    <div class="tabs-left">
                        <button type="button" class="tab active">
                            Todos los clientes <span class="badge">128</span>
                        </button>
                        <button type="button" class="tab">
                            Frecuentes <span class="badge">42</span>
                        </button>
                        <button type="button" class="tab">
                            Nuevos este mes <span class="badge">16</span>
                        </button>
                    </div>
                    <small class="muted-note">Historial de compras completadas</small>
                </div>

                <div class="tabla-header">
                    <input
                        type="text"
                        placeholder="Buscar por nombre, correo o teléfono..."
                    >

                    <select>
                        <option>Todos los clientes</option>
                        <option>Frecuente</option>
                        <option>Habitual</option>
                        <option>Nuevo</option>
                    </select>

                    <select>
                        <option>Orden de registro</option>
                        <option>Mayor compra</option>
                        <option>Más reciente</option>
                    </select>

                    <button type="button" class="btn-outline">
                        ↓ Exportar
                    </button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th class="col-check"><input type="checkbox"></th>
                            <th>Cliente</th>
                            <th>Contacto</th>
                            <th>Compras</th>
                            <th>Total acumulado</th>
                            <th>Última compra</th>
                            <th>Tipo</th>
                            <th class="col-actions"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-pink">LM</div>
                                    <div>
                                        <strong>Lucía Martínez</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>lucia.martinez@correo.mx</div>
                            </td>
                            <td><strong>24</strong></td>
                            <td><strong>$3,420.00</strong></td>
                            <td class="date-info">
                                <div>20 oct 2026</div>
                            </td>
                            <td><span class="estado tag-frecuente">• Frecuente</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-blue">CH</div>
                                    <div>
                                        <strong>Carlos Hernández</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>carlos.h@correo.mx</div>
                            </td>
                            <td><strong>18</strong></td>
                            <td><strong>$2,880.00</strong></td>
                            <td class="date-info">
                                <div>20 oct 2026</div>
                            </td>
                            <td><span class="estado tag-frecuente">• Frecuente</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-pink">AL</div>
                                    <div>
                                        <strong>Ana López</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>ana.lopez@correo.mx</div>
                            </td>
                            <td><strong>12</strong></td>
                            <td><strong>$1,640.00</strong></td>
                            <td class="date-info">
                                <div>18 oct 2026</div>
                            </td>
                            <td><span class="estado tag-frecuente">• Frecuente</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-pink">SR</div>
                                    <div>
                                        <strong>Sofía Ramírez</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>sofia.r@correo.mx</div>
                            </td>
                            <td><strong>9</strong></td>
                            <td><strong>$1,260.00</strong></td>
                            <td class="date-info">
                                <div>20 oct 2026</div>
                            </td>
                            <td><span class="estado tag-habitual">• Habitual</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-blue">DT</div>
                                    <div>
                                        <strong>Diego Torres</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>diego.torres@correo.mx</div>
                            </td>
                            <td><strong>7</strong></td>
                            <td><strong>$980.00</strong></td>
                            <td class="date-info">
                                <div>20 oct 2026</div>
                            </td>
                            <td><span class="estado tag-habitual">• Habitual</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-pink">VF</div>
                                    <div>
                                        <strong>Valeria Flores</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>valeria.f@correo.mx</div>
                            </td>
                            <td><strong>5</strong></td>
                            <td><strong>$725.00</strong></td>
                            <td class="date-info">
                                <div>16 oct 2026</div>
                            </td>
                            <td><span class="estado tag-habitual">• Habitual</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-pink">JM</div>
                                    <div>
                                        <strong>José Méndez</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>jose.mendez@correo.mx</div>
                            </td>
                            <td><strong>2</strong></td>
                            <td><strong>$275.00</strong></td>
                            <td class="date-info">
                                <div>19 oct 2026</div>
                            </td>
                            <td><span class="estado tag-nuevo">• Nuevo</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-info">
                                    <div class="avatar av-blue">MC</div>
                                    <div>
                                        <strong>Mariana Cruz</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div>mariana.cruz@correo.mx</div>
                            </td>
                            <td><strong>1</strong></td>
                            <td><strong>$180.00</strong></td>
                            <td class="date-info">
                                <div>19 oct 2026</div>
                            </td>
                            <td><span class="estado tag-nuevo">• Nuevo</span></td>
                            <td class="dots">•••</td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>