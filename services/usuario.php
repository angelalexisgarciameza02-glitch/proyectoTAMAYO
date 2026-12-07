<?php

    if(!isset($_REQUEST['req'])){
        header("refresh:0; url=../login.php");
        die();
    }
    
    require_once("../classes/inicio-sesion.php");

    switch($_REQUEST['req']){
        case "Login":
            $logUsuario = new Usuario($_REQUEST["correo"], $_REQUEST["pass"]);
            
            $logUsuario->login();
        break;

        case "logout":
            $outUsuario = new Usuario();

            $outUsuario->logout();
        break;

        case "Registro":
            $usuario = new Usuario($_REQUEST["correo"], $_REQUEST["pass"]);

            if($usuario->registro()){
                http_response_code(201);
                header("refresh:3; url=../inicio-sesion.php");
                die();
            }
            else{
                echo "El usuario no pudo registrarse";
                http_response_code(401);
                header("refresh:3; url=../registro-usuario.php");
                die();
            }
        break;

        default:
            header("refresh:0; url=../inicio-sesion.php");
            die();
        break;
    }
?>