<?php

class Usuario{

    //Atributos
    private $correo;
    private $password;

    //Constructor
    function __construct($nom="", $pwd=""){
        $this->correo = $nom;
        $this->password = $pwd;
    }

    //Métodos
    function login(){
        $usulocal = "Ricardo@gmail.com";
        $passlocal = "1237";

        if($this->correo == $usulocal){
                if ($this->password == $passlocal){
                echo("Bienvenido, cargando página...");
                http_response_code(201);
                session_start();
                $_SESSION['correo'] = $this->correo;
                header("refresh:3; url=../panel-administracion.php");
                die();
            }
        }
    }

    function logout(){
        session_start();
        session_destroy();
        header("refresh:0; url=../inicio-sesion.php");
        die();
    }

    function registro(){

    }
}

?>