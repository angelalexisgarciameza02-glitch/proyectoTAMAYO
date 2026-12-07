<?php

    session_start();
    if(isset($_SESSION["correo"])){
        header("refresh:0; url=panel-administracion.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>

    <link rel="stylesheet" href="./css/inicio-sesion.css">
</head>
<body>

<header class="header">

    <div class="marca">

        <div class="cuadro"></div>

        <div>
            <h3>dulce nube</h3>
            <span>UN MUNDO DE DULCES</span>
        </div>

    </div>

    <small>Centro de ayuda</small>

</header>

<div class="contenedor">

    <div class="card">

        <div class="izquierda">

            <div class="bloques">

                <div></div>
                <div></div>

            </div>

            <h2>
                Tu rincón más dulce,
                bien organizado.
            </h2>

            <p>
                Ventas, inventario y clientes en un solo lugar.
                Todo bajo control.
            </p>

            <ul>

                <li>✓ Cuida cada venta</li>
                <li>✓ Mantén tus dulces en orden</li>
                <li>✓ Conoce mejor a tus clientes</li>

            </ul>

        </div>

        <div class="derecha">

            <h1>¡Qué gusto verte de nuevo!</h1>

            <p>
                Inicia sesión para continuar con la gestión de tu tienda.
            </p>

            <form method="POST" action="services/usuario.php">

                <label for="correo">Correo electrónico</label>
                <input type="email" name="email" id="correo" placeholder="tucorreo@correo.com" required>

                <label for="pass">Contraseña</label>
                <input type="password" name="pass" id="pass" placeholder="Ingresa tu contraseña" required>

                <button type="submit" name="req" value="Login">
                    Iniciar sesión
                </button>

            </form>

            <div class="registro">

                ¿No tienes una cuenta?

                <form method="POST" action="registro-usuario.php">
                    <input type="submit" value="Registro" name="req">
                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>