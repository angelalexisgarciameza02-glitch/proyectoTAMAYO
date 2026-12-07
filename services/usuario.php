<?php

    if(!isset($_REQUEST['req'])){
        header("refresh:0; url=../inicio-sesion.php");
        die();
    }
    
    require_once("../classes/inicio-sesion.php");

    switch($_REQUEST['req']){
        case "Login":
            $logUsuario = new Usuario($_REQUEST["email"], $_REQUEST["pass"]);
            
            $logUsuario->login();
        break;

        case "logout":
            $outUsuario = new Usuario();

            $outUsuario->logout();
        break;

        default:
            header("refresh:0; url=../inicio-sesion.php");
            die();
        break;
    }
?>