<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Clientes - Dulce Nube</title>

<link rel="stylesheet" href="../css/clientes.css">

</head>
<body>

<div class="layout">

    <aside class="sidebar">

        <h2>dulce nube</h2>

        <ul>

            <li>Resumen</li>
            <li>Ventas</li>
            <li>Inventario</li>
            <li>Proveedores</li>
            <li>Reportes</li>
            <li class="activo">Clientes</li>

        </ul>

    </aside>

    <main class="main">

        <div class="topbar">

            <h3>Clientes · Dulce Nube</h3>

            <button>
                + Registrar cliente
            </button>

        </div>

        <div class="contenido">

            <h1>Quienes hacen tu día más dulce.</h1>

            <p>
                Conoce a tus clientes, consulta sus compras y cuida cada relación.
            </p>

            <div class="cards">

                <div class="card">
                    <span>Clientes registrados</span>
                    <h2>128</h2>
                    <small>Tu comunidad sigue creciendo</small>
                </div>

                <div class="card">
                    <span>Nuevos este mes</span>
                    <h2>16</h2>
                    <small>Del 1 al 20 de octubre</small>
                </div>

                <div class="card">
                    <span>Clientes frecuentes</span>
                    <h2>42</h2>
                    <small>Con 10 o más compras completadas</small>
                </div>

            </div>

            <div class="controles-tabla">

                <div class="pestanas">
                    <span class="pestana activa">Todos los clientes <b>128</b></span>
                    <span class="pestana">Frecuentes <b>42</b></span>
                    <span class="pestana">Nuevos este mes <b>16</b></span>
                    <span class="nota-tabla">Historial de compras completadas</span>
                </div>

                <div class="filtros">
                    <input type="text" placeholder="Buscar por nombre, correo o teléfono...">
                    <select>
                        <option>Todos los clientes</option>
                        <option>Frecuentes</option>
                        <option>Habituales</option>
                        <option>Nuevos</option>
                    </select>
                    <select>
                        <option>Orden de registro</option>
                        <option>Más compras</option>
                        <option>Mayor acumulado</option>
                    </select>
                    <button class="btn-secundario">↓ Exportar</button>
                </div>

            </div>

            <div class="tabla">

                <table>

                    <thead>

                        <tr>
                            <th><input type="checkbox"></th>
                            <th>Cliente</th>
                            <th>Contacto</th>
                            <th>Compras</th>
                            <th>Total acumulado</th>
                            <th>Última compra</th>
                            <th>Tipo</th>
                            <th></th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales rosa">LM</span>
                                    <div>
                                        <strong>Lucía Martínez</strong>
                                        <small>CL-001 · Desde ene 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>lucia.martinez@correo.mx</span>
                                <small>55 1122 3344</small>
                            </td>
                            <td>24</td>
                            <td><strong>$3,420.00</strong></td>
                            <td>
                                <span>20 oct 2026</span>
                                <small>13:42</small>
                            </td>
                            <td><span class="etiqueta frecuente">• Frecuente</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales azul">CH</span>
                                    <div>
                                        <strong>Carlos Hernández</strong>
                                        <small>CL-002 · Desde feb 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>carlos.h@correo.mx</span>
                                <small>55 2233 4455</small>
                            </td>
                            <td>18</td>
                            <td><strong>$2,880.00</strong></td>
                            <td>
                                <span>20 oct 2026</span>
                                <small>13:35</small>
                            </td>
                            <td><span class="etiqueta frecuente">• Frecuente</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales rosa">AL</span>
                                    <div>
                                        <strong>Ana López</strong>
                                        <small>CL-003 · Desde mar 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>ana.lopez@correo.mx</span>
                                <small>55 3344 5566</small>
                            </td>
                            <td>12</td>
                            <td><strong>$1,640.00</strong></td>
                            <td>
                                <span>18 oct 2026</span>
                                <small>11:20</small>
                            </td>
                            <td><span class="etiqueta frecuente">• Frecuente</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales morado">SR</span>
                                    <div>
                                        <strong>Sofía Ramírez</strong>
                                        <small>CL-004 · Desde abr 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>sofia.r@correo.mx</span>
                                <small>55 4455 6677</small>
                            </td>
                            <td>9</td>
                            <td><strong>$1,260.00</strong></td>
                            <td>
                                <span>20 oct 2026</span>
                                <small>12:56</small>
                            </td>
                            <td><span class="etiqueta habitual">• Habitual</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales azul">DT</span>
                                    <div>
                                        <strong>Diego Torres</strong>
                                        <small>CL-005 · Desde may 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>diego.torres@correo.mx</span>
                                <small>55 5566 7788</small>
                            </td>
                            <td>7</td>
                            <td><strong>$980.00</strong></td>
                            <td>
                                <span>20 oct 2026</span>
                                <small>12:40</small>
                            </td>
                            <td><span class="etiqueta habitual">• Habitual</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales rosa">VF</span>
                                    <div>
                                        <strong>Valeria Flores</strong>
                                        <small>CL-006 · Desde jun 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>valeria.f@correo.mx</span>
                                <small>55 6677 8899</small>
                            </td>
                            <td>5</td>
                            <td><strong>$725.00</strong></td>
                            <td>
                                <span>16 oct 2026</span>
                                <small>16:05</small>
                            </td>
                            <td><span class="etiqueta habitual">• Habitual</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales morado">JM</span>
                                    <div>
                                        <strong>José Méndez</strong>
                                        <small>CL-007 · Desde oct 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>jose.mendez@correo.mx</span>
                                <small>55 7788 9900</small>
                            </td>
                            <td>2</td>
                            <td><strong>$275.00</strong></td>
                            <td>
                                <span>19 oct 2026</span>
                                <small>17:32</small>
                            </td>
                            <td><span class="etiqueta nuevo">• Nuevo</span></td>
                            <td>•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="cliente-info">
                                    <span class="iniciales azul">MC</span>
                                    <div>
                                        <strong>Mariana Cruz</strong>
                                        <small>CL-008 · Desde oct 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span>mariana.cruz@correo.mx</span>
                                <small>55 8899 0011</small>
                            </td>
                            <td>1</td>
                            <td><strong>$180.00</strong></td>
                            <td>
                                <span>19 oct 2026</span>
                                <small>10:48</small>
                            </td>
                            <td><span class="etiqueta nuevo">• Nuevo</span></td>
                            <td>•••</td>
                        </tr>

                    </tbody>

                </table>

                <div class="pie-tabla">
                    <span>Mostrando 8 de 128 clientes</span>
                    <span>Totales en MXN · No incluye ventas canceladas o pendientes</span>
                    <div class="paginacion">
                        <button>&lt;</button>
                        <button class="activa">1</button>
                        <button>&gt;</button>
                    </div>
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>