<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes · Dulce Nube</title>
    <link rel="stylesheet" href="../css/global.css">
</head>
<body>

<div class="container">

    <!-- SIDEBAR (Misma estructura y tamaños que tu código base) -->
    <aside class="sidebar">

        <div>

            <div class="logo">
                <h2>dulce nube</h2>
                <span>UN MUNDO DE DULCES</span>
            </div>

            <div class="menu">
                <ul>
                    <li>Resumen</li>
                    <li>Ventas</li>
                    <li>Inventario</li>
                    <li>Proveedores</li>
                    <li>Reportes</li>
                    <li class="active">Clientes</li>
                </ul>
            </div>

        </div>

        <div class="footer-branch">
            <strong>Sucursal Centro</strong>
            <br>
            <small>Tu rincón más dulce</small>
        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main">

        <div class="topbar">
            <h3>Clientes · Dulce Nube</h3>
            <div>
                María García
            </div>
        </div>

        <div class="content">

            <!-- ENCABEZADO DE SECCIÓN -->
            <div class="page-header">
                <div>
                    <h1>Quienes hacen tu día más dulce.</h1>
                    <p>Conoce a tus clientes, consulta sus compras y cuida cada relación.</p>
                </div>

                <button class="btn-pink">
                    + Registrar cliente
                </button>
            </div>

            <!-- TARJETAS DE MÉTRICAS (3 columnas como en la imagen) -->
            <div class="cards cards-3">

                <div class="card card-metric">
                    <div class="card-top">
                        <div>
                            <small>Clientes registrados</small>
                            <div class="card-value">128</div>
                        </div>
                        <div class="card-icon pink-bg">👥</div>
                    </div>
                    <span class="card-sub">Tu comunidad sigue creciendo</span>
                </div>

                <div class="card card-metric">
                    <div class="card-top">
                        <div>
                            <small>Nuevos este mes</small>
                            <div class="card-value">16</div>
                        </div>
                        <div class="card-icon blue-bg">👤+</div>
                    </div>
                    <span class="card-sub">Del 1 al 20 de octubre</span>
                </div>

                <div class="card card-metric">
                    <div class="card-top">
                        <div>
                            <small>Clientes frecuentes</small>
                            <div class="card-value">42</div>
                        </div>
                        <div class="card-icon cream-bg">♡</div>
                    </div>
                    <span class="card-sub">Con 10 o más compras completadas</span>
                </div>

            </div>

            <!-- PANEL DE TABLA DE CLIENTES -->
            <div class="panel" style="margin-top: 20px;">

                <!-- PESTAÑAS SUPERIORES -->
                <div class="tabs-bar">
                    <div class="tabs">
                        <div class="tab active">
                            Todos los clientes <span class="badge-count active">128</span>
                        </div>
                        <div class="tab">
                            Frecuentes <span class="badge-count">42</span>
                        </div>
                        <div class="tab">
                            Nuevos este mes <span class="badge-count">16</span>
                        </div>
                    </div>
                    <small class="muted-text">Historial de compras completadas</small>
                </div>

                <!-- BARRA DE BÚSQUEDA Y FILTROS -->
                <div class="filters-bar">
                    <div class="search-box">
                        <span>🔍</span>
                        <input type="text" placeholder="Buscar por nombre, correo o teléfono...">
                    </div>

                    <div class="filter-actions">
                        <select class="select-control">
                            <option>Todos los clientes</option>
                            <option>Frecuente</option>
                            <option>Habitual</option>
                            <option>Nuevo</option>
                        </select>

                        <select class="select-control">
                            <option>Orden de registro</option>
                            <option>Mayor compra</option>
                            <option>Más reciente</option>
                        </select>

                        <button class="btn-outline">
                            ↓ Exportar
                        </button>
                    </div>
                </div>

                <!-- TABLA DE CLIENTES -->
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px;"><input type="checkbox"></th>
                            <th>CLIENTE</th>
                            <th>CONTACTO</th>
                            <th>COMPRAS</th>
                            <th>TOTAL ACUMULADO</th>
                            <th>ÚLTIMA COMPRA</th>
                            <th>TIPO</th>
                            <th style="width: 40px;"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-pink">LM</div>
                                    <div>
                                        <strong>Lucía Martínez</strong>
                                        <small class="sub-info">CL-001 · Desde ene 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>lucia.martinez@correo.mx</div>
                                <small class="sub-info">55 1122 3344</small>
                            </td>
                            <td><strong>24</strong></td>
                            <td><strong>$3,420.00</strong></td>
                            <td>
                                <div>20 oct 2026</div>
                                <small class="sub-info">13:42</small>
                            </td>
                            <td><span class="status frecuente">• Frecuente</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-blue">CH</div>
                                    <div>
                                        <strong>Carlos Hernández</strong>
                                        <small class="sub-info">CL-002 · Desde feb 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>carlos.h@correo.mx</div>
                                <small class="sub-info">55 2233 4455</small>
                            </td>
                            <td><strong>18</strong></td>
                            <td><strong>$2,880.00</strong></td>
                            <td>
                                <div>20 oct 2026</div>
                                <small class="sub-info">13:35</small>
                            </td>
                            <td><span class="status frecuente">• Frecuente</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-pink">AL</div>
                                    <div>
                                        <strong>Ana López</strong>
                                        <small class="sub-info">CL-003 · Desde mar 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>ana.lopez@correo.mx</div>
                                <small class="sub-info">55 3344 5566</small>
                            </td>
                            <td><strong>12</strong></td>
                            <td><strong>$1,640.00</strong></td>
                            <td>
                                <div>18 oct 2026</div>
                                <small class="sub-info">11:20</small>
                            </td>
                            <td><span class="status frecuente">• Frecuente</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-pink">SR</div>
                                    <div>
                                        <strong>Sofía Ramírez</strong>
                                        <small class="sub-info">CL-004 · Desde abr 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>sofia.r@correo.mx</div>
                                <small class="sub-info">55 4455 6677</small>
                            </td>
                            <td><strong>9</strong></td>
                            <td><strong>$1,260.00</strong></td>
                            <td>
                                <div>20 oct 2026</div>
                                <small class="sub-info">12:56</small>
                            </td>
                            <td><span class="status habitual">• Habitual</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-blue">DT</div>
                                    <div>
                                        <strong>Diego Torres</strong>
                                        <small class="sub-info">CL-005 · Desde may 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>diego.torres@correo.mx</div>
                                <small class="sub-info">55 5566 7788</small>
                            </td>
                            <td><strong>7</strong></td>
                            <td><strong>$980.00</strong></td>
                            <td>
                                <div>20 oct 2026</div>
                                <small class="sub-info">12:40</small>
                            </td>
                            <td><span class="status habitual">• Habitual</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-pink">VF</div>
                                    <div>
                                        <strong>Valeria Flores</strong>
                                        <small class="sub-info">CL-006 · Desde jun 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>valeria.f@correo.mx</div>
                                <small class="sub-info">55 6677 8899</small>
                            </td>
                            <td><strong>5</strong></td>
                            <td><strong>$725.00</strong></td>
                            <td>
                                <div>16 oct 2026</div>
                                <small class="sub-info">16:05</small>
                            </td>
                            <td><span class="status habitual">• Habitual</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-pink">JM</div>
                                    <div>
                                        <strong>José Méndez</strong>
                                        <small class="sub-info">CL-007 · Desde oct 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>jose.mendez@correo.mx</div>
                                <small class="sub-info">55 7788 9900</small>
                            </td>
                            <td><strong>2</strong></td>
                            <td><strong>$275.00</strong></td>
                            <td>
                                <div>19 oct 2026</div>
                                <small class="sub-info">17:32</small>
                            </td>
                            <td><span class="status nuevo">• Nuevo</span></td>
                            <td class="dots">•••</td>
                        </tr>

                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="client-cell">
                                    <div class="avatar avatar-blue">MC</div>
                                    <div>
                                        <strong>Mariana Cruz</strong>
                                        <small class="sub-info">CL-008 · Desde oct 2026</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>mariana.cruz@correo.mx</div>
                                <small class="sub-info">55 8899 0011</small>
                            </td>
                            <td><strong>1</strong></td>
                            <td><strong>$180.00</strong></td>
                            <td>
                                <div>19 oct 2026</div>
                                <small class="sub-info">10:48</small>
                            </td>
                            <td><span class="status nuevo">• Nuevo</span></td>
                            <td class="dots">•••</td>
                        </tr>
                    </tbody>
                </table>

                <!-- PIE DE TABLA / PAGINACIÓN -->
                <div class="table-footer">
                    <small class="muted-text">Mostrando 8 de 128 clientes</small>
                    <small class="muted-text">Totales en MXN · No incluye ventas canceladas o pendientes</small>
                    <div class="pagination">
                        <button class="page-btn">‹</button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">›</button>
                    </div>
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>